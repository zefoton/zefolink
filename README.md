# mysrc - Zefolink

Platform **shortlink & biolink open-source** oleh **Zefoton Technologies**, dibangun dengan **Zefoton Design System (`zefoton-web`)**, Laravel 13, Blade, Tailwind CSS, Alpine.js, Lenis, GSAP, Motion, Chart.js, dan PostgreSQL 17.

## Fitur Utama

- **Shortlink** - URL panjang menjadi slug ringkas atau kustom, cek ketersediaan realtime, QR code otomatis, redirect 301, tanggal kadaluarsa, dan proteksi password.
- **Buat Tanpa Login** - Pengunjung dapat memperpendek link langsung dari beranda (aktif otomatis selama 3 bulan). Daftar akun gratis untuk link permanen, password, kadaluarsa manual, dan analitik.
- **Biolink** - Halaman `/@username` bergaya Linktree dengan multi-link, drag & drop reorder, toggle visibility, tema light/dark, style tombol, dan analitik klik.
- **Open-Source & GitHub Link** - Ditampilkan sebagai tautan GitHub di navbar dan landing page; URL repository dapat diubah langsung dari `/admin/settings`.
- **Cloudflare Turnstile Opsional** - Default **nonaktif (`false`)** agar mudah di-self-host. Dapat diaktifkan/nonaktifkan kapan saja dari `/admin/settings` lengkap dengan Site Key dan Secret Key.
- **Analytics Privasi-First** - Total/harian/mingguan/bulanan, tren klik, perangkat, browser, OS, negara, referrer, distribusi per jam, dan export CSV/PDF. Alamat IP dianonimkan sebelum disimpan.
- **Zefoton Design System (`zefoton-web`)** - Kanvas obsidian gelap (`#101113`), aksen `#3B5BFF`, tipografi lokal via `@fontsource` (Plus Jakarta Sans, Inter, JetBrains Mono - tanpa CDN eksternal), neon bento cards, glassmorphism, dan dukungan penuh `prefers-reduced-motion`.
- **Dokumentasi Publik** - Tersedia di `/docs` tanpa perlu login.

## Setup Lokal / Development

```bash
composer install --ignore-platform-req=ext-fileinfo
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build
```

> Database wajib menggunakan **PostgreSQL**.

## Menjalankan dengan Docker

```bash
cp .env.docker.example .env.docker   # isi DB_PASSWORD, ADMIN_EMAIL, ADMIN_PASSWORD
./start.sh 9090                      # jalankan di http://0.0.0.0:9090
./stop.sh                            # hentikan container (volume data tetap aman)
./backup.sh                          # backup manual pg_dump -> backups/
./restore.sh <file>                  # restore dari backup .dump.gz
```

Service yang berjalan:
- `db` - PostgreSQL 17
- `app` - PHP-FPM + migrasi + seeder
- `nginx` - Reverse proxy (port host default `9090` -> `80`)
- `worker` - Laravel Queue Worker (`queue:work`)
- `scheduler` - Laravel Scheduler (`schedule:work`)
- `backup` - Autobackup harian ke `./backups/`

## Akun Admin Awal (Default)

Pada instalasi baru (*fresh install*), akun admin dibuat otomatis oleh `AdminSeeder` dari variabel `.env` / `.env.docker`:

- **Email (`ADMIN_EMAIL`):** `admin@mysrc.me`
- **Password (`ADMIN_PASSWORD`):** `admin123`
- **Username (`ADMIN_USERNAME`):** `admin`
- **Nama (`ADMIN_NAME`):** `Admin`
- **Panel Admin:** `/admin`

> Wajib segera ganti `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env.docker` sebelum deploy ke server publik.

## Konfigurasi Panel Admin (`/admin/settings`)

Seluruh pengaturan utama dapat diubah langsung dari dashboard admin tanpa mengedit `.env`:

1. **Pengaturan Aplikasi**: Nama aplikasi (`mysrc - Zefolink`), tagline, Base URL, dan **URL Repository GitHub** (tampil di navbar).
2. **Cloudflare Turnstile**: Toggle **Aktif / Nonaktif** (default nonaktif), **Site Key**, dan **Secret Key**.
3. **Mail Server (SMTP)**: Preset Brevo, Mailgun, Custom SMTP, atau Log lokal + fitur uji kirim email.

## Halaman Legal & Publik

- `/` - Beranda & pemendek link instan
- `/bio` - Penjelasan fitur Biolink
- `/pricing` - Informasi fitur & paket gratis
- `/docs` - Dokumentasi publik
- `/changelog` - Catatan rilis
- `/contact` - Kontak
- `/report` - Laporkan penyalahgunaan link
- `/report/bug` - Laporkan bug/error
- `/privacy` - Kebijakan Privasi
- `/terms` - Ketentuan Layanan

## Backup & Restore Database

```bash
# Buat backup manual
./backup.sh

# Restore backup
./restore.sh backups/<nama-file>.dump.gz
```

---

**mysrc - Zefolink** - Open-Source product of **Zefoton Technologies** (`https://zefoton.com`)
Support: `support@zefoton.com`
© 2026 Zefoton Technologies. All rights reserved. See [LICENSE](LICENSE).
