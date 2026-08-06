# Dokumentasi BeznLink

Selamat datang di dokumentasi **BeznLink** — platform URL shortener + biolink dengan analytics mendalam.

Dokumentasi ini ditulis untuk developer, admin, dan operator yang akan menjalankan, mengelola, dan mengembangkan sistem ini.

---

## Daftar Isi

1. [Gambaran Umum](#gambaran-umum)
2. [Struktur Folder](#struktur-folder)
3. [Arsitektur & Logika](#arsitektur--logika)
4. [Installasi & Setup](#installasi--setup)
5. [Menjalankan Aplikasi](#menjalankan-aplikasi)
6. [Konfigurasi Base Domain](#konfigurasi-base-domain)
7. [Menambahkan Custom Domain](#menambahkan-custom-domain)
8. [Admin Panel](#admin-panel)
9. [Upload Foto Profil Biolink](#upload-foto-profil-biolink)
10. [Keamanan](#keamanan)
11. [Testing](#testing)
12. [Deploy ke Produksi](#deploy-ke-produksi)

---

## Gambaran Umum

BeznLink adalah sistem URL shortener dan biolink profile yang dibangun dengan:

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: Blade + Tailwind CSS + Alpine.js + Chart.js + SortableJS
- **Database**: SQLite (default) / MySQL / PostgreSQL
- **Auth**: Laravel Breeze
- **Storage**: Local filesystem (public disk)

### Fitur Utama

- Shortlink dengan custom code, password protection, expiration
- Analytics: klik real-time, perangkat, browser, OS, negara, referrer
- Biolink profile: halaman `bezn.me/@username` dengan drag & drop
- Admin panel: kelola pengguna, shortlink, dan pengaturan base domain
- QR code otomatis untuk setiap shortlink
- Dark mode only dengan palet warna biophilic

---

## Struktur Folder

```
beznlink/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php          # Panel admin (users, shortlinks, settings)
│   │   ├── BiolinkController.php        # Kelola biolink + link items
│   │   ├── BiolinkPageController.php    # Public biolink page + tracking
│   │   ├── DashboardController.php      # Dashboard utama
│   │   ├── DomainController.php         # Custom domain management
│   │   ├── ProfileController.php        # Breeze profile (akun)
│   │   ├── PublicShortlinkController.php # Shortener publik (tanpa login)
│   │   ├── RedirectController.php       # Resolve shortlink -> redirect
│   │   ├── ReportController.php         #举报 link melanggar
│   │   ├── SettingsController.php       # User settings (profile, password, preferences)
│   │   └── ShortlinkController.php      # CRUD shortlink user
│   ├── Models/
│   │   ├── User.php                     # Model pengguna + helper (isAdmin, canUseCustomDomains, isPaid)
│   │   ├── Shortlink.php                # Model shortlink + shortUrl(), baseUrl()
│   │   ├── Biolink.php                  # Model biolink + publicUrl()
│   │   ├── BiolinkItem.php              # Link item di dalam biolink
│   │   ├── Click.php                    # Record klik (anonymized IP, device, geo)
│   │   ├── Domain.php                   # Custom domain user
│   │   ├── Report.php                   # Laporan link melanggar
│   │   └── Setting.php                  # Key-value setting (base_url, dst)
│   ├── Services/
│   │   ├── ShortcodeGenerator.php       # Generate kode unik + saran
│   │   ├── ClickTracker.php             # Record klik + anonymize IP + parse UA
│   │   ├── AnalyticsService.php         # Agregasi analytics (trend, devices, geo)
│   │   ├── QRCodeGenerator.php          # Generate QR SVG
│   │   └── GeoipService.php             # GeoIP lookup (privacy-first, default null)
│   └── ...
├── bootstrap/
│   └── app.php                          # Laravel 13 bootstrap (middleware, routes)
├── config/
│   ├── shortlink.php                    # Config base_url, anon TTL, custom domain plans
│   └── filesystems.php                  # Disk config (public, private, s3)
├── database/
│   ├── migrations/
│   │   ├── 000001_create_users_table.php
│   │   ├── 000002_create_biolinks_table.php
│   │   ├── 000003_create_settings_table.php   # Tabel settings (base_url, dst)
│   │   └── ...
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── SettingSeeder.php             # Seed base_url dari .env
│   └── database.sqlite                   # SQLite dev database
├── docs/                                 # 📁 DOKUMENTASI INI
│   └── README.md
├── public/
│   ├── build/                            # Vite compiled assets
│   ├── storage -> storage/app/public     # Symlink public storage
│   └── index.php
├── resources/
│   ├── css/app.css                       # Tailwind + custom components + animations
│   ├── js/app.js                         # Alpine + Chart.js + SortableJS
│   ├── views/
│   │   ├── components/
│   │   │   ├── layouts/
│   │   │   │   ├── admin.blade.php       # Layout admin panel
│   │   │   │   ├── dashboard.blade.php   # Layout user dashboard
│   │   │   │   ├── app.blade.php         # Layout authenticated app
│   │   │   │   ├── guest.blade.php       # Layout public (auth pages)
│   │   │   │   └── _layout.blade.php     # Layout publik (splash/home/pricing)
│   │   │   └── icon.blade.php            # Lucide icon component
│   │   ├── admin/
│   │   │   ├── index.blade.php           # Dashboard admin (stats, recent users, top links)
│   │   │   ├── users.blade.php           # Daftar pengguna + search
│   │   │   ├── users-form.blade.php      # Form tambah/edit pengguna
│   │   │   ├── user-show.blade.php       # Detail pengguna + shortlinks + danger zone
│   │   │   ├── shortlinks.blade.php      # Semua shortlink (admin)
│   │   │   └── settings.blade.php        # Pengaturan base domain (admin)
│   │   ├── dashboard/
│   │   │   ├── _charts.blade.php         # Shared charts (trend, devices, countries)
│   │   │   ├── analytics.blade.php       # Analytics semua shortlink
│   │   │   ├── shortlinks/
│   │   │   │   ├── index.blade.php       # Daftar shortlink user
│   │   │   │   ├── create.blade.php      # Buat shortlink (custom code + check)
│   │   │   │   ├── edit.blade.php        # Edit shortlink + QR
│   │   │   │   ├── _table.blade.php      # Reusable table (index + dashboard)
│   │   │   │   └── analytics.blade.php   # Analytics per shortlink
│   │   │   ├── biolink/
│   │   │   │   ├── settings.blade.php    # Edit profil biolink + upload foto
│   │   │   │   ├── links.blade.php       # Kelola link biolink (drag & drop)
│   │   │   │   ├── preview.blade.php     # Preview biolink (seperti publik)
│   │   │   │   └── analytics.blade.php   # Analytics biolink
│   │   │   └── settings/
│   │   │       ├── profile.blade.php     # Edit profil user (nama, email, timezone)
│   │   │       ├── preferences.blade.php # Preferensi (dark mode only)
│   │   │       └── password.blade.php    # Ganti password
│   │   └── public/
│   │       ├── _layout.blade.php         # Layout publik (navbar + footer)
│   │       ├── home.blade.php            # Halaman utama (inline shortener + features)
│   │       ├── splash.blade.php          # Splash screen dengan countdown
│   │       ├── pricing.blade.php         # Halaman harga
│   │       ├── _biolink_render.blade.php # Render biolink (reusable: dashboard + public)
│   │       ├── password.blade.php        # Shortlink dengan password
│   │       ├── inactive.blade.php        # Shortlink nonaktif/kadaluarsa
│   │       ├── report.blade.php          # Form report link melanggar
│   │       └── ...
├── routes/
│   ├── web.php                           # Semua routes (public, dashboard, admin)
│   ├── auth.php                          # Breeze auth routes
│   └── console.php                       # Artisan commands
├── storage/
│   ├── app/
│   │   ├── private/                      # Private files (not public)
│   │   └── public/
│   │       └── biolink/avatars/           # Foto profil biolink (PNG only, random name)
│   └── framework/                        # Cache, sessions, views
├── tests/
│   ├── Feature/
│   │   ├── Auth/RegistrationTest.php     # Pre-existing failure (do not touch)
│   │   ├── ShortlinkTest.php
│   │   └── ...
│   └── Unit/
├── start.sh                               # Start dev server (background)
├── stop.sh                                # Stop dev server
├── composer.json
├── vite.config.js
├── tailwind.config.js
└── AGENTS.md                              # Kilo agent instructions
```

---

## Arsitektur & Logika

### Flow Singkat

1. **Shortlink Resolution** (`/{code}`)
   - User mengakses `bezn.me/abc123`
   - `RedirectController::show()` mencari shortlink dengan code `abc123`
   - Jika ada custom domain terverifikasi untuk user, gunakan itu
   - Jika ada password, tampilkan form password
   - Jika kadaluarsa/nonaktif, tampilkan halaman khusus
   - Record klik via `ClickTracker` (IP anonymized, UA parsed, geo lookup)
   - Redirect 301/302 ke `original_url`

2. **Biolink Page** (`/@{username}`)
   - User mengakses `bezn.me/@johndoe`
   - `BiolinkPageController::show()` load biolink + visible items
   - Render via `public._biolink_render` dengan tema user (light/dark)
   - Setiap klik link item di-track via `/biolink/item/{item}`

3. **Admin Panel** (`/admin/*`)
   - Gate: `auth` + `admin` middleware
   - CRUD users (create, edit, delete, toggle role)
   - Kelola semua shortlink + delete
   - Setting base domain (disimpan di tabel `settings`, override `.env`)

4. **Base Domain Resolution**
   - `Shortlink::baseUrl()` prioritas:
     1. Custom domain terverifikasi (jika `domain_id` terisi & verified)
     2. Setting `base_url` di tabel `settings` (admin panel)
     3. Fallback ke `config('shortlink.base_url')` (`.env`)
   - Ini memastikan admin bisa ganti domain utama tanpa edit `.env` atau redeploy

### Database Schema

- **users**: akun pengguna (role: user/admin, plan: free/pro/business)
- **shortlinks**: data shortlink (user_id, short_code, original_url, domain_id, password, expires_at, click_count)
- **biolinks**: profil biolink (username, display_name, bio, profile_image, theme, button_style)
- **biolink_items**: link dalam biolink (title, url, icon, icon_color, order, is_visible)
- **clicks**: log klik (link_id, link_type, ip_address, user_agent, country, device_type, clicked_at)
- **domains**: custom domain user (user_id, host, scheme, is_verified, verification_token)
- **reports**: laporan link melanggar
- **settings**: key-value store (base_url, dst)

### Storage

- **Public disk** (`storage/app/public`): Foto profil biolink, QR code
  - Diakses via symlink `public/storage` -> `storage/app/public`
- **Private disk** (`storage/app/private`): File privat (jika dibutuhkan)

### Keamanan (Ringkasan)

- **Auth**: Semua route dashboard/admin dilindungi `auth` middleware
- **Authorization**: Admin-only routes pakai `admin` middleware
- **CSRF**: Semua form POST/PUT/DELETE pakai `@csrf`
- **XSS**: Semua output di-escape kecuali icon component yang aman (hardcoded paths)
- **SQL Injection**: 100% menggunakan Eloquent ORM / parameter binding
- **File Upload**: Foto profil biolink:
  - Hanya PNG (cek magic bytes `\x89PNG\r\n\x1a\n`)
  - Max 1MB
  - Nama file random 40 char (tidak ada user input di filename)
  - Disimpan di luar public root, served via symlink
  - Auto-delete foto lama saat upload baru
- **IP Anonymization**: Last octet IPv4 / segment IPv6 di-nol-kan sebelum simpan di DB
- **Password**: Hash via Bcrypt (BCRYPT_ROUNDS=12)

---

## Installasi & Setup

### Prerequisites

- PHP 8.3+ dengan ekstensi:
  - `pdo`, `pdo_sqlite` (atau mysql/pgsql)
  - `mbstring`
  - `openssl`
  - `tokenizer`
  - `xml`
  - `ctype`
  - `json`
  - `bcmath`
  - `fileinfo` (untuk某些 fitur, tapi sistem ini sudah di-desain tanpa dependency ini untuk upload)
- Composer
- Node.js + npm
- Git

### Langkah-langkah

```bash
# 1. Clone repository
git clone git@gitlab.com:bezn.project/beznlink.git
cd beznlink

# 2. Install dependencies
composer install --ignore-platform-req=ext-fileinfo
npm install

# 3. Copy environment file
cp .env.example .env

# 4. Generate app key
php artisan key:generate

# 5. Setup database (SQLite default)
touch database/database.sqlite

# 6. Run migrations + seeders
php artisan migrate:fresh --seed

# 7. Create storage symlink
php artisan storage:link

# 8. Build frontend assets
npm run build
```

### Environment Variables Penting

Lihat file `.env` untuk konfigurasi lengkap. Berikut yang paling penting:

```env
# Aplikasi
APP_NAME="BeznLink"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=https://dev.bezn.me

# Base Domain (DEFAULT DOMAIN YANG TIDAK BISA DIUBAH DI PANEL ADMIN)
# Jika ada setting di tabel `settings` (key: base_url), itu yang akan dipakai.
SHORTLINK_BASE_URL=https://dev.bezn.me

# Anonymous link TTL (hari)
SHORTLINK_ANON_TTL_DAYS=90

# Auto-verify custom domain (untuk demo/local)
SHORTLINK_AUTO_VERIFY_DOMAINS=true

# Database
DB_CONNECTION=sqlite
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=beznlink
# DB_USERNAME=root
# DB_PASSWORD=

# Mail
MAIL_MAILER=log
# MAIL_MAILER=smtp
# MAIL_HOST=smtp.mailtrap.io
# MAIL_PORT=2525
# MAIL_USERNAME=...
# MAIL_PASSWORD=...

# Cache/Session
CACHE_STORE=database
SESSION_DRIVER=database
QUEUE_CONNECTION=database
```

---

## Menjalankan Aplikasi

### Development (Recommended)

```bash
# Terminal 1: Start Laravel server
php artisan serve --port=8000

# Terminal 2: Build + watch assets
npm run dev

# Alternative: Full dev stack (server + queue + pail + npm)
composer dev
```

### Using start.sh / stop.sh

```bash
# Start (background, PID disimpan di storage/beznlink.pid)
./start.sh [PORT]    # default 8000

# Stop
./stop.sh
```

### Menguji

```bash
# Full test suite (SQLite :memory:)
php artisan test

# Single test class
php artisan test --filter=ShortlinkTest

# Single file
php artisan test tests/Feature/ShortlinkTest.php
```

---

## Konfigurasi Base Domain

### Konsep

**Base domain** adalah domain utama yang digunakan untuk membuat shortlink. Sistem ini menggunakan prioritas:

1. **Custom domain terverifikasi** (jika user punya custom domain yang sudah diverifikasi)
2. **Admin setting** (di tabel `settings` key `base_url`) — **INILAH YANG BISA DIUBAH VIA ADMIN PANEL**
3. **Fallback ke `.env`** (`SHORTLINK_BASE_URL`) — **DEFAULT YANG TIDAK BOLEH DIUBAH**

### Mengganti Base Domain via Admin Panel (CARA YANG BENAR)

1. Login sebagai admin
2. Buka `/admin/settings`
3. Masukkan base URL baru (misal: `https://dev.bezn.me`)
4. Klik **Simpan Pengaturan**

Setting ini disimpan di database dan berlaku **segera** tanpa perlu restart server.

### Mengganti Base Domain via .env (HANYA UNTUK DEFAULT AWAL)

Edit file `.env`:

```env
SHORTLINK_BASE_URL=https://dev.bezn.me
```

**Catatan**: Setting di database (`/admin/settings`) akan **meng-override** nilai `.env`. Jadi jika kamu sudah mengubah via admin panel, mengubah `.env` tidak akan berpengaruh sampai kamu menghapus record di tabel `settings`.

### Seed Base Domain ke Database

```bash
php artisan db:seed --class=SettingSeeder
```

Ini akan menyimpan `SHORTLINK_BASE_URL` dari `.env` ke tabel `settings` (jika belum ada).

### Verifikasi

```bash
# Cek via Tinker
php artisan tinker
>>> \App\Models\Setting::where('key', 'base_url')->value('value')
=> "https://dev.bezn.me"

# Cek short URL dari model
>>> \App\Models\Shortlink::first()->shortUrl()
=> "https://dev.bezn.me/abc123"
```

---

## Menambahkan Custom Domain

Custom domain memungkinkan user menggunakan domain mereka sendiri (misal: `links.brand.com`) sebagai base untuk shortlink mereka.

### Prasyarat

- User harus memiliki plan **Business** (lihat `config/shortlink.php` `custom_domain_plans`)
- Domain harus ditambahkan oleh **admin** (melalui panel admin `/admin/domains`)
- Domain harus **terverifikasi** via DNS TXT record

### Langkah-langkah (Admin)

1. Login sebagai admin
2. Buka `/admin/domains`
3. Klik **Tambah domain**
4. Isi:
   - **Pemilik**: Pilih user yang akan menggunakan domain ini
   - **Scheme**: `https` atau `http`
   - **Host**: Domain yang akan ditambahkan (misal: `links.brand.com`)
5. Klik **Tambah**

### Verifikasi Domain

Setelah ditambahkan, user/ admin perlu：

1. Buat DNS record di provider domain:
   - **A record**: `links.brand.com` -> IP server
   - **A/TXT record**: Tambahkan TXT record dengan nilai yang ditampilkan di panel admin
2. Klik **Verifikasi** di panel admin
3. Sistem akan cek TXT record dan verifikasi domain

Setelah terverifikasi, semua shortlink dari user tersebut akan menggunakan domain custom ini sebagai base URL.

### Auto-Verify (Local/Demo)

Untuk environment development/demo, kamu bisa otomatis verifikasi domain tanpa DNS check:

```env
SHORTLINK_AUTO_VERIFY_DOMAINS=true
```

---

## Admin Panel

### Fitur Admin

1. **Ringkasan** (`/admin`)
   - Total users, admins, shortlinks, biolinks, clicks
   - 10 pengguna terbaru
   - 10 shortlink terpopuler

2. **Pengguna** (`/admin/users`)
   - Lihat daftar semua pengguna
   - Search by nama, email, username
   - **Tambah Pengguna**: klik tombol `+ Tambah Pengguna`
   - **Edit Pengguna**: klik tombol `Edit` di tabel
   - **Hapus Pengguna**: klik icon trash (dengan konfirmasi)
   - **Toggle Role**: ubah antara `user` dan `admin`

3. **Semua Shortlink** (`/admin/shortlinks`)
   - Lihat semua shortlink di sistem
   - Search by kode atau URL tujuan
   - Hapus shortlink

4. **Pengaturan** (`/admin/settings`)
   - Ubah base domain utama
   - Setting disimpan di database, override `.env`

### Role & Permission

- **Admin**: Full access ke semua fitur admin
- **User**: Hanya bisa mengelola data milik sendiri

Untuk menjadikan user sebagai admin:
- Via admin panel: buka detail user -> klik "Jadikan Admin"
- Via database/artisan: ubah kolom `role` menjadi `admin`

---

## Upload Foto Profil Biolink

Sistem ini mendukung upload foto profil untuk halaman biolink dengan keamanan tinggi:

### Spesifikasi

- **Format**: PNG only
- **Ukuran**: Maksimal 1MB
- **Penyimpanan**: `storage/app/public/biolink/avatars/` (diluar public root)
- **Akses**: Via symlink `public/storage/biolink/avatars/`

### Proses Upload

1. User buka dashboard -> **Biolink** -> **Profil Biolink**
2. Pilih file PNG (max 1MB)
3. Klik **Simpan**
4. Sistem:
   - Validasi ekstensi file = `png`
   - Validasi magic bytes PNG (`\x89PNG\r\n\x1a\n`)
   - Validasi ukuran <= 1MB
   - Generate nama file random 40 karakter (mencegah path traversal & overwrite)
   - Simpan ke `storage/app/public/biolink/avatars/{random}.png`
   - Hapus foto lama jika ada

### Keamanan

- Tidak ada dependency `fileinfo` extension
- Magic bytes check mencegah file berbahaya yang di-rename
- Random filename mencegah guessing dan overwrite
- File disimpan di luar direktori executable
- Auto-delete foto lama (tidak ada file sampah menumpuk)

---

## Keamanan

### OWASP Top 10 Coverage

| No | Vulnerability | Status | Implementation |
|----|---------------|--------|----------------|
| 1 | **Broken Access Control** | ✅ | Admin middleware, auth checks, abort_if() |
| 2 | **Cryptographic Failures** | ✅ | Bcrypt password, CSRF tokens, encrypted cookies |
| 3 | **Injection** | ✅ | Eloquent ORM + parameter binding (no raw queries) |
| 4 | **Insecure Design** | ✅ | File upload validation, magic bytes, random filenames |
| 5 | **Security Misconfiguration** | ✅ | Debug mode off in production, secure headers |
| 6 | **Vulnerable Components** | ✅ | Composer/NPM audit, Laravel 13 latest |
| 7 | **Auth & Session Management** | ✅ | Breeze auth, session regeneration, password hashing |
| 8 | **Software & Data Integrity** | ✅ | CSRF on all forms, integrity checks |
| 9 | **Logging & Monitoring** | ✅ | Laravel logs, click tracking |
| 10 | **SSRF** | ✅ | No user-controlled URLs in server-side requests |

### File Upload Security

```php
// Validasi bertingkat untuk foto profil biolink:

// 1. Extension check
$extension = strtolower($file->getClientOriginalExtension());
if ($extension !== 'png') { abort(422); }

// 2. Magic bytes check (file signature)
$bytes = fread(fopen($file->getRealPath(), 'rb'), 8);
if ($bytes !== "\x89PNG\r\n\x1a\n") { abort(422); }

// 3. Size check
if ($file->getSize() > 1024 * 1024) { abort(422); }

// 4. Random filename
$filename = Str::random(40) . '.png';

// 5. Manual move (tanpa Flysystem/MIME detection)
move_uploaded_file($file->getRealPath(), $absolutePath);
```

---

## Testing

```bash
# Full suite
php artisan test

# Dengan coverage
php artisan test --coverage

# Filter specific test
php artisan test --filter=ShortlinkTest

# Parallel (jika menggunakan Pest)
php artisan test --parallel
```

### Test Coverage

- 39 tests total, all passing (SQLite via `phpunit.xml`, PostgreSQL via `phpunit-pgsql.xml`)
- `AnalyticsService` punya SQL spesifik driver — jalankan `php artisan test -c phpunit-pgsql.xml`
  untuk verifikasi terhadap PostgreSQL sungguhan

---

## Deploy ke Produksi

### Checklist

- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_URL=https://yourdomain.com`
- [ ] Set `SHORTLINK_BASE_URL=https://yourdomain.com`
- [ ] Jalankan `php artisan migrate:fresh --seed`
- [ ] Jalankan `php artisan storage:link`
- [ ] Set permissions: `storage/` dan `bootstrap/cache/` writable
- [ ] Build assets: `npm run build`
- [ ] Setup queue worker: `php artisan queue:work --daemon`
- [ ] Setup cron untuk queue/jobs (jika perlu)
- [ ] Setup backup database
- [ ] Configure SMTP untuk email (optional)

### Server Requirements (Production)

- PHP 8.3+
- Nginx/Apache
- SSL Certificate (HTTPS)
- Database (SQLite/MySQL/PostgreSQL)
- Supervisor (untuk queue worker)

### Example Nginx Config

```nginx
server {
    listen 80;
    server_name dev.bezn.me;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl;
    server_name dev.bezn.me;

    root /path/to/beznlink/public;
    index index.php;

    ssl_certificate /etc/letsencrypt/live/dev.bezn.me/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/dev.bezn.me/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";
    add_header X-XSS-Protection "1; mode=block";

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### Deploy dengan aaPanel Reverse Proxy

Jika kamu menggunakan aaPanel sebagai reverse proxy, pastikan konfigurasi berikut:

#### 1. Build Assets untuk Produksi

```bash
cd /path/to/beznlink
npm run build
```

Ini akan mengompilasi semua asset ke `public/build/`. **Jangan gunakan `npm run dev` di production** karena itu menjalankan Vite dev server yang berbeda.

#### 2. Konfigurasi aaPanel

Di aaPanel:

1. **Buat Website Baru**:
   - Domain: `dev.bezn.me`
   - Root directory: `/path/to/beznlink/public`
   - PHP version: 8.3+
   - Pastikan document root mengarah ke folder `public/` Laravel, BUKAN root repository

2. **Konfigurasi Reverse Proxy** (jika ada Nginx tambahan):
   ```nginx
   location / {
       try_files $uri $uri/ /index.php?$query_string;
   }
   ```

3. **SSL Certificate**:
   - Install SSL via aaPanel untuk domain `dev.bezn.me`
   - Atau gunakan Let's Encrypt

4. **Set Permissions**:
   ```bash
   chown -R www-data:www-data /path/to/beznlink/storage
   chown -R www-data:www-data /path/to/beznlink/bootstrap/cache
   ```

#### 3. Laravel Configuration

Pastikan `.env` di production:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://dev.bezn.me
SHORTLINK_BASE_URL=https://dev.bezn.me
```

#### 4. Important: Vite Config

`vite.config.js` **TIDAK PERLU** diubah untuk production. Konfigurasi `server.allowedHosts` hanya berfungsi untuk `npm run dev` (development). Di production, kamu hanya perlu `npm run build` dan serve static files.

Jika kamu mendapatkan error "Blocked request. This host is not allowed" di production, itu berarti kamu masih menjalankan `npm run dev` (Vite dev server) di server. **Solusinya:**

```bash
# Jangan jalankan npm run dev di production
# Build assets sekali saja:
npm run build

# Kemudian restart PHP-FPM / Nginx
```

#### 5. Verify Deployment

```bash
# Cek file build exists
ls -la public/build/

# Cek storage link
ls -la public/storage

# Test Laravel
php artisan route:list --path=admin
```

---

---

## Troubleshooting

### Error: `Class "finfo" not found`

Sistem ini tidak membutuhkan ekstensi `fileinfo` untuk fitur upload foto profil. Jika kamu mendapatkan error ini:

1. Pastikan kamu menggunakan versi kode terbaru
2. Cek controller `BiolinkController::storeProfileImage()` — tidak ada dependency `fileinfo`
3. Jika error datang dari tempat lain (misal: Excel export), install: `sudo apt install php-fileinfo`

### Error: `Symfony\Component\Mime\Exception\LogicException`

Error ini terjadi jika aturan validasi `mimes:` atau `image` digunakan. Sistem ini sudah menghapus aturan tersebut dan menggunakan validasi manual (magic bytes + extension check).

### Logo/Ikon tidak muncul

Pastikan symlink storage aktif:
```bash
php artisan storage:link
```

### Database lock (SQLite)

Jika get `database is locked`:
```bash
# Pastikan tidak ada proses lain yang akses database
# Atau switch ke MySQL untuk production
```

---

### Error: Vite "Blocked request. This host is not allowed"

Error ini hanya terjadi saat menjalankan **development server** (`npm run dev`). Di production, kamu harus menggunakan **`npm run build`** untuk mengompilasi asset menjadi file statis di `public/build/`.

**Solusi untuk aaPanel/Production:**
1. Jangan jalankan `npm run dev` di server production
2. Build assets: `npm run build`
3. Restart PHP-FPM / Nginx
4. Konfigurasi document root aaPanel mengarah ke folder `public/` Laravel

File `vite.config.js` tidak perlu diubah untuk production.

---

## Kontak & Support

- **Repository**: git@gitlab.com:bezn.project/beznlink.git
- **Developer**: nafiurohman / nafiurohman25@gmail.com

---

*Dokumentasi ini dibuat untuk versi BeznLink terbaru. Update berkala.*
