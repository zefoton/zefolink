# Audit Keamanan BeznLink

- **Tanggal audit**: 11 Agustus 2026
- **Metodologi**: `anthropics/claude-code-security-review` (audit semantik berbasis AI — kategori: injection, authentication/authorization, data exposure, kriptografi, input validation, business logic, konfigurasi keamanan, supply chain, code execution, XSS). Dijalankan manual pada seluruh codebase (bukan hanya diff), mengikuti kategori yang sama.
- **Cakupan**: seluruh kode aplikasi, konfigurasi, deployment Docker, dan dependensi.
- **Status**: 1 temuan HIGH (sudah diperbaiki), 2 temuan LOW (1 sudah diperbaiki, 1 dokumentasi), sisa bersih.

---

## Ringkasan

| Kategori | Hasil |
|---|---|
| Injection (SQL/XXE/LDAP) | Bersih — semua query terparameterisasi; kolom raw query di-whitelist |
| Authentication & Authorization | Bersih — Policy per-owner, middleware admin, rate limit, Turnstile fail-closed |
| Data Exposure | Bersih — tidak ada secret ter-commit; APP_KEY otomatis & persist |
| Cryptographic | Bersih — bcrypt, HTTPS, HSTS, cookie Secure |
| Input Validation | Bersih — validasi `url:http,https`, magic bytes PNG, panjang dibatasi |
| Business Logic | 1 temuan HIGH (auto-verify domain) — **SUDAH DIPERBAIKI** |
| Configuration Security | Bersih — security headers lengkap; 1 perbaikan env |
| Supply Chain | Perlu `composer audit` di lingkungan dengan composer tersedia |
| XSS | Bersih — escaping Blade default; embed video di-whitelist |
| Code Execution | Bersih — tidak ada deserialization/eval |

---

## Temuan

### HIGH-01 — Auto-verifikasi domain menyala di produksi (SUDAH DIPERBAIKI)

**Lokasi**: `app/Models/Domain.php:148,195`; `.env.docker:64`; `.env.docker.example:64`

**Deskripsi**: Dengan `SHORTLINK_AUTO_VERIFY_DOMAINS=true`, seluruh pembuktian kepemilikan DNS dilewati:
- `dnsStatus()` langsung mengembalikan `['cname' => true, 'txt' => true]`
- `verifyWithDns()` langsung `markVerified()` tanpa cek CNAME/TXT publik.

**Dampak**: User bisa "mengklaim" domain milik pihak lain tanpa bukti DNS. Bila domain tersebut kemudian mengarahkan (CNAME) ke origin, konten (biolink/shortlink) milik user bisa tampil di domain korban — celah untuk domain squatting/phishing ber-merek.

**Status**: DIPERBAIKI — `SHORTLINK_AUTO_VERIFY_DOMAINS=false` di `.env.docker` dan `.env.docker.example`. Di mode ini verifikasi memakai `dns_get_record` publik (CNAME + TXT token) sehingga kepemilikan terbukti nyata. Perlu deploy ulang agar berlaku.

**Catatan**: Fitur ini sengaja ada untuk lingkungan demo/lokal (lihat komentar `config/shortlink.php`). Penggunaannya di produksi tidak tepat.

### LOW-01 — CSV analytics tidak men-santize prefix formula spreadsheet (SUDAH DIPERBAIKI)

**Lokasi**: `app/Services/AnalyticsExportService.php` (method `csv`)

**Deskripsi**: Nilai ekspor (URL tujuan, referrer, nama perangkat/browser) ditulis apa adanya. Bila sebuah sel diawali `=`, `+`, `-`, atau `@`, aplikasi spreadsheet (Excel/Sheets) bisa mengeksekusinya sebagai formula (CSV formula injection).

**Mitigasi yang sudah ada**: `original_url` divalidasi `url:http,https` sehingga sel URL selalu diawali huruf (tidak bisa diawali `=`). Referrer diambil dari host URL, browser/OS dari parser sendiri.

**Status**: DIPERBAIKI — method `sanitizeCell()` menambahkan `'` di depan sel yang diawali `=`, `+`, `-`, `@`, tab, atau carriage return. Ditutup test `tests/Feature/CsvFormulaInjectionTest.php`.

### LOW-02 — Dokumentasi rate limit tidak sinkron dengan kode

**Lokasi**: `AGENTS.md` (klaim `throttle:10,1` untuk `/shorten`, `5,1` untuk `/report`, `5,1` register, `10,1` login)

**Fakta di kode**: `/shorten`, `/report`, `/report/bug`, `register`, `login` = `throttle:30,1`; plus rate limiter per-email 10 percobaan di `LoginRequest`. Nilai aktual lebih longgar dari yang didokumentasikan.

**Rekomendasi**: Sinkronkan `AGENTS.md` (dilakukan pada audit ini). Tidak ada risiko keamanan langsung; rate limit publik tetap ada.

---

## Verifikasi bersih (tidak ditemukan masalah)

### Injection
- Semua query memakai Eloquent/query builder terparameterisasi. `whereRaw('LOWER(short_code) = ?', [...])` terparameterisasi.
- `AnalyticsService` memakai `BREAKDOWN_COLUMNS` whitelist (`in_array`) sebelum `selectRaw` — tidak ada input user masuk ke SQL.
- Tidak ada `DB::statement`/`ALTER` dengan input user (hanya di command migrasi ID, nilai konstanta).

### XSS
- Blade me-escape semua output user (`{{ }}`). Satu-satunya `{!! !!}` adalah `resources/views/components/icon.blade.php` dengan nama ikon dari array statis (bukan input user).
- Embed video di biolink di-whitelist (YouTube/Vimeo/TikTok saja) via `$embedSrc` di `_biolink_render.blade.php`.
- CSP ketat: `object-src 'none'`, `script-src-attr 'none'`, `frame-ancestors 'none'`, `base-uri 'self'`, `form-action 'self'`.

### Authorization & IDOR
- `ShortlinkPolicy` (view/update/delete) membandingkan `user->id === shortlink->user_id`.
- Item biolink diautentikasi `authorizeItem()` (item harus milik biolink user sendiri).
- `DomainRequestController` memeriksa kepemilikan request + status sebelum verify (`abort_unless`, 403/409).
- Admin routes dibungkus middleware `admin` (`EnsureUserIsAdmin`); dashboard user memakai `user-dashboard` yang mengusir admin.
- Batas 1 domain per user ditegakkan di user store, admin accept, dan admin store/update.

### Autentikasi
- Password bcrypt; login menerima email/username (case-insensitive), rate limit route 30/menit + rate limiter per-email 10 percobaan.
- Turnstile fail-closed: token hilang/rusak/secret kosong ⇒ ditolak. Secret hanya dari env, tidak pernah di-commit.
- Reset password dihapus; login mengarah ke `/contact` (bukan celah, desain).
- Admin bootstrap gate: `/login` & `/register` 503 sampai `ADMIN_EMAIL`+`ADMIN_PASSWORD` diisi.

### Upload & file
- Avatar PNG divalidasi via ekstensi + magic bytes `\x89PNG\r\n\x1a\n` (bukan MIME yang bisa dipalsukan), nama file random 40-hex, file lama dihapus.
- Backup: `resolveBackupPath()` memakai `realpath` + `basename` + cek prefix direktori — path traversal tertutup.
- Restore memvalidasi magic bytes PGDMP (CLI) dan membuat pre-restore dump.

### Konfigurasi & headers
- `SecurityHeaders` middleware: X-Frame-Options DENY, nosniff, Referrer-Policy, Permissions-Policy, COOP/CORP, CSP, HSTS (bila HTTPS).
- `trustProxies at '*'` + `fastcgi_param HTTPS` — deteksi HTTPS benar di belakang Cloudflare Flexible SSL.
- Session: `http_only=true`, `same_site=lax`, `secure` diaktifkan via env (production `true`).
- `APP_DEBUG=false`, `APP_ENV=production` di `.env.docker`.
- APP_KEY otomatis dibuat & dipersist di `storage/.app_key` (volume bersama) — tidak pernah di-commit.
- Hanya port nginx (`9090`) yang terekspos; db/app/worker internal.

### Secrets
- Tidak ada secret hardcoded di `app/`, `config/`, `resources/` (scan regex). `.env.example` & `.env.docker.example` bersih (nilai kosong).
- `.env.docker` ter-ignore git.

### Dependency
- `composer.lock` dan `package-lock.json` ada. **Tindakan**: jalankan `composer audit` dan `npm audit` pada lingkungan dengan composer/npm (tidak tersedia di lingkungan audit ini) sebelum rilis, khususnya patch keamanan Laravel.

---

## Rekomendasi sebelum go-live

1. **Wajib**: deploy ulang dengan `SHORTLINK_AUTO_VERIFY_DOMAINS=false` (sudah diubah di config). **SELESAI DI LOKAL — perlu di-apply ke server.**
2. **SELESAI**: `php composer.phar audit` → 0 advisories; `npm audit` → awalnya 4 vuln (nanoid, postcss, vite, esbuild), sudah di-fix via `npm audit fix` + upgrade `vite ^5.1.4 → ^6.4.3` → kini **0 vulnerabilities**, build produksi tetap sukses.
3. **Disarankan**: monitor /admin/reports dan /admin/domain-requests secara rutin (badge notifikasi baru membantu).
4. **Disarankan**: matikan `APP_DEBUG` di semua environment production dan pastikan hanya port nginx terbuka (sudah).

---

*Audit mengikuti metodologi `anthropics/claude-code-security-review`. Tidak ada temuan kritis yang tersisa setelah perbaikan HIGH-01.*
