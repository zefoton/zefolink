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
13. [Deploy dengan Docker (produksi)](#deploy-dengan-docker-produksi)
14. [Mode Publik: PORT=80, Cloudflare, reverse proxy](#mode-publik-port80-cloudflare-reverse-proxy)
15. [Pindah Server (migrasi dengan Docker)](#pindah-server-migrasi-dengan-docker)
16. [Testing](#testing)
17. [Troubleshooting](#troubleshooting)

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
| `ADMIN_PASSWORD` | (rahasia) | Password admin awal; **kosong = seeder di-skip + login/register 503** |
| `MAIL_MAILER` | `log` / `smtp` | Pengiriman email; `log` untuk dev |
| `SHORTLINK_AUTO_VERIFY_DOMAINS` | `true` | Auto-verifikasi custom domain tanpa DNS TXT |
| `SHORTLINK_ANONYMOUS_TTL` | `7` | TTL (hari) tautan anonim |
| `BACKUP_AT` | `02:00` | Jadwal autobackup harian (jam container) |
| `BACKUP_KEEP` | `14` | Jumlah dump terakhir yang dipertahankan |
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
ADMIN_EMAIL=nafiurohman25@gmail.com
ADMIN_PASSWORD="password-kuat-..."
```

- Idempotent: `updateOrCreate` berdasar email; role dipaksa `admin`, password
  di-hash ulang.
- Membuat/update biolink admin; **username biolink yang sudah ada
  dipertahankan** (tidak ditimpa setiap boot — hanya dibuat bila belum ada).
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
# Angkat user yang sudah ada menjadi admin:
php artisan beznlink:make-admin user@example.com

# Atau buat akun admin baru (password wajib, diminta interaktif bila
# tidak lewat --password):
php artisan beznlink:make-admin nafiurohman25@gmail.com --name="Admin" --password="rahasia-kuat"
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

Produksi: PostgreSQL 17 di Docker (volume `beznlink_pgdata`). Dev/test juga
PostgreSQL (satu-satunya DB; SQLite sudah dihapus).

`./backup.sh` (manual/on-demand):

- `pg_dump -Fc` (custom format) via container `db`, lalu gzip.
- Output: `backups/beznlink-YYYYMMDD-HHMMSS.dump.gz`.
- Simpan `BACKUP_KEEP` terakhir (default 14). Konfigurasi via env `BACKUP_DIR`,
  `BACKUP_KEEP`.

Autobackup harian (service `backup` di compose):

- Menjalankan `docker/php/backup-loop.sh` — `pg_dump -Fc` tiap `BACKUP_AT`
  (default `02:00`), gzip, simpan ke volume `beznlink_backups` + dicerminkan
  ke `./backups/` di host, pruning sesuai `BACKUP_KEEP`.
- `BACKUP_ON_START=true` untuk backup langsung saat container mulai.

Restore: `./restore.sh <file.dump.gz>` (bikin backup pengaman dulu, stop
app/worker/scheduler, `pg_restore --clean --if-exists`, lalu start lagi).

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
panel/nginx). Setelah itu tinggal arahkan DNS: `bezn.me A → IP-SERVER`.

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

**Cloudflare (Flexible SSL):** `bezn.me` di-proxy Cloudflare dengan SSL mode
**Flexible** — TLS berakhir di Cloudflare, origin cukup HTTP port 80 (mode A di
atas, atau vhost panel yang listen 80). Aktifkan **Always Use HTTPS** di
dashboard Cloudflare agar `http://bezn.me` diarahkan ke `https://bezn.me`.
Status origin bisa dicek via `https://bezn.me/up`.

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

6. **DNS/Cloudflare:** pindahkan record `bezn.me A` ke IP server baru
   (atau ubah origin di Cloudflare). Setelah TTL lewat, verifikasi:

   ```bash
   curl -sI https://bezn.me/up          # → 200
   curl -sI https://bezn.me/login       # → 200
   ```

Catatan migrasi:

- `APP_KEY` dibuat otomatis di `storage/.app_key` pada boot pertama server baru
  (tidak perlu disalin; session yang lama akan invalid — hal yang wajar).
- `base_url`, nama app, tagline, TTL anonim ikut terbawa karena tersimpan di
  tabel `settings` (bukan `.env`).
- `DB_PASSWORD` baru di `.env.docker` server baru tidak masalah — datanya
  direstore dari dump, bukan dari env.
- Kredensial Turnstile/Admin tidak ikut terbawa git; isi ulang di `.env.docker`
  server baru.

## Testing

```bash
composer test                        # config:clear + php artisan test
php artisan test                     # suite penuh (PostgreSQL) — 51 test hijau
php artisan test --filter=Name       # satu class
```

- 51 test, semuanya hijau di PostgreSQL (`phpunit.xml`) — SQLite sudah dihapus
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
| `https://bezn.me` → 521 dari Cloudflare | Origin tidak terjangkau. Pastikan Docker jalan (`docker compose ps`), nginx listen 80/443 (mode A: `PORT=80 ./start.sh`; mode B: vhost panel proxy → 9090), dan firewall/security group mengizinkan port tsb. |
| Form ter-submit ke `http://…` padahal di `https://` | `X-Forwarded-Proto` hilang di chain proxy. Aktifkan *Always Use HTTPS* di Cloudflare; jangan timpa `X-Forwarded-Proto` Cloudflare di vhost. |
| Setelah pindah server semua session user ter-logout | Wajar: `APP_KEY` baru dibuat di `storage/.app_key` server baru. |
