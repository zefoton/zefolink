# mysrc - Zefolink — Dokumentasi Pengembang (docs-dev)

Dokumentasi teknis untuk pengembangan & operasional mysrc - Zefolink. Versi "hidup" —
selalu diperbarui bersama kode. Untuk panduan ringkas agen AI, lihat `AGENTS.md`.

## Daftar Isi

1. [Arsitektur & Stack](#arsitektur--stack)
2. [Struktur Direktori](#struktur-direktori)
3. [Setup Lokal](#setup-lokal)
4. [Environment Variables](#environment-variables)
5. [Rate Limit](#rate-limit)
6. [Cloudflare Turnstile](#cloudflare-turnstile)
7. [Akun Admin Awal (AdminSeeder)](#akun-admin-awal-adminseeder)
8. [SMTP / Email](#smtp--email)
9. [Push Notification](#push-notification)
10. [Base URL & Custom Domain](#base-url--custom-domain)
11. [Database & Backup](#database--backup)
12. [Panel Admin (Analitik Situs, Backup Manager, Dokumentasi Developer)](#panel-admin-analitik-situs-backup-manager-dokumentasi-developer)
13. [Deploy dengan start.sh](#deploy-dengan-startsh)
14. [Deploy dengan Docker (produksi)](#deploy-dengan-docker-produksi)
15. [Mode Publik: PORT=80, Cloudflare, reverse proxy](#mode-publik-port80-cloudflare-reverse-proxy)
16. [Self-Hosting (untuk developer / pembeli source code)](#self-hosting-untuk-developer--pembeli-source-code)
17. [Pindah Server (migrasi dengan Docker)](#pindah-server-migrasi-dengan-docker)
18. [Testing](#testing)
19. [Troubleshooting](#troubleshooting)

---

## Arsitektur & Stack

- **Laravel 13** (PHP 8.4+), Breeze untuk auth.
- **Frontend**: Blade + Tailwind CSS (dark mode paksa), Alpine.js, Chart.js, SortableJS.
- **Database**: PostgreSQL 17 (Docker, volume `beznlink_pgdata`) — **satu-satunya
  DB**. SQLite sudah dihapus total (kode, config, test, docs). Dev lokal dan
  produksi sama-sama PostgreSQL.
- **Routing**: semua route aplikasi di `routes/web.php`, route auth Breeze di
  `routes/auth.php` (di-`require` di akhir `web.php`). Route publik resolusi
  (`/{code}`, `/@{username}`) diletakkan **paling akhir** agar tidak menimpa
  route lain, dengan constraint regex `[A-Za-z0-9_-]+`.
- **Middleware admin**: alias `admin` di `bootstrap/app.php`
  (`EnsureUserIsAdmin`), dipakai untuk seluruh `/admin/*`.
- **Gate admin**: `EnsureAdminConfigured` (web prepend, `bootstrap/app.php`) —
  selama `ADMIN_EMAIL`/`ADMIN_PASSWORD` kosong, `/login` & `/register` (GET/POST)
  menjawab HTTP 503 dengan `errors.admin-not-configured`; halaman lain normal.

### Alur request publik (shortlink)

```
GET /{code}
  → RedirectController::resolve()
    1. Cocokkan custom domain terverifikasi dari host request, jika ada.
    2. Jatuh ke domain_id IS NULL (domain utama).
    3. Fallback pencocokan global agar link tak pernah 404.
  → catat Click (ClickTracker) → redirect 302 ke URL target.
```

### Biolink (`/@username`)

- Render publik ada di `resources/views/public/_biolink_render.blade.php`
  (dipakai ulang untuk preview dashboard).
- **Tipe item** (`BiolinkItem::TYPES`): `link`, `social`, `contact`.
  Tipe lama `video`/`gallery`/`product` sudah dihapus dari editor dan basis
  data (migration `…_remove_retired_biolink_types` menghapus baris lama).
  Tipe tak dikenal yang dikirim ke controller jatuh ke `link`; render
  men-skip tipe di luar daftar (defense in depth).
- **Tombol sosial di atas**: semua item bertipe `social` dikumpulkan jadi satu
  baris `flex flex-wrap` di bagian atas halaman (tepat di bawah header, di atas
  kartu link) — di mana pun posisinya di editor (`$socials`/`$cards` split di
  `_biolink_render`). Urutan kartu link/kontak tetap sesuai editor.
- **Tinggi seragam**: semua varian `button_style` memakai `border-2`
  (transparan kecuali `outline`) sehingga tidak ada lompatan tinggi 4px.
- **Kartu kontak tanpa URL**: item bertipe `contact` tidak punya URL — rule
  `url` di `BiolinkController` hanya berlaku untuk `link`/`social`, dan form
  memakai **satu** input URL bersama (`x-show`) untuk kedua tipe itu (duplikat
  input bernama `url` dulu membuat input terakhir yang kosong menang saat
  submit). Sisa URL dari tipe lama tidak lagi tampil di halaman biolink maupun
  daftar link dashboard.
- **Jarak antar tombol lega**: kontainer item memakai `space-y-5` (20px) agar
  daftar tombol tidak terlihat berdempetan.
- **Posisi tombol** default rata tengah
  mengatur perataan header, kartu, dan baris sosial.

## Struktur Direktori

| Path | Isi |
|---|---|
| `app/Services/` | `ShortcodeGenerator`, `ClickTracker`, `AnalyticsService`, `QRCodeGenerator`, `GeoipService`, `TurnstileService` |
| `app/Http/Controllers/` | Controller web: `RedirectController`, `ShortlinkController`, `BiolinkController`, `AdminController`, `DashboardController`, `UserDomainController`, `DomainController`, `DomainRequestController`, `ReportController`, dll. |
| `app/Models/` | `User`, `Shortlink`, `Biolink`, `BiolinkItem`, `Click`, `Domain`, `DomainRequest`, `Report`, `Setting`, `LoginLog`, `ActivityLog` |
| `app/Support/` | `SiteSettings`, `BiolinkTheme`, `ActivityLogger`, `IpAnonymizer`, `ClickTracker`, `DnsResolver`, `AdminNotifications`, `ReservedPaths` |
| `app/Listeners/` | `WriteLoginLog`, `WriteFailedLoginLog`, `WriteLogoutLog` — login audit trail |
| `routes/web.php` | Route aplikasi (semua route kecuali auth) |
| `routes/auth.php` | Route auth Breeze |
| `config/shortlink.php` | Fallback base URL, TTL anonim, paket custom domain, auto-verify |
| `config/turnstile.php` | Konfigurasi Turnstile (dari env) |
| `database/seeders/` | `DatabaseSeeder`, `SettingSeeder`, `AdminSeeder` |
| `resources/views/` | `admin/`, `auth/`, `dashboard/`, `public/`, `components/` |
| `docs-dev/` | Dokumen ini |

## Setup Lokal

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install
cp .env.example .env        # bila .env.example tidak ada, buat .env manual
php artisan key:generate
php artisan migrate --seed   # DatabaseSeeder (SettingSeeder/AdminSeeder dijalankan manual)
php artisan storage:link
npm run build
php artisan serve
```

> Setup membutuhkan instance PostgreSQL yang bisa dijangkau (mis. container
> `bezn-pgtest` port `55432` untuk tes, lihat `phpunit.xml`). Tidak ada SQLite.

Setting sistem domain + `base_url` tersedia via:

```bash
php artisan db:seed --class=Database\Seeders\SettingSeeder
php artisan db:seed --class=Database\Seeders\AdminSeeder
```

## Environment Variables

Daftar lengkap ada di `.env.example`. Variabel penting:

| Variabel | Contoh | Keterangan |
|---|---|---|
| `APP_URL` | `http://localhost:8000` | Hanya fallback terakhir; base URL sebenarnya dari panel admin (`SiteSettings`) |
| `APP_TIMEZONE` | `Asia/Jakarta` | Zona waktu Laravel (`config('app.timezone')`, dibaca dari env, default `UTC`). **Wajib** `Asia/Jakarta` di Docker agar jam OS container (`ENV TZ` + `tzdata` di Dockerfile) cocok dengan jadwal `BACKUP_AT` di `backup-loop.sh` yang memakai `date` shell |
| `SHORTLINK_BASE_URL` | — | Fallback `config('shortlink.base_url')` |
| `DB_CONNECTION` | `pgsql` | `pgsql` di Docker (`.env.docker`) dan dev/test — satu-satunya driver |
| `DB_HOST` | `db` | Nama service Postgres di compose (`db`), port `5432` |
| `DB_PASSWORD` | (rahasia) | **Wajib diisi** di `.env.docker` — compose menolak start bila kosong (auto-generate via `start.sh`) |
| `TURNSTILE_ENABLED` | `true` | Aktifkan Turnstile (`false` di `phpunit.xml`) |
| `TURNSTILE_SITE_KEY` | `0x4AAAA…` | Site key publik widget |
| `TURNSTILE_SECRET` | (rahasia) | Secret verifikasi; **jangan pernah di-commit** |
| `TURNSTILE_VERIFY_URL` | (default) | Endpoint siteverify (default Cloudflare canonical) |
| `ADMIN_NAME` | `Admin` | Nama akun admin awal (AdminSeeder) |
| `ADMIN_EMAIL` | `admin@…` | Email akun admin awal |
| `ADMIN_USERNAME` | (opsional) | Username eksplisit admin — **terpisah dari email**, tidak pernah diturunkan dari email. Kosong = admin tanpa username/biolink |
| `ADMIN_PASSWORD` | (rahasia) | Password admin awal; **kosong = seeder di-skip + login/register 503** |
| `MAIL_MAILER` | `log` / `smtp` | Pengiriman email; `log` untuk dev |
| `SHORTLINK_AUTO_VERIFY_DOMAINS` | `false` | Auto-verifikasi custom domain tanpa DNS TXT — **harus `false` di produksi** (verifikasi DNS wajib) |
| `SHORTLINK_CNAME_TARGET` | `proxy-origin.zefoton.com` | Host target CNAME custom domain user (tanpa skema, harus **DNS-only** di sisi kita). Isi bila domain utama di belakang Cloudflare/CDN (lihat *Custom Domain & Error 1014*) — kosong = host dari base URL |
| *(hardcoded)* | `90` | TTL tautan anonim (hari) — dikunci di `config/shortlink.php`, tidak bisa diubah runtime |
| `BACKUP_AT` | `02:00` | Jadwal autobackup harian (jam container) |
| `BACKUP_KEEP` | `5` | Jumlah **file backup terbaru** yang dipertahankan; file terlama dihapus penuh tiap backup selesai (selalu 5 terbaru, termasuk safety dump `pre-restore`) |
| `PORT` | `9090` | Port host nginx (Docker) |

> Aturan: **tidak ada secret di repo**. `.env` / `.env.docker` di-`.gitignore`;
> secret hanya lewat env. `TURNSTILE_SECRET` dan `ADMIN_PASSWORD` wajib diisi
> saat deploy.

## Rate Limit

| Endpoint | Batas | Definisi |
|---|---|---|
| `POST /register` | 5 / menit | `throttle:5,1` (routes/auth.php) |
| `POST /login` | 10 / menit | `throttle:10,1` (routes/auth.php) + `RateLimiter` per-email di `LoginRequest` |
| `POST /shorten` | 10 / menit | `throttle:10,1` (routes/web.php) |
| `POST /report` | 5 / menit | `throttle:5,1` (routes/web.php) |

Login juga dibatasi per-email (2 percobaan / 1 menit / email) di `LoginRequest`
melalui `Illuminate\Support\Facades\RateLimiter`.

## Cloudflare Turnstile

Widget dipasang di: login, register, report, dan form shortener di halaman
utama. Menyalakan/mematikan lewat env `TURNSTILE_ENABLED`; **saat enabled,
verifikasi fail-closed** (token hilang/rusak/secret kosong ⇒ ditolak).

Alur:

1. `resources/views/components/turnstile.blade.php` merender div `cf-turnstile`
   dengan `data-action="turnstile-spin-v2"`. Script `api.js` dimuat di
   `layouts/guest.blade.php` dan `public/_layout.blade.php` **hanya saat enabled**.
2. Submit form mengirim `cf-turnstile-response` (token).
3. Rule validasi `turnstile` (implicit, terdaftar di `AppServiceProvider`) →
   `TurnstileService::verify()`.
4. `TurnstileService` memanggil `POST https://challenges.cloudflare.com/turnstile/v0/siteverify`
   (default; bisa dioverride `TURNSTILE_VERIFY_URL`), membandingkan
   `success === true`, plus cek `hostname` bila `TURNSTILE_EXPECT_HOSTNAME`
   diisi. Service mengembalikan `false` saat verifikasi gagal/rahasia kosong.
   Saat `TURNSTILE_ENABLED=false`, rule langsung lulus tanpa memanggil service
   (keputusan ada di rule, bukan service).

Detail penting:

- Rule terdaftar dengan `Validator::extendImplicit()` sehingga berjalan **walau
  field tidak dikirim** (token hilang ⇒ ditolak saat enabled).
- Secret tidak boleh di-hard-code; diisi lewat env `TURNSTILE_SECRET` saat deploy.
- Di test, `phpunit.xml` menetapkan `TURNSTILE_ENABLED=false` sehingga suite tetap
  hijau tanpa token.

## Akun Admin Awal (AdminSeeder)

`database/seeders/AdminSeeder.php` membuat/memperbarui akun admin dari env:

```bash
ADMIN_NAME="Nama Admin"
ADMIN_EMAIL=admin@zefoton.com
ADMIN_USERNAME=admin       # opsional: username eksplisit, terpisah dari email
ADMIN_PASSWORD="password-kuat-..."
```

- Idempotent: dibuat/update berdasar email; role dipaksa `admin`, password
  di-hash ulang.
- **Username tidak pernah diturunkan dari email** — username & email adalah dua
  entitas berbeda. Username hanya dipakai bila `ADMIN_USERNAME` diisi; bila
  kosong, admin dibuat tanpa username/biolink.
- Membuat/update biolink admin **hanya bila `ADMIN_USERNAME` diisi**; username
  biolink yang sudah ada dipertahankan (tidak ditimpa setiap boot).
- Bila `ADMIN_PASSWORD` kosong → seeder **di-skip** (aman untuk staging awal).
- Dipanggil otomatis oleh `start.sh` dan `docker/php/entrypoint.sh` setelah
  migrasi + SettingSeeder.

### Gate login/registrasi (EnsureAdminConfigured)

Selama `ADMIN_EMAIL` **atau** `ADMIN_PASSWORD` kosong di env, `/login` dan
`/register` (GET & POST) menjawab **HTTP 503** dengan halaman
`errors/admin-not-configured` ("Login & pendaftaran belum aktif"). Semua yang
lain tetap normal: halaman depan, shortener anonim, redirect shortlink
(`/{code}`), biolink (`/@user`). Setelah keduanya diisi, jalankan
`php artisan config:clear` (atau `./stop.sh && ./start.sh`) — akun admin
dibuat otomatis oleh AdminSeeder.

Middleware: `app/Http/Middleware/EnsureAdminConfigured.php` (web prepend di
`bootstrap/app.php`); kredensial dibaca dari `config/shortlink.php`.

### Fallback (lupa isi ADMIN_* di env)

Bila akun admin belum dibuat (env kosong), pakai command manual tanpa env:

```bash
# Angkat user yang sudah ada menjadi admin (username yang ada tetap dipakai):
php artisan beznlink:make-admin user@example.com

# Atau buat akun admin baru (username WAJIB eksplisit, password diminta
# interaktif bila tidak lewat --password):
php artisan beznlink:make-admin admin@zefoton.com --username=admin --name="Admin" --password="rahasia-kuat"
```

Command ini (di `routes/console.php`) menangani dua kasus: mempromosikan user
yang ada (password lama dipertahankan bila `--password` tidak diberikan) atau
membuat akun baru lengkap dengan biolink. Untuk akun baru, **`--username`
wajib diisi** — username tidak pernah diturunkan dari email. Semua pendaftaran
publik tetap ber-role `user`; hanya promosi oleh admin (panel `/admin`) atau
command di
atas yang menghasilkan role `admin`.

## SMTP / Email

Default `MAIL_MAILER=log` (email ditulis ke `storage/logs/laravel.log`).
Untuk pengiriman nyata:

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=user@example.com
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@beznlink.xyz
MAIL_FROM_NAME="${APP_NAME}"
```

Saat ini tidak ada email transaksional (forgot-password dihapus); pengaturan
SMTP disiapkan untuk kebutuhan masa depan.

## Push Notification

**Tidak ada.** Tidak ada web push, email push, maupun notifikasi sistem.
Model `User` hanya memakai `Notifiable` (trait bawaan) untuk skema tabel
`notifications`. Jika fitur notifikasi dibutuhkan nanti, mulai dari:
`php artisan make:notification`, periksa `config/shortlink.php` untuk konfigurasi.

## Base URL & Custom Domain

`SiteSettings::baseUrl()` (app/Support/SiteSettings.php) menentukan base URL
dengan prioritas:

1. Custom domain terverifikasi milik link (`domain_id`).
2. Domain sistem utama (`is_primary` + `is_verified` + `user_id IS NULL`).
3. `settings` key `base_url` (edit di `/admin/settings`).
4. `config('shortlink.base_url')` → `SHORTLINK_BASE_URL` env → `APP_URL`.

Admin mengelola **domain sistem** di `/admin/domains` (hanya `user_id IS NULL`).
**Domain milik user** (hasil request yang disetujui) dikelola di `/admin/domain-requests`
(sidebar admin "Domain User") — list domain user + edit inline + tombol Review request.
`/dashboard/domains` admin-only (legacy, sama-sama khusus domain sistem).

### Verifikasi DNS custom domain user (CNAME + routing + TXT)

Domain milik user (hasil Req Domain yang disetujui) diverifikasi lewat cek
**langsung ke DNS publik + probe HTTP** (`Domain::dnsStatus()` via
`app/Support/DnsResolver.php` — `dns_get_record` + `Http`), jadi tidak bisa
dipalsukan:

1. **CNAME / routing** — host terdeteksi terdelegasi bila salah satu berlaku:
   - **CNAME literal** `host` → `Domain::cnameTarget()` (host polos, tanpa skema).
     Prioritas: setting admin **"Domain Verifikasi"** (`cname_target`, diedit di
     `/admin/domains`) → `SHORTLINK_CNAME_TARGET` env → host dari base URL.
   - **Domain sampai ke origin mysrc - Zefolink** (`DnsResolver::reachesOrigin()`): GET
     `https://` lalu `http://` root tanpa redirect — **302 → host base** dihitung
     (signature middleware `resolve-custom-domain` untuk domain belum verified),
     **200 dengan marker `build/assets/`** juga dihitung. Hasil di-cache 60 detik
     per host. Ini menangani apex domain di belakang Cloudflare/CDN: CNAME
     di-flatten menjadi A record, jadi tidak pernah muncul CNAME literal.
2. **TXT** — `host` → token kepemilikan `Domain::expectedTxt()`, format
   `beznlink-verify-` + 40 karakter acak huruf kecil (selalu wajib).

Panduan lengkap untuk user ada di halaman detail request (`/dashboard/domain-requests/{r}`,
view `_dns-guide.blade.php`), termasuk langkah per-langkah untuk Cloudflare.
Kalau domain sudah jalan tapi tetap belum terdeteksi, user diarahkan ke
halaman Kontak (tertulis di guide + status DNS di dashboard).

### Custom Domain & Error 1014 (CNAME Cross-User Banned)

Error **1014 "CNAME Cross-User Banned"** muncul dari Cloudflare ketika sebuah
hostname di-proxy (Cloudflare **Proxied / awan oranye**) dan CNAME-nya menunjuk
ke hostname milik **akun Cloudflare lain** yang juga di-proxy. Karena
`proxy-origin.zefoton.com` (target CNAME user) sengaja dibuat **DNS-only
(awan abu-abu) di sisi Zefoton Technologies**, CNAME user yang di-*proxy* justru AMAN —
proxy Cloudflare berakhir di origin Zefoton Technologies, bukan di edge akun lain.

Aturan yang benar:

- **Target CNAME = hostname polos** (`proxy-origin.zefoton.com`), **tanpa
  `http://`/`https://`, tanpa garis miring.** Record TXT tidak pernah di-proxy:
  tidak ada pilihan awan, tidak ada protokol.
- **Pilihan "HTTP / HTTPS" di panel DNS:** beberapa penyedia menampilkan
  pilihan HTTP/HTTPS saat menyimpan record — itu khusus record bertipe
  *URL Redirect / Forward*, bukan untuk CNAME/TXT. Untuk CNAME cukup isi
  target polos; jangan memilih/menambahkan protokol.
- **Apex + Cloudflare:** CNAME di root di-flatten (CNAME flattening / ALIAS).
  Kalau di-proxy, DNS publik menampilkan record A edge Cloudflare — itu normal;
  verifikasi mengandalkan probe routing, bukan record CNAME literal.

**Penting — chain DNS harus berakhir di origin, bukan di edge CDN.** Bila
target CNAME di-proxy Cloudflare (bukan DNS-only), request dengan `Host` custom
domain berhenti di edge dan tidak sampai ke aplikasi. Solusi yang disarankan
(konfigurasi produksi saat ini):

1. Tambahkan alias DNS-only di zona `zefoton.com`, misal record A
   `proxy-origin.zefoton.com → IP-ORIGIN` dengan **awan abu-abu** (DNS only).
2. Isi **"Domain Verifikasi"** di `/admin/domains` = `proxy-origin.zefoton.com`
   (atau `SHORTLINK_CNAME_TARGET=proxy-origin.zefoton.com` lalu `config:clear`).
   User lalu CNAME ke `proxy-origin.zefoton.com`, dan chain-nya berakhir
   langsung di origin server — request custom domain masuk aplikasi normal,
   tanpa Error 1014.
3. Pastikan nginx origin menerima `Host` apa pun: Docker sudah `server_name _`
   (catch-all). Di belakang reverse proxy panel (mis. aaPanel), buat **default
   vhost** (`server_name _`) yang mem-proxy semua host ke `127.0.0.1:9090`,
   supaya host custom domain mana pun diteruskan ke aplikasi (lihat *Mode
   Publik*).

**HTTPS untuk custom domain:** aplikasi melayani HTTP di origin (port 80/9090).
HTTPS di custom domain bukan urusan mysrc - Zefolink — itu dikelola pemilik domain
sendiri (mis. proxy Cloudflare sendiri dengan record A ke IP origin, atau
registrar lain). Untuk CNAME ke mysrc - Zefolink cukup HTTP / tanpa skema.

## Database & Backup

Produksi: PostgreSQL 17 di Docker (volume `beznlink_pgdata`). Dev/test juga
PostgreSQL (satu-satunya DB; SQLite sudah dihapus).

`./backup.sh` (manual/on-demand):

- `pg_dump -Fc` (custom format) via container `db`, lalu gzip.
- Output: `backups/beznlink-YYYYMMDD-HHMMSS.dump.gz`.
- **Retensi selalu 5**: hanya `BACKUP_KEEP` file terbaru yang disimpan (default 5),
  file terlama **dihapus penuh** setiap kali backup selesai — folder backup tidak
  pernah menumpuk dan selalu berisi 5 backup paling baru. Konfigurasi via env
  `BACKUP_DIR`, `BACKUP_KEEP`.

Autobackup harian (service `backup` di compose):

- Menjalankan `docker/php/backup-loop.sh` — `pg_dump -Fc` tiap `BACKUP_AT`
  (default `02:00`), gzip, simpan ke volume `beznlink_backups` + dicerminkan
  ke `./backups/` di host, pruning sesuai `BACKUP_KEEP` (default 5) di kedua
  lokasi.
- `BACKUP_ON_START=true` untuk backup langsung saat container mulai.
- **Jam container**: `backup-loop.sh` menjadwalkan dengan `date` shell, jadi jam
  OS container harus `Asia/Jakarta` — Dockerfile menetapkan `ENV TZ=Asia/Jakarta`
  (+ paket `tzdata`) sehingga `BACKUP_AT=02:00` benar-benar jam 02:00 WIB.
  Laravel sendiri membaca `APP_TIMEZONE` dari env.

Restore: `./restore.sh <file.dump.gz>` (bikin backup pengaman dulu, stop
app/worker/scheduler, `pg_restore --clean --if-exists`, lalu start lagi).
Backup pengaman bernama `pre-restore-*.dump.gz` **ikut di-prune** — hanya
`BACKUP_KEEP` file terbaru (default 5) yang tersisa di `backups/`.

**Unggah & restore via panel** (`/admin/backups`): form unggah dibatasi format
`.gz` (sesuai file yang diunduh); file diverifikasi magic bytes `PGDMP`
(format custom `pg_dump`) sebelum disimpan. **CLI**
`php artisan beznlink:restore <file>` menerima **semua nama file** (.dump,
.dump.gz, atau bebas) asal isinya dump mysrc - Zefolink yang valid — pembuatan backup
pengaman, dekompresi gzip, dan `pg_restore --clean --if-exists` dipakai bersama
oleh web & CLI lewat `App\Services\DatabaseRestoreService`.

Catatan: IP dianonimkan sebelum disimpan (`ClickTracker::anonymizeIp()`);
GeoIP hanya memetakan localhost/private → "ID / Localhost" (privacy-first).

### Primary Keys UUID (ordered, UUIDv7-style)

Semua tabel aplikasi (`users`, `shortlinks`, `biolinks`, `biolink_items`,
`clicks`, `domains`, `reports`, `settings`) memakai **ordered UUID** sebagai
primary key — kolom `id` dan semua kolom FK bertipe `uuid`. Tabel framework
(`jobs`, `failed_jobs`, `job_batches`, `sessions`, `cache`, `migrations`)
tetap bertipe default Laravel.

- Sumber: trait `app/Models/Concerns/UsesOrderedUuids.php` =
  `HasUuids` + `Str::orderedUuid()` (kronologis, jadi `orderBy('id')` tetap
  urut waktu). **Jangan cast id ke `int` di model/code.**
- Basis kode lama masih pakai bigint? Migrasi in-place:
  ```bash
  php artisan beznlink:convert-ids-to-uuid            # jalan
  php artisan beznlink:convert-ids-to-uuid --dry-run  # cek dulu tanpa menulis
  ```
  Command ini idempotent & transaksional: drop FK → backfill `id_new` →
  rewrite kolom anak → rewrite polymorphic `clicks.link_id` satu pass → swap
  PK → restore FK/nullability/indexes. Klik yang menunjuk link yang sudah
  dihapus ikut dibuang dan dihitung. Migrasi dengan `migrate:fresh` langsung
  menghasilkan UUID tanpa perlu command ini.
- DB baru yang dibuat dari migration sekarang otomatis UUID; command di atas
  hanya untuk mengkonversi basis data legacy.

## Panel Admin (Analitik Situs, Backup Manager, Dokumentasi Developer)

Selain manajemen pengguna/shortlink/domain/laporan/pengaturan, panel admin
memiliki tiga area baru:

### Analitik Situs (`/admin/analytics`)

Pelacakan kunjungan anonim di halaman publik (privacy-first):

- Middleware `track-visit` (`app/Http/Middleware/TrackSiteVisit.php`, alias di
  `bootstrap/app.php`) dipasang di halaman marketing, `/s/{code}/ready`,
  `/{code}`, dan `/@{username}`. Hanya GET berstatus 200 yang dicatat; bot
  di-skip via pola UA; IP dianonimkan (`IpAnonymizer::anonymize()`); device/
  browser/OS diparsing oleh `ClickTracker::parseUserAgent()`.
- Data di tabel `site_visits` (ordered UUID, index `[path, created_at]`).
- Dashboard: kunjungan & registrasi hari ini/minggu ini (dengan % vs periode
  sebelumnya), tren 30 hari (Chart.js), device, browser, per jam, top pages,
  top referrer.

### Backup Manager (`/admin/backups`)

Kelola dump PostgreSQL langsung dari panel:

- `createBackup()`: `pg_dump -Fc` + gzip → `storage/app/backups/` (volume
  `beznlink_backups`, sama dengan yang dipakai container `backup` dan dicerminkan
  ke `./backups/` host).
- Unduh file dump (`GET /admin/backups/download/{file}`) atau stream dump segar
  (`GET /admin/backup`, legacy).
- Restore: wajib mengetik nama file (konfirmasi), dibuatkan `pre-restore-*`
  safety dump dulu, lalu `pg_restore --clean --if-exists` + `optimize:clear`.
- Path traversal digagalkan oleh `resolveBackupPath()` (realpath must stay di
  dalam backup dir). Hapus file via `DELETE /admin/backups/{file}`.
- Service `app` me-mount `beznlink_backups` di `storage/app/backups`;
  `docker/php/entrypoint.sh` mkdir + chown direktori tersebut.

### Dokumentasi Developer (`/admin/docs`)

16 topik dokumentasi teknis multi-halaman di dalam panel (sumber:
`docs-dev/README.md`). Konten di `resources/views/admin/docs/pages/*.blade.php`,
daftar topik di konstanta `AdminController::DEV_DOCS`.

### Log Sistem (`/admin/logs`)

Panel admin menyediakan halaman penuh untuk semua jejak sistem, dalam 4 tab
(jendela selalu 14 hari terakhir — log lebih lama otomatis dihapus):

- **Error** — membaca **SEMUA** file log Laravel harian
  (`storage/logs/laravel-YYYY-MM-DD.log`) via `app/Support/LogInspector.php`,
  bukan hanya file hari ini dan bukan dari console browser. Entry
  ERROR/CRITICAL/ALERT/EMERGENCY diparsing termasuk stack trace multi-baris,
  dan pesan exception diekstrak dari konteks JSON trailing (kelas + pesan +
  file/baris). Tombol "Bersihkan Log Error" mengosongkan seluruh file log.
- **Sistem** — semua `site_visits` (pengunjung anonim yang dilacak oleh
  middleware `track-visit`).
- **Login** — tabel `login_logs`: setiap upaya login (berhasil/gagal) dengan
  email/alamat IP yang dianonimkan + user agent.
- **Aktivitas** — tabel `activity_logs`: aksi penting yang direkam oleh
  `ActivityLogger` (buat/edit/hapus shortlink, biolink, domain, laporan, login,
  logout, perubahan target domain, dsb.).

Setiap tab punya tombol **"Unduh Log (.log)"** yang men-stream data tab tersebut
dalam rentang 14 hari sebagai file teks `.log` (`admin.logs.download`,
`AdminController::downloadLogs`).

> **Keamanan / WAF**: log keamanan ala-WAF (403/419/429) yang sempat ada sebagai
> tab "Keamanan" dihapus (v1.4.2) — penanganan WAF diserahkan ke lapisan reverse
> proxy/edge. Tabel `security_logs` di-drop lewat migrasi.

Event listener `WriteLoginLog`, `WriteFailedLoginLog`, `WriteLogoutLog` menangkap
Laravel auth events `Login`, `Failed`, `Logout`. Listener di `app/Listeners/`
di-auto-discover oleh framework — tidak perlu didaftarkan manual (mendaftarkannya
juga di `AppServiceProvider` akan membuat setiap event terproses 2×).
`ActivityLogger::log()` dipanggil dari controller untuk setiap aksi signifikan —
logging bersifat best-effort (try/catch) sehingga kegagalan INSERT tidak akan
pernah memutus request asal. Semua IP dianonimkan via `IpAnonymizer::anonymize()`.

**Retensi (masa simpan)**: SEMUA log — `login_logs`, `activity_logs`,
`site_visits`, dan file `laravel-*.log` — otomatis dihapus
setelah **14 hari (2 minggu)** oleh `php artisan beznlink:prune-logs`
(dijadwalkan tiap hari 03:40 di `routes/console.php`). Admin/user tidak perlu
membersihkan manual; keterangan retensi ini ditampilkan di halaman log.

### Penangguhan Akun Pengguna

Admin bisa menonaktifkan akun user dari dua tempat:

- **Daftar Pengguna** (`/admin/users`) — kolom **Status** menampilkan badge
  **Aktif** (hijau) atau **Ditangguhkan** (merah). Tombol gembok/buka gembok
  memanggil `POST /admin/users/{user}/toggle-active` (`AdminController::toggleActive`).
- **Detail Pengguna** (`/admin/users/{user}`) — tombol **Tangguhkan Akun** /
  **Aktifkan Akun** di sidebar kiri.

Saat akun ditangguhkan:

- Middleware `EnsureUserIsActive` (`app/Http/Middleware/EnsureUserIsActive.php`)
  memeriksa `is_active` di setiap request. Jika `false`, pengguna di-logout,
  session di-invalidate, dan diarahkan ke `/login` dengan pesan:
  *"Akun Anda telah ditangguhkan. Silakan hubungi dukungan untuk bantuan."*
- `LoginRequest::authenticate()` menolak login sejak awal (sebelum cek password)
  jika `is_active = false`, mencegah brute-force yang tidak perlu.
- Kolom `is_active` (boolean, default `true`) ditambahkan via migrasi
  `2026_08_12_000006_add_is_active_to_users_table`.

Admin tidak bisa menangguhkan akun sendiri (guard `abort_if` di controller).

### Log Aktivitas User (`/dashboard/logs`)

Setiap user bisa melihat audit trail pribadi mereka — hanya 2 tab:

- **Login** — riwayat login berhasil/gagal akun mereka.
- **Aktivitas** — semua aksi yang mereka lakukan (update biolink, tambah/hapus
  link, ganti domain, dll.).

Data disaring per-user (`auth()->id`) sehingga user tidak bisa melihat jejak orang
lain. Log juga dihapus otomatis setelah 14 hari (sama seperti log admin).

### Iklan Halaman Pengalihan (Splash)

Klik shortlink aktif menampilkan halaman pengalihan (`public/splash.blade.php`,
countdown 3 detik) sebelum redirect ke tujuan. Halaman ini **satu-satunya** tempat
iklan ditampilkan:

- **Google AdSense** dikelola di halaman admin baru **`/admin/ads`** (sidebar
  **Iklan**). Admin menempelkan script AdSense ke textarea, mengaktifkan/nonaktifkan,
  dan melihat analitik impressions.
- Model `Ad` (`app/Models/Ad.php`) menyimpan script AdSense + flag `is_active`
  + counter `impressions`/`clicks`. Tabel `ads` dibuat via migrasi
  `2026_08_12_000007_create_ads_table`.
- Saat halaman splash dimuat, `RedirectController::show()`/`unlock()` mengambil
  record `Ad` aktif, menambahkan `impressions`, dan meneruskannya ke view.
- Halaman lain (beranda, dashboard, biolink, docs, logs, settings) **TIDAK**
  pernah memuat iklan.
- ToS & Privacy sudah memuat pasal disclosure iklan + cookie pihak ketiga
  (`/terms`, `/privacy`).

## Deploy dengan start.sh

Server baru (menginstal Docker + compose plugin otomatis, sekali dengan sudo):

```bash
git clone git@gitlab.com:bezn.project/beznlink.git
cd beznlink
./start.sh 9090
# lalu isi ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET di .env.docker
# dan jalankan ulang: ./stop.sh && ./start.sh
```

`start.sh`: buat `.env.docker` dari `.env.docker.example` (termasuk
`DB_PASSWORD` acak bila kosong) → build image → up `db/app/nginx/worker/
scheduler/backup` → migrasi + SettingSeeder + AdminSeeder (di entrypoint
container `app`) → serve nginx di `0.0.0.0:<PORT>` (default 9090).

- `--build`: paksa rebuild image.
- `--fresh`: reset total — hapus volume (termasuk DATABASE), dengan konfirmasi
  `ya` + backup pengaman otomatis.
- Publik tanpa reverse proxy: `PORT=80 ./start.sh` (lihat bagian *Mode Publik*).
- Panduan pindah server lengkap: *Pindah Server (migrasi dengan Docker)*.

## Deploy dengan Docker (produksi)

```bash
cp .env.docker.example .env.docker   # lalu isi ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET
docker compose up -d --build         # atau: ./start.sh
# akses: http://localhost:9090 (PORT dari .env.docker, default 9090)
```

- Service: `db` (PostgreSQL 17), `app` (php-fpm, jalankan migrasi +
  SettingSeeder + AdminSeeder hanya bila `RUN_SETUP=true`), `nginx` (port
  `9090:80`), `worker` (queue:work), `scheduler` (schedule:work), `backup`
  (autobackup harian).
- Data di volume: `beznlink_pgdata` (DB), `beznlink_storage` (upload/log/
  APP_KEY/aset build), `beznlink_backups` (dump). `docker compose down` aman.
- `APP_KEY` dipertahankan di `storage/.app_key` (shared volume).
- Migrasi dilakukan hanya di container `app`; worker/scheduler/backup skip DB.
- Ganti port host via `PORT` di `.env.docker`.
- nginx memakai `resolver 127.0.0.11` + `set $upstream_app` agar selalu
  menunjuk container `app` yang hidup (tahan rebuild/restart app).

## Mode Publik: PORT=80, Cloudflare, reverse proxy

Semua logika aplikasi ada di Docker (port nginx **host** = `PORT` di
`.env.docker`, default `9090`). Cara menjadikannya publik:

**A. Langsung `PORT=80` (paling portabel — tidak butuh server web lain):**

```bash
PORT=80 ./start.sh        # nginx Docker menempel 0.0.0.0:80
```

Cocok bila host tidak memakai port 80 untuk hal lain (server baru tanpa
panel/nginx). Setelah itu tinggal arahkan DNS: `mysrc.me A → IP-SERVER`.

**B. Di belakang reverse proxy (mis. nginx panel seperti aaPanel):**

Vhost host mem-proxy `* → http://127.0.0.1:9090`. Contoh blok lokasi:

```nginx
location ^~ / {
    proxy_pass http://127.0.0.1:9090;
    proxy_set_header Host $http_host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;   # opsional; Cloudflare sudah mengirimnya
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
}
```

Jangan menimpa `X-Forwarded-Proto` bila Cloudflare sudah ada di depan —
Cloudflare mengirim header yang sesuai skema klien (https), dan Laravel
memakai `trustProxies(at: '*')` + `fastcgi_param HTTPS $http_x_forwarded_proto`
di `docker/nginx/default.conf` untuk mendeteksi HTTPS.

**Cloudflare (Flexible SSL):** `mysrc.me` di-proxy Cloudflare dengan SSL mode
**Flexible** — TLS berakhir di Cloudflare, origin cukup HTTP port 80 (mode A di
atas, atau vhost panel yang listen 80). Aktifkan **Always Use HTTPS** di
dashboard Cloudflare agar `http://mysrc.me` diarahkan ke `https://mysrc.me`.
Status origin bisa dicek via `https://mysrc.me/up`.

## Self-Hosting (untuk developer / pembeli source code)

### VPS atau shared hosting?

**Gunakan VPS, bukan shared hosting.** mysrc - Zefolink butuh Docker + PostgreSQL +
queue worker + scheduler — semuanya membutuhkan akses root (instalasi Docker,
`sudo`, dll). Shared hosting umumnya hanya menyediakan PHP/MySQL via FTP, tidak
bisa menjalankan Docker container, `queue:work` jangka panjang, maupun
PostgreSQL. Jika harus berbagi host, minimal VPS (KVM) dengan **akses root
penuh**; shared/cPanel hosting tidak didukung.

### Spesifikasi VPS minimum

- **CPU**: 1 vCPU (2 vCPU disarankan — ada 6 container berjalan).
- **RAM**: 1 GB bebas (2 GB disarankan). Postgres + PHP-FPM + worker + scheduler
  di container terpisah, sisa RAM kena overhead Docker itu sendiri.
- **Disk**: 10 GB (SSD disarankan; volume `beznlink_pgdata` tumbuh seiring klik
  tercatat — pantau bila trafik besar).
- **OS**: Linux (Debian/Ubuntu paling mudah), arsitektur amd64/arm64 (build
  image butuh Docker yang jalan native).
- **Firewall/security group**: buka port yang dipakai (lihat *Port default*),
  dan port 22 (SSH).

### Port default

| Port | Pemakai | Keterangan |
|---|---|---|
| `9090` | nginx container → host | Port utama aplikasi (`PORT` di `.env.docker`, default `9090`). `http://IP:9090` |
| `80` | nginx container → host | Bila memakai `PORT=80` (publik langsung tanpa reverse proxy) |
| `5432` | Postgres container | **Tidak diekspos ke host** (internal Docker network). Jangan buka ke publik |
| `22` | SSH | Akses server |

> DB hanya bisa diakses dari dalam network Docker. Koneksi PostgreSQL dari luar
> (mis. tool admin) perlu `docker compose exec db psql ...` atau expose port
> dengan hati-hati.

### Env-first untuk domain / base URL

Jangan mengetik domain langsung di admin panel sebagai langkah pertama. Urutan
yang benar untuk server baru:

1. Set `APP_URL` (dan opsional `SHORTLINK_BASE_URL`) di `.env.docker`.
2. `./stop.sh && ./start.sh` → migrasi + **SettingSeeder** otomatis membuat
   domain sistem + `base_url` dari `APP_URL`.
3. Cek/ubah di `/admin/domains` dan `/admin/settings` bila perlu — panel admin
   adalah sumber kebenaran utama setelah berjalan; env hanya inisialisasi awal.

### Username setelah akun dihapus

`users.username` dan `biolinks.username` keduanya unik dan dicocokkan
case-insensitive. Saat akun dihapus, dependen dihapus **eksplisit** (biolink +
shortlinks) di `ProfileController::destroy` dan `AdminController::destroyUser`
— username langsung bebas dipakai lagi. Bila masih ada username "terpakai"
dari akun yang sudah dihapus (mis. database legacy pindahan dari SQLite yang
FK cascade-nya hilang), bersihkan biolink yatim:

```bash
php artisan beznlink:cleanup-orphaned-biolinks            # hapus biolink yatim
php artisan beznlink:cleanup-orphaned-biolinks --dry-run  # cek dulu
```

Form registrasi punya live check (`GET /username/check` →
`RegisteredUserController@checkUsername`) yang menolak username terpakai
sebelum submit.

## Pindah Server (migrasi dengan Docker)

> Seluruh stack hidup di Docker + volume `beznlink_*`. Karena tidak ada
> instalasi native (PHP/Postgres/nginx) yang wajib, migrasi antar-server cukup:
> **clone → `./start.sh` → restore backup**. Data aman karena `docker compose
> down` tidak menghapus volume, dan `./backup.sh` mengekspor database.

1. **Di server lama — backup:** `./backup.sh` → hasil di `backups/beznlink-<stamp>.dump.gz`.

2. **Salin ke server baru** (lewat SCP/rsync, termasuk repo bila perlu):

   ```bash
   scp backups/beznlink-<stamp>.dump.gz user@IP-BARU:/srv/beznlink/backups/
   ```

3. **Di server baru — clone + env:**

   ```bash
   git clone git@gitlab.com:bezn.project/beznlink.git
   cd beznlink
   cp .env.docker.example .env.docker
   # isi minimal: ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET, APP_URL
   # opsional: PORT=80 agar langsung publik tanpa reverse proxy
   ```

4. **Start:** `./start.sh` — menginstal Docker bila belum ada (sekali, sudo),
   membuat DB PostgreSQL baru, migrasi + SettingSeeder + AdminSeeder, lalu up
   semua service. `./start.sh` harus jalan penuh sekali **sebelum** restore
   supaya skema DB sudah dibuat.

5. **Restore data:**

   ```bash
   ./restore.sh backups/beznlink-<stamp>.dump.gz
   ```

   Skrip ini membuat backup pengaman dulu, menghentikan app/worker/scheduler,
   menjalankan `pg_restore --clean --if-exists`, lalu menyalakan ulang.

6. **DNS/Cloudflare:** pindahkan record `mysrc.me A` ke IP server baru
   (atau ubah origin di Cloudflare). Setelah TTL lewat, verifikasi:

   ```bash
   curl -sI https://mysrc.me/up          # → 200
   curl -sI https://mysrc.me/login       # → 200
   ```

Catatan migrasi:

- `APP_KEY` dibuat otomatis di `storage/.app_key` pada boot pertama server baru
  (tidak perlu disalin; session yang lama akan invalid — hal yang wajar).
- `base_url`, nama app, tagline ikut terbawa karena tersimpan di
  tabel `settings` (bukan `.env`). TTL anonim dikunci di source code (90 hari),
  bukan di settings.
- `DB_PASSWORD` baru di `.env.docker` server baru tidak masalah — datanya
  direstore dari dump, bukan dari env.
- Kredensial Turnstile/Admin tidak ikut terbawa git; isi ulang di `.env.docker`
  server baru.

## Testing

```bash
composer test                        # config:clear + php artisan test
php artisan test                     # suite penuh (PostgreSQL) — 298 test hijau
php artisan test --filter=Name       # satu class
```

- 298 test, semuanya hijau di PostgreSQL (`phpunit.xml`) — SQLite sudah dihapus
  (kode, config, test, docs).
- `phpunit.xml` butuh Postgres yang bisa dijangkau dengan DB `beznlink_test`
  (mis. `docker run -d -p 55432:5432 -e POSTGRES_USER=beznlink -e POSTGRES_PASSWORD=testpass -e POSTGRES_DB=beznlink_test -e POSTGRES_INITDB_ARGS='encoding=UTF8 locale=C' postgres:17-alpine`) dan ekstensi `pdo_pgsql` di host.
- `phpunit.xml` menonaktifkan Turnstile (`TURNSTILE_ENABLED=false`) dan menetapkan
  DB ke PostgreSQL. Jangan ubah tanpa alasan.
- Tidak ada Pest (meski terdaftar di `allow-plugins`); gunakan PHPUnit style.

## Troubleshooting

| Gejala | Penyebab / Solusi |
|---|---|
| `The environment file is invalid` | Nilai `.env` mengandung spasi tak ber-tanda kutip → bungkus dengan `"…"` (mis. `ADMIN_NAME="Nafiur Rahman"`). |
| Login ditolak padahal password benar | Turnstile enabled + token gagal/absent. Cek `TURNSTILE_SECRET`, muat ulang halaman. |
| `/login` & `/register` menampilkan "Login & pendaftaran belum aktif" (503) | `ADMIN_EMAIL`/`ADMIN_PASSWORD` kosong di `.env.docker` → isi keduanya, lalu `./stop.sh && ./start.sh`. |
| Test hijau di lokal tapi submit form gagal | `TURNSTILE_ENABLED=true` & `TURNSTILE_SECRET` kosong → fail-closed. Isi secret di `.env`. |
| `Artisan serve` berjalan tapi halaman lama (cache) | `php artisan optimize:clear` (config/route/view cache). |
| Link anonim tidak terekam | TTL anonim (`SHORTLINK_ANONYMOUS_TTL`) sudah lewat; buat ulang. |
| `/admin` menolak user | Role bukan `admin`. Jalankan `php artisan tinker` untuk ubah `role`, atau jalankan AdminSeeder dengan env yang benar. |
| Backup tidak jalan | Cek service `db` berjalan (`./start.sh`) dan `.env.docker` punya `DB_PASSWORD`. |
| Postgres tidak bisa start | `DB_PASSWORD` kosong — `docker compose` menolak (interpolasi error). Buat random atau isi manual. |
| Port 9090 bentrok | Ubah `PORT` di `.env.docker` lalu `./stop.sh && ./start.sh`. |
| `https://mysrc.me` → 521 dari Cloudflare | Origin tidak terjangkau. Pastikan Docker jalan (`docker compose ps`), nginx listen 80/443 (mode A: `PORT=80 ./start.sh`; mode B: vhost panel proxy → 9090), dan firewall/security group mengizinkan port tsb. |
| Form ter-submit ke `http://…` padahal di `https://` | `X-Forwarded-Proto` hilang di chain proxy. Aktifkan *Always Use HTTPS* di Cloudflare; jangan timpa `X-Forwarded-Proto` Cloudflare di vhost. |
| Setelah pindah server semua session user ter-logout | Wajar: `APP_KEY` baru dibuat di `storage/.app_key` server baru. |
