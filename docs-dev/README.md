# BeznLink — Dokumentasi Pengembang (docs-dev)

Dokumentasi teknis untuk pengembangan & operasional BeznLink. Versi "hidup" —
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
12. [Deploy dengan start.sh](#deploy-dengan-startsh)
13. [Deploy dengan Docker](#deploy-dengan-docker)
14. [Testing](#testing)
15. [Troubleshooting](#troubleshooting)

---

## Arsitektur & Stack

- **Laravel 13** (PHP 8.4+), Breeze untuk auth.
- **Frontend**: Blade + Tailwind CSS (dark mode paksa), Alpine.js, Chart.js, SortableJS.
- **Database**: SQLite (`database/database.sqlite` lokal, `storage/database.sqlite` Docker).
- **Routing**: semua route aplikasi di `routes/web.php`, route auth Breeze di
  `routes/auth.php` (di-`require` di akhir `web.php`). Route publik resolusi
  (`/{code}`, `/@{username}`) diletakkan **paling akhir** agar tidak menimpa
  route lain, dengan constraint regex `[A-Za-z0-9_-]+`.
- **Middleware admin**: alias `admin` di `bootstrap/app.php`
  (`EnsureUserIsAdmin`), dipakai untuk seluruh `/admin/*`.

### Alur request publik (shortlink)

```
GET /{code}
  → RedirectController::resolve()
    1. Cocokkan custom domain terverifikasi dari host request, jika ada.
    2. Jatuh ke domain_id IS NULL (domain utama).
    3. Fallback pencocokan global agar link tak pernah 404.
  → catat Click (ClickTracker) → redirect 302 ke URL target.
```

## Struktur Direktori

| Path | Isi |
|---|---|
| `app/Services/` | `ShortcodeGenerator`, `ClickTracker`, `AnalyticsService`, `QRCodeGenerator`, `GeoipService`, `TurnstileService` |
| `app/Support/` | `SiteSettings` — pengaturan admin (base URL, nama app, tagline, TTL anonim), di-cache |
| `app/Http/Controllers/` | Controller web: `RedirectController`, `ShortlinkController`, `BiolinkController`, `Admin/…`, `ReportController`, dll. |
| `app/Models/` | `User`, `Shortlink`, `Biolink`, `BiolinkItem`, `Click`, `Domain`, `Report`, `Setting` |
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
touch database/database.sqlite
php artisan migrate --seed   # DatabaseSeeder (SettingSeeder/AdminSeeder dijalankan manual)
php artisan storage:link
npm run build
php artisan serve
```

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
| `SHORTLINK_BASE_URL` | — | Fallback `config('shortlink.base_url')` |
| `TURNSTILE_ENABLED` | `true` | Aktifkan Turnstile (`false` di `phpunit.xml`) |
| `TURNSTILE_SITE_KEY` | `0x4AAAA…` | Site key publik widget |
| `TURNSTILE_SECRET` | (rahasia) | Secret verifikasi; **jangan pernah di-commit** |
| `TURNSTILE_VERIFY_URL` | (default) | Endpoint siteverify (default Cloudflare canonical) |
| `ADMIN_NAME` | `Admin` | Nama akun admin awal (AdminSeeder) |
| `ADMIN_EMAIL` | `admin@…` | Email akun admin awal |
| `ADMIN_PASSWORD` | (rahasia) | Password admin awal; **kosong = seeder di-skip** |
| `MAIL_MAILER` | `log` / `smtp` | Pengiriman email; `log` untuk dev |
| `SHORTLINK_AUTO_VERIFY_DOMAINS` | `true` | Auto-verifikasi custom domain tanpa DNS TXT |
| `SHORTLINK_ANONYMOUS_TTL` | `7` | TTL (hari) tautan anonim |

> Aturan: **tidak ada secret di repo**. `.env` di-`.gitignore`; secret hanya lewat
> env. `TURNSTILE_SECRET` dan `ADMIN_PASSWORD` wajib diisi saat deploy.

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
ADMIN_EMAIL=admin@beznproject.com
ADMIN_PASSWORD="password-kuat-..."
```

- Idempotent: `updateOrCreate` berdasar email; role dipaksa `admin`, password
  di-hash ulang.
- Membuat/update biolink admin (username di-derivasi dari email).
- Bila `ADMIN_PASSWORD` kosong → seeder **di-skip** (aman untuk staging awal).
- Dipanggil otomatis oleh `start.sh` dan `docker/php/entrypoint.sh` setelah
  migrasi + SettingSeeder.

### Fallback (lupa isi ADMIN_* di env)

Bila akun admin belum dibuat (env kosong), pakai command manual tanpa env:

```bash
# Angkat user yang sudah ada menjadi admin:
php artisan beznlink:make-admin user@example.com

# Atau buat akun admin baru (password wajib, diminta interaktif bila
# tidak lewat --password):
php artisan beznlink:make-admin admin@beznproject.com --name="Admin" --password="rahasia-kuat"
```

Command ini (di `routes/console.php`) menangani dua kasus: mempromosikan user
yang ada (password lama dipertahankan bila `--password` tidak diberikan) atau
membuat akun baru lengkap dengan biolink. Semua pendaftaran publik tetap
ber-role `user`; hanya promosi oleh admin (panel `/admin`) atau command di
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

Admin mengelola domain sistem di `/admin/domains`. Custom domain untuk user
belum dirilis; `/dashboard/domains` admin-only.

## Database & Backup

SQLite dev: `database/database.sqlite`; SQLite Docker: `storage/database.sqlite`
(named volume `beznlink_storage`).

`./backup.sh`:

- Backup aman via `sqlite3 .backup` (online backup API, aman saat server hidup).
- Output: `backups/beznlink-YYYYMMDD-HHMMSS.sqlite.gz`.
- Simpan `BACKUP_KEEP` terakhir (default 14). Konfigurasi via env `BACKUP_DIR`,
  `BACKUP_KEEP`.
- Cron contoh: `0 2 * * * cd /var/www/beznlink && ./backup.sh`.
- Docker: `docker compose exec app ./backup.sh`.

Catatan: IP dianonimkan sebelum disimpan (`ClickTracker::anonymizeIp()`);
GeoIP hanya memetakan localhost/private → "ID / Localhost" (privacy-first).

## Deploy dengan start.sh

Server baru (PHP 8.4+ & Node diinstall otomatis oleh `start.sh`, sekali dengan
sudo):

```bash
git clone git@gitlab.com:bezn.project/beznlink.git
cd beznlink
cp .env.example .env
# isi APP_URL, TURNSTILE_SITE_KEY, TURNSTILE_SECRET, ADMIN_EMAIL, ADMIN_PASSWORD
./start.sh 8000 --fresh
```

`start.sh` (dengan `--fresh`): install toolchain → composer → npm → .env → key →
migrate:fresh → SettingSeeder → AdminSeeder → storage:link → build → serve
latar belakang di `0.0.0.0:<PORT>`. Tanpa `--fresh` hanya menjalankan serve.

## Deploy dengan Docker

```bash
docker compose up -d --build
# akses: http://localhost:9090 (PORT dari .env, default 9090)
```

- Service: `app` (php-fpm, jalankan migrasi + SettingSeeder + AdminSeeder hanya
  bila `RUN_SETUP=true`), `nginx` (port `9090:80`), `worker` (queue:listen),
  `scheduler` (schedule:work).
- `APP_KEY` dipertahankan di `storage/.app_key` (shared volume).
- Migrasi dilakukan hanya di container `app`; worker/scheduler skip DB setup.
- Ganti port host via `PORT` di `.env`.

## Testing

```bash
composer test          # config:clear + php artisan test
php artisan test                     # suite penuh (SQLite :memory:)
php artisan test --filter=Name       # satu class
```

- 21 test, semuanya hijau.
- `phpunit.xml` menonaktifkan Turnstile (`TURNSTILE_ENABLED=false`) dan menetapkan
  DB ke SQLite in-memory. Jangan ubah tanpa alasan.
- Tidak ada Pest (meski terdaftar di `allow-plugins`); gunakan PHPUnit style.

## Troubleshooting

| Gejala | Penyebab / Solusi |
|---|---|
| `The environment file is invalid` | Nilai `.env` mengandung spasi tak ber-tanda kutip → bungkus dengan `"…"` (mis. `ADMIN_NAME="Nafiur Rahman"`). |
| Login ditolak padahal password benar | Turnstile enabled + token gagal/absent. Cek `TURNSTILE_SECRET`, muat ulang halaman. |
| Test hijau di lokal tapi submit form gagal | `TURNSTILE_ENABLED=true` & `TURNSTILE_SECRET` kosong → fail-closed. Isi secret di `.env`. |
| `Artisan serve` berjalan tapi halaman lama (cache) | `php artisan optimize:clear` (config/route/view cache). |
| Link anonim tidak terekam | TTL anonim (`SHORTLINK_ANONYMOUS_TTL`) sudah lewat; buat ulang. |
| `/admin` menolak user | Role bukan `admin`. Jalankan `php artisan tinker` untuk ubah `role`, atau jalankan AdminSeeder dengan env yang benar. |
| Backup tidak jalan | `sqlite3` CLI tidak terpasang → fallback `cp` (kurang aman). Pasang `sqlite3`. |
| Push notification / email tidak terkirim | Fitur memang belum ada / `MAIL_MAILER=log`. |
| Port 9090 bentrok | Ubah `PORT` di `.env` lalu `docker compose up -d`. |
