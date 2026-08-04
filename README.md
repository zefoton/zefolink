# BeznLink

Platform **shortlink** + **biolink** minimalis dengan analytics mendalam. Dibangun dengan Laravel 13, Blade, Tailwind CSS, Alpine.js, dan Chart.js.

## Fitur

- **Shortlink** — URL panjang → `bezn.me/xxxx`, custom code (`bezn.me/datajanuari`), cek ketersediaan realtime, QR code otomatis, redirect 301, kadaluarsa, proteksi password.
- **Buat tanpa login** — pengunjung bisa memperpendek link langsung dari beranda. Anonim hanya boleh set custom code; link otomatis kadaluarsa setelah 3 bulan. Login untuk link permanen + password + kadaluarsa manual + analytics.
- **Custom domain** — pengguna berbayar (paket Business) menambah domain sendiri di dashboard (verifikasi via DNS TXT), lalu memilihnya per-shortlink.
- **Dokumentasi publik** — `/docs`, bisa dibuka tanpa login.
- **Biolink** — halaman `bezn.me/@username` bergaya Linktree: multi-link, drag & drop reorder, toggle visibility, tema light/dark, style tombol, background warna/gradient.
- **Analytics** — total/harian/mingguan/bulanan, tren klik, breakdown perangkat/browser/OS/negara/referrer, distribusi per jam, grafik interaktif.
- **Auth** — register, login, logout, reset password (Laravel Breeze).
- **Dark/Light mode** — toggle di navbar, mengikuti preferensi sistem.

## Setup

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install
cp .env.example .env   # sudah dikonfigurasi ke SQLite
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm run build          # atau: npm run dev
```

## Menjalankan (start/stop)

```bash
./start.sh          # jalankan di 0.0.0.0:8000 (background)
./start.sh 9000     # port custom
./stop.sh           # hentikan
```

Server mengikat ke `0.0.0.0` sehingga bisa diakses dari jaringan (`http://IP-SERVER:8000`). PID di `storage/beznlink.pid`, log di `storage/logs/serve.log`.

## Production (Docker)

```bash
docker compose up -d --build     # → http://localhost:9090
# PORT=8080 docker compose up -d --build   # ganti port host
docker compose down              # hentikan (data tetap tersimpan di volume)
```

- Service: `app` (php-fpm + migrasi + seeder), `nginx` (port host **9090** → 80), `worker` (queue:listen), `scheduler` (schedule:work).
- SQLite tersimpan di volume `beznlink_storage` (`storage/database.sqlite`); `APP_KEY` otomatis dibuat saat pertama boot dan dipertahankan di `storage/.app_key`.
- Migrasi + `SettingSeeder` hanya dijalankan container `app` (`RUN_SETUP=true`).
- Semua konfigurasi (base domain, nama aplikasi, tagline, masa berlaku link anonim) diatur lewat **panel admin**, bukan `.env`.

### Akun

**Admin** (akses penuh panel `/admin`):
- Email: `nafiurohman@beznproject.com` · Password: `Napik.565`

**Demo (user biasa):**
- Email: `demo@bezn.me` · Password: `password`
- Biolink: `/@demo`, contoh shortlink: `/docs`, `/datajanuari`, `/tw`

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
