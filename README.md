# BeznLink

Platform **shortlink** + **biolink** minimalis dengan analytics mendalam. Dibangun dengan Laravel 13, Blade, Tailwind CSS, Alpine.js, dan Chart.js.

## Fitur

- **Shortlink** — URL panjang → `bezn.me/xxxx`, custom code (`bezn.me/datajanuari`), cek ketersediaan realtime, QR code otomatis, redirect 301, kadaluarsa, proteksi password.
- **Buat tanpa login** — pengunjung bisa memperpendek link langsung dari beranda. Anonim hanya boleh set custom code; link otomatis kadaluarsa setelah 3 bulan. Login untuk link permanen + password + kadaluarsa manual + analytics.
- **Custom domain** — (belum dirilis; kelola domain sistem lewat `/admin/domains`, lihat catatan di bawah).
- **Dokumentasi publik** — `/docs`, bisa dibuka tanpa login.
- **Biolink** — halaman `bezn.me/@username` bergaya Linktree: multi-link, drag & drop reorder, toggle visibility, tema light/dark, style tombol, background warna/gradient.
- **Analytics** — total/harian/mingguan/bulanan, tren klik, breakdown perangkat/browser/OS/negara/referrer, distribusi per jam, grafik interaktif.
- **Auth** — register, login, logout (Laravel Breeze; *reset password dihapus* — hubungi `/contact`).
- **Tampilan** — dark mode hanya di aplikasi; halaman biolink punya tema light/dark sendiri.

## Setup

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install
cp .env.example .env   # sudah dikonfigurasi ke PostgreSQL
php artisan key:generate
php artisan migrate:fresh --seed
npm run build          # atau: npm run dev
```

> Database wajib PostgreSQL (satu-satunya DB; SQLite sudah dihapus). Untuk dev
> lokal, sediakan instance Postgres yang bisa dijangkau (lihat `phpunit.xml`
> untuk koneksi tes).

## Menjalankan (start/stop)

```bash
./start.sh          # bootstrap Docker + PostgreSQL di 0.0.0.0:9090
./start.sh 8080     # port custom
PORT=80 ./start.sh  # langsung publik (port 80, tanpa reverse proxy)
./stop.sh           # hentikan (volume database & backup tetap aman)
./backup.sh         # backup manual pg_dump → backups/
./restore.sh <file> # restore dari backup .dump.gz
```

Pindah server? Backup → `scp` dump → `./start.sh` di server baru → `./restore.sh`.
Tutorial lengkap: `docs-dev/README.md` → *Pindah Server (migrasi dengan Docker)*.

Produksi memakai **Docker + PostgreSQL 17** — lihat `AGENTS.md` (Production)
atau `docs-dev/README.md` untuk detail volume, autobackup, dan migrasi data lama.

## Production (Docker)

```bash
cp .env.docker.example .env.docker   # lalu isi ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET
./start.sh 9090                      # atau: docker compose up -d --build
PORT=80 ./start.sh                   # langsung publik di port 80 (tanpa reverse proxy)
```

- **Live: `https://bezn.me`** (Cloudflare di depan, Flexible SSL). Di server ini
  nginx aaPanel mem-proxy `bezn.me` → `127.0.0.1:9090`. Di server baru tanpa
  panel cukup `PORT=80 ./start.sh` lalu arahkan DNS `bezn.me → IP-SERVER`.
- Service: `db` (PostgreSQL 17), `app` (php-fpm + migrasi + seeder), `nginx` (port host **9090** → 80), `worker` (queue:work), `scheduler` (schedule:work), `backup` (autobackup harian).
- Data di volume: `beznlink_pgdata` (DB), `beznlink_storage` (upload/log/`APP_KEY`/aset build), `beznlink_backups` (dump). `docker compose down` aman; `./start.sh --fresh` reset total.
- Migrasi + `SettingSeeder` + `AdminSeeder` hanya dijalankan container `app` (`RUN_SETUP=true`).
- Semua konfigurasi (base domain, nama aplikasi, tagline, masa berlaku link anonim) diatur lewat **panel admin**, bukan `.env`.

### Akun

**Admin** (akses penuh panel `/admin`):
- Email: `admin@beznproject.com` · Password: `ganti-dengan-password-kuat`

**Demo (user biasa):**
- Email: `demo@bezn.me` · Password: `password`
- Biolink: `/@demo`, contoh shortlink: `/docs1`, `/datajanuari`, `/tw`

## Fitur Admin

Panel `/admin` (hanya role `admin`): ringkasan statistik, kelola pengguna (detail, ubah role, **hapus akun dengan alasan wajib** untuk pelanggaran ToS), moderasi semua shortlink, **kelola domain** (`/admin/domains` — domain sistem utama, verifikasi, custom domain pengguna), **moderasi laporan penyalahgunaan** (`/admin/reports`), dan **pengaturan aplikasi** (`/admin/settings` — nama aplikasi, tagline, base URL/domain, masa berlaku link anonim).

## Registrasi & Halaman Legal

- **Register** mengumpulkan: nama lengkap, **username** (unik, untuk biolink `/@username`), email, password, konfirmasi. User baru ber-role `user` + biolink otomatis.
- `/privacy` — Kebijakan Privasi · `/terms` — Ketentuan Layanan (memuat klausul akun bisa dihapus kapan saja bila melanggar) · `/report` — form laporkan penyalahgunaan → email ke `support@beznproject.com` (mailer `log` default; set SMTP di `.env` untuk email nyata) + tersimpan di tabel `reports`.

## Base Domain & Custom Domain

Domain dasar shortlink diatur dari **panel admin** — admin `/admin/settings` (base URL) dan
`/admin/domains` (domain sistem utama). Urutan prioritas (diputuskan saat runtime oleh
`app/Support/SiteSettings.php`):

1. Custom domain terverifikasi yang dipasang pada shortlink (`domain_id`)
2. Domain sistem utama terverifikasi (`is_primary` di `/admin/domains`)
3. Setting `base_url` di `/admin/settings`
4. `SHORTLINK_BASE_URL` → `APP_URL` (hanya fallback terakhir)

```bash
# Fallback (opsional). Produksi: https://bezn.me. Self-host: http://IP-SERVER:8000
SHORTLINK_BASE_URL=
# Link anonim (tanpa login) kadaluarsa setelah sekian hari (default 90 = 3 bulan)
SHORTLINK_ANON_TTL_DAYS=90
# Verifikasi custom domain otomatis tanpa cek DNS (untuk lokal/demo)
SHORTLINK_AUTO_VERIFY_DOMAINS=true
```

Pengguna paket **Business** dapat menambah domain sendiri di **Dashboard → Domain**:
arahkan DNS (A/CNAME) ke server, tambahkan TXT record verifikasi, klik Verifikasi,
lalu pilih domain saat membuat shortlink. Plan yang boleh custom domain diatur di
`config/shortlink.php` (`custom_domain_plans`).

> **Status (2026-08):** fitur custom domain **belum dirilis** ke pengguna —
> `/dashboard/domains` admin-only. Admin mengelola domain sistem via `/admin/domains`.

## Ganti ke MySQL

Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=beznlink
DB_USERNAME=root
DB_PASSWORD=
```
lalu `php artisan migrate:fresh --seed`.

## Struktur Utama

- `app/Services/` — `ShortcodeGenerator`, `ClickTracker` (parser UA sendiri), `AnalyticsService`, `QRCodeGenerator`, `GeoipService`.
- `app/Http/Controllers/` — Shortlink, Redirect, Biolink, BiolinkPage, Analytics (Dashboard), Settings.
- `resources/views/` — `components/layouts/dashboard`, `dashboard/*`, `public/*`.

## Catatan

- `ext-fileinfo` tidak wajib (di-ignore saat install) karena tidak dipakai fitur MVP.
- IP dianonimkan (oktet terakhir → 0) sebelum disimpan.
- Geolocation: `GeoipService` mengembalikan null secara default (privacy-first); siap dihubungkan ke MaxMind/API bila diperlukan.

---

**BeznLink** — product of **BeznProject** · [`https://beznproject.com`](https://beznproject.com) · Developer: [`nafiurohman@beznproject.com`](mailto:nafiurohman@beznproject.com)
© 2026 BeznProject. All rights reserved. See [LICENSE](LICENSE).
