# Changelog — BeznLink

Semua perubahan yang signifikan pada proyek ini dicatat di file ini.

Format berdasarkan [Keep a Changelog](https://keepachangelog.com/), dan proyek
ini menggunakan [Semantic Versioning](https://semver.org/).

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
