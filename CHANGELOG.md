# Changelog — mysrc - Zefolink

Semua perubahan yang signifikan pada proyek ini dicatat di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/), dan proyek
ini menggunakan [Semantic Versioning](https://semver.org/).

---

## [1.4.4] — 2026-08-14

### Fokus
Perbaikan zona waktu Asia/Jakarta (WIB) dan bug URL kartu kontak biolink, plus
perbaikan infrastruktur Docker.

### Perbaikan
- **Zona waktu WIB** — `config/app.php` sekarang membaca `APP_TIMEZONE` dari env
  (default `UTC`); `.env.example` / `.env.docker.example` di-set
  `APP_TIMEZONE=Asia/Jakarta`. Sebelumnya timezone di-hardcode `UTC`, sehingga
  waktu yang ditampilkan di log meleset 7 jam untuk admin WIB.
- **Jam OS container** — Dockerfile menambah paket `tzdata` dan
  `ENV TZ=Asia/Jakarta` (+ `ln -snf` /etc/localtime) agar jam shell container
  cocok dengan jadwal `BACKUP_AT` di `backup-loop.sh` (yang memakai `date`
  shell) — `02:00` benar-benar jam 02:00 WIB.
- **URL kartu kontak biolink** — item `contact` tidak lagi memvalidasi/menyimpan
  URL. Rule `url` di `BiolinkController` hanya untuk `link`/`social`; form
  `_item_form` memakai satu input URL bersama (`x-show`) menggantikan duplikat
  yang membuat input terakhir (kosong) menang saat submit. Sisa URL dari tipe
  lama tidak lagi tampil di halaman biolink maupun daftar link dashboard.
- **Pengetesan log** — perbaikan escape `@` di `LogsAndSecurityTest`.

### Teknis
- `config/app.php`: `'timezone' => env('APP_TIMEZONE', 'UTC')`.
- `Dockerfile`: `apk add tzdata` + `ENV TZ=Asia/Jakarta`.
- `BiolinkController`: rule `url` hanya untuk `link`/`social`.
- `resources/views/dashboard/biolink/_item_form.blade.php`: satu input URL
  bersama; `links.blade.php`: URL kartu kontak disembunyikan.
- +`AppTimezoneTest` (2 test), +3 tes konten biolink di
  `BiolinkContentTypeTest`, fix `LogsAndSecurityTest` — total **298 test hijau**.

---

## [1.4.3] — 2026-08-12

### Fokus
Penangguhan akun pengguna oleh admin, manajemen iklan Google AdSense di halaman pengalihan, dan penyederhanaan profil biolink.

### Perubahan
- **Penangguhan akun pengguna** — admin bisa menonaktifkan/menangguhkan akun user dari daftar pengguna (`/admin/users`) dan halaman detail pengguna. Akun yang ditangguhkan otomatis di-logout dan tidak bisa login kembali.
- **Middleware `EnsureUserIsActive`** — memeriksa status `is_active` di setiap request; jika `false`, pengguna di-logout dan diarahkan ke login dengan pesan error.
- **Login rejection** — `LoginRequest::authenticate()` menolak percobaan login dari akun yang ditangguhkan sebelum verifikasi password.
- **Iklan Google AdSense** — dikelola dari halaman admin baru `/admin/ads` (sidebar **Iklan**). Halaman ini menyediakan textarea untuk script AdSense, tombol aktif/nonaktif, analitik impressions, dan panduan langkah demi langkah membuat akun AdSense.
- **Biolink disederhanakan** — hapus tipe item `donate` dari editor biolink, hapus opsi kustomisasi tema/warna/font/alignment, dan gunakan font Poppins + rata tengah sebagai default untuk semua halaman biolink.

### Fitur Baru
- **Kolom status akun** di tabel admin users (Aktif/Ditangguhkan).
- **Tombol aksi cepat** gembok/buka gembok di daftar pengguna untuk toggle status.
- **Tombol penangguhan/aktivasi** di halaman detail pengguna.
- **Halaman `/admin/ads`** — kelola script Google AdSense, lihat analytics impressions/clicks, dan ikuti panduan setup AdSense.

### Teknis
- Migrasi: `2026_08_12_000006_add_is_active_to_users_table`.
- Migrasi: `2026_08_12_000007_create_ads_table` (`App\Models\Ad`).
- Migrasi: `2026_08_12_000008_remove_biolink_custom_styling` (hapus kolom tema/warna/font/alignment dari tabel `biolinks`).
- Migrasi: `2026_08_12_000009_remove_donate_biolink_items` (hapus item bertipe `donate` yang ada).
- Model `User`: fillable + cast + default `is_active = true`.
- Model `BiolinkItem`: `TYPES` sekarang hanya `link`, `social`, `contact`.
- Route baru: `admin.users.toggle-active` (POST), `admin.ads` (GET), `admin.ads.update` (POST).
- AdminController: method `toggleActive()`.
- AdminAdController: method `index()` + `update()`.
- RedirectController: melacak impressions iklan saat splash dimuat.
- `public/splash.blade.php`: memuat script iklan dari DB, bukan hardcoded.
- `public/_biolink_render.blade.php`: di sederhanakan, default Poppins + center align.
- `resources/views/dashboard/biolink/settings.blade.php`: di sederhanakan, hanya profil (tema/warna/font dihapus).
- `resources/views/dashboard/biolink/_item_form.blade.php`: tipe `donate` dihapus dari form.
- Pengaturan lama `splash_ad_code` di `/admin/settings` dihapus; ad sekarang dikelola via `/admin/ads`.

---

## [1.4.2] — 2026-08-12

### Fokus
Penyederhanaan log sistem, unduh log, penggabungan alur domain, dan penarikan log keamanan ala-WAF.

### Perubahan
- **Log viewer `/admin/logs` kini 4 tab** — tab **Keamanan (WAF-style) dihapus** bersama seluruh fitur `security_logs` (middleware `LogSecurityEvents`, `SecurityLogger`, model `SecurityLog`, logging brute-force & Turnstile). Penanganan WAF diserahkan ke lapisan reverse proxy/edge. Tabel `security_logs` di-drop via migrasi `2026_08_12_000005_drop_security_logs_table`.
- **Rentang log dikunci 14 hari** — pemilih rentang 7/30/90 hari dihapus; tampilan selalu menampilkan **2 minggu terakhir** dengan keterangan bahwa log lebih lama otomatis dihapus (retensi 14 hari).
- **Unduh log (.log)** — tombol baru per tab (`admin.logs.download`) men-download isi tab tersebut dalam format file `.log` (14 hari terakhir).
- **Alur Req Domain digabung** — halaman "Req Domain" (`/dashboard/domain-requests/index`) dihapus; permintaan & verifikasi domain kini ditangani dari satu halaman "Domain" (`/dashboard/domains`, `_my_content.blade.php`). Link sidebar/CRUD diselaraskan.

### Perbaikan
- **Halaman "Domain untuk Akses Biolink"** — teks literal `{{ auth()->user()->username }}` kini benar-benar menampilkan username. Ikut diperbaiki: judul `Biolink @{{ ... }}` di halaman analytics biolink.
- **Error page 405** — `@endsection` tanpa `@section` memicu `Cannot end a section without first starting one`. Dihapus.
- **Log error admin** — `App\Support\LogInspector` membaca SEMUA file `storage/logs/laravel-*.log`, memparse stack trace multi-baris, dan mengekstrak pesan exception dari konteks JSON trailing.

### Fitur Baru
- **Retensi log 14 hari** — command `beznlink:prune-logs` (jadwal harian 03:40) menghapus `login_logs`, `activity_logs`, `site_visits`, dan file `laravel-*.log` yang lebih tua dari 2 minggu.
- **Iklan halaman pengalihan (splash)** — setting `splash_ad_code` di `/admin/settings`; iklan dirender HANYA di `public/splash.blade.php`.

### Dokumen Legal
- `/terms` dan `/privacy`: disclosure iklan di halaman pengalihan + cookie pihak ketiga penyedia iklan, dan retensi log 14 hari.

### Teknis
- Support: `LogInspector`. Migrasi: `2026_08_12_000005_drop_security_logs_table`.
- `beznlink:prune-logs` + jadwal 03:40; docs dan AGENTS.md diperbarui.

---

## [1.4.1] — 2026-08-12

### Fokus
Retensi log otomatis, perbaikan bug tampilan, iklan splash, dan pembaruan dokumen legal.

### Perbaikan
- **Error page 405** — `@endsection` tanpa `@section` (setelah empat `@section` shorthand yang sudah auto-close) memicu `Cannot end a section without first starting one`. Dihapus, halaman 405 kini render normal.
- **Log error admin** — tidak lagi hanya membaca file log hari ini; `App\Support\LogInspector` membaca SEMUA file `storage/logs/laravel-*.log`, memparse stack trace multi-baris, dan mengekstrak pesan exception dari konteks JSON trailing (kelas + pesan + file/baris). Semua terdeteksi server-side, bukan dari console browser.

### Fitur Baru
- **Retensi log 14 hari** — command `beznlink:prune-logs` (jadwal harian 03:40) menghapus `login_logs`, `activity_logs`, `site_visits`, dan file `laravel-*.log` yang lebih tua dari 2 minggu. Keterangan muncul di halaman log admin & user.
- **Iklan halaman pengalihan (splash)** — setting `splash_ad_code` di `/admin/settings`; iklan dirender HANYA di `public/splash.blade.php`. Halaman lain tidak pernah memuat iklan.

### Dokumen Legal
- `/terms` dan `/privacy` diperbarui: disclosure iklan di halaman pengalihan + cookie pihak ketiga penyedia iklan, dan retensi log 14 hari.

### Teknis
- Support: `LogInspector`.
- `beznlink:prune-logs` + jadwal 03:40; docs dan AGENTS.md diperbarui.

---

## [1.4.0] — 2026-08-11

### Fokus
Biolink yang lebih fleksibel, kelola domain mandiri, dan jejak audit penuh.
Semua halaman kini lebih rapi di mobile maupun desktop.

### Fitur Baru
- **Editor tampilan biolink 5 template** — pilih antara 5 desain (Classic,
  Gradient, Morph, Nature, Minimal) lewat tombol. Setiap template dikendalikan
  oleh warna-warna yang disimpan di biolink, tanpa CSS manual.
- **Pemilih warna penuh** — warna latar, aksen (kedua), tombol, teks tombol, dan
  teks font semua bisa diatur bebas via color picker.
- **Log aktivitas & login** — halaman Log Aktivitas (user) dan Log Sistem (admin)
  menampilkan semua jejak login (berhasil/gagal) dan aktivitas penting (buat,
  edit, hapus shortlink/biolink/domain/laporan) dalam tampilan ber-tab.
- **Audit trail login otomatis** — setiap login berhasil/gagal merekam ke tabel
  `login_logs` (dengan IP yang sudah dianonimkan). Aktivitas user mencatat ke
  `activity_logs`.
- **Kelola custom domain mandiri** — halaman "Domain Saya" di dashboard membiarkan
  user mengatur target domain (tampilkan biolink di root, atau redirect ke web
  utama) dan menghapus domainnya sendiri.
- **Tab Domain di editor biolink** — halaman edit biolink sekarang punya tab
  "Tampilan" dan "Domain" (ganti tab tanpa pindah halaman). Domain yang bisa
  dipakai untuk biolink tercantum beserta tombol Pilih / Pakai Domain Utama.

### Perubahan
- **Custom CSS dihapus** — input CSS manual `background_gradient` diganti 5
  template desain yang sudah aman. Kolom lama dipertahankan untuk kompatibilitas
  data tetapi tidak lagi ditampilkan atau dilookup.
- **Mobile-friendly konsisten** — preview biolink, daftar link biolink, dan tabel
  shortlink dirapikan agar tidak bertumpuk atau menabrak frame di mobile maupun
  desktop. Tombol preview dan aksi sekarang fleksibel dengan `flex-wrap`.
- **Warna aksi biru** — indikator status "Aktif" di tabel shortlink dan ikon
  mata di daftar link biolink kini memakai warna biru (info/blue) alih-alih
  hijau, konsisten dengan palet aksen biru.
- **Sidebar ditambah menu** — tautan "Log Aktivitas", "Domain Saya" (dashboard),
  dan "Log Sistem" (admin) ditambahkan ke sidebar masing-masing.
- **Perbaikan query top creators** — query `top_creators` di analitik admin yang
  sebelumnya menyebabkan error PostgreSQL (`HAVING` pada alias kolom
  `shortlinks_count`) diganti ke `has('shortlinks')` yang valid (WHERE EXISTS).
- **Event listener auth** — `WriteLoginLog`, `WriteFailedLoginLog`, dan
  `WriteLogoutLog` menangani event `Login`, `Failed`, dan `Logout`. Listener di
  `app/Listeners/` di-auto-discover framework (tidak perlu didaftarkan manual).

### Perbaikan Bug
- Memperbaiki error `column "shortlinks_count" does not exist` pada halaman
  analitik admin yang disebabkan oleh `having('shortlinks_count', '>', 0)`
  (alias kolom SELECT tidak valid di PostgreSQL). Diganti dengan `has('shortlinks')`
  yang menghasilkan `WHERE EXISTS`.
- Memperbaiki struktur HTML yang rusak pada halaman editor biolink (tag `<div>`
  tidak sesuai) yang menyebabkan tata letak berantakan.
- Memperbaiki variabel yang tidak terdefinisi (`$bgColor`, `$secondary`, dll)
  di editor biolink yang menyebabkan error rendering pada mode dark/light.

### Migration
- `2026_08_11_000003_add_biolink_appearance_columns.php` — menambah kolom
  `theme`, `button_color`, `button_text_color`, `text_color`, `secondary_color`
  pada tabel `biolinks`.
- `2026_08_11_000004_create_logs_tables.php` — membuat tabel
  `login_logs` dan `activity_logs` untuk audit trail.

---

## [1.3.0] — 2026-08-11

### Fokus
Membersihkan dan mempercepat halaman biolink.

### Perubahan
- Tombol sosial media dikumpulkan jadi satu baris rapi di bagian atas halaman
  biolink, di atas daftar link — di mana pun posisinya di editor.
- Video Embed, Galeri Gambar, dan Product Showcase dihapus dari editor.
  Konten lama dengan tipe itu ikut dibersihkan otomatis.
- Setelan "Posisi Tombol" baru: Rata Tengah (default) atau Rata Kiri.
- Semua style tombol (Solid, Outline, Gradient, Rounded) punya tinggi seragam.
- Jarak antar tombol pada halaman biolink dilonggarkan (space-y-5).
- Header & kartu kontak dirapikan.

---

## [1.2.1] — 2026-08-11

### Fokus
Perbaikan verifikasi custom domain.

- Domain apex di belakang Cloudflare yang sudah jalan kini langsung terdeteksi
  melalui probe HTTP langsung ke origin.
- TXT record kepemilikan tetap wajib.
- Panduan DNS diperbarui, info menyesatkan "harus DNS-only" dihapus.

---

## [1.2.0] — 2026-08-11

- Backup selalu 5 terbaru (file terlama dihapus penuh otomatis).
- Halaman masuk & daftar disederhanakan (tautan teks, bukan tombol besar).
- Tombol "Catatan Rilis" ditambah ke menu atas.

---

## [1.1.0] — 2026-08-11

### Fokus
Rilis peluncuran (launching).

- Badge notifikasi admin di sidebar.
- Analitik admin mendalam.
- SEO & kehadiran di mesin pencari.
- Penguatan keamanan.
- Legal akurat (PDP/GDPR).
- UAT lengkap.

---

## [1.0.0] — 2025–2026

### Fokus
Rilis perdana — fondasi platform shortlink & biolink.
