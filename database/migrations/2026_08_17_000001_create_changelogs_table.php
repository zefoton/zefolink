<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('changelogs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('version', 50);
            $table->date('release_date');
            $table->string('badge', 50)->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->text('summary')->nullable();
            $table->json('changes')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });

        // Seed initial historical changelog data
        $initialData = [
            [
                'version' => 'v1.4.4',
                'release_date' => '2026-08-14',
                'badge' => 'Terbaru',
                'summary' => 'Perbaikan zona waktu Asia/Jakarta (WIB) dan bug URL kartu kontak biolink — waktu log kini benar di jam WIB dan kartu kontak tidak lagi menampilkan URL sisa yang tidak relevan.',
                'changes' => [
                    ['category' => 'Perbaikan', 'icon' => 'clock', 'title' => 'Waktu log benar di WIB', 'description' => 'Zona waktu app kini dibaca dari pengaturan env (Asia/Jakarta). Sebelumnya di-hardcode UTC sehingga waktu di log meleset 7 jam bagi admin WIB.'],
                    ['category' => 'Perbaikan', 'icon' => 'server', 'title' => 'Jam container disamakan', 'description' => 'Container Docker memakai jam Asia/Jakarta (tzdata + TZ) agar jadwal backup otomatis 02:00 benar-benar jam 02:00 WIB.'],
                    ['category' => 'Perbaikan', 'icon' => 'phone', 'title' => 'Kartu kontak tanpa URL sisa', 'description' => 'Item kontak tidak lagi menyimpan/menampilkan URL — perbaikan aturan validasi dan input form agar submit memakai nilai yang benar.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.4.3',
                'release_date' => '2026-08-12',
                'badge' => null,
                'summary' => 'Penangguhan akun pengguna oleh admin, manajemen iklan Google AdSense di halaman pengalihan, dan penyederhanaan profil biolink.',
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'lock', 'title' => 'Penangguhan akun pengguna', 'description' => 'Admin bisa menonaktifkan akun dari daftar / detail pengguna. Akun yang ditangguhkan otomatis di-logout dan tidak bisa login lagi.'],
                    ['category' => 'Fitur Baru', 'icon' => 'megaphone', 'title' => 'Iklan Google AdSense', 'description' => 'Halaman admin /admin/ads baru: kelola script AdSense, tombol aktif/nonaktif, dan analitik impressions/clicks — iklan tampil hanya di halaman pengalihan.'],
                    ['category' => 'Fitur Baru', 'icon' => 'star', 'title' => 'Biolink disederhanakan', 'description' => 'Tipe item donasi dihapus, kustomisasi tema/warna/font dihapus, font Poppins + rata tengah jadi default.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.4.2',
                'release_date' => '2026-08-12',
                'badge' => null,
                'summary' => 'Log sistem dikunci ke 14 hari terakhir dengan tombol unduh .log, fitur log keamanan ala-WAF dihapus, dan alur Req Domain digabung ke halaman Domain.',
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'clock', 'title' => 'Retensi log 14 hari', 'description' => 'Semua log (login, aktivitas, kunjungan, file error) dihapus otomatis setelah 2 minggu. Rentang log sistem dikunci ke 14 hari terakhir.'],
                    ['category' => 'Fitur Baru', 'icon' => 'download', 'title' => 'Unduh log (.log)', 'description' => 'Tombol per tab men-download isi tab dalam format file .log (rentang 14 hari).'],
                    ['category' => 'Fitur Baru', 'icon' => 'shield', 'title' => 'Penanganan WAF diserahkan', 'description' => 'Tab log keamanan ala-WAF dihapus; penanganan WAF menjadi tanggung jawab reverse proxy/edge.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.4.1',
                'release_date' => '2026-08-12',
                'badge' => null,
                'summary' => 'Fokus pada keamanan (log ala WAF), retensi log otomatis, perbaikan bug tampilan, iklan halaman pengalihan, dan pembaruan dokumen legal.',
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'shield', 'title' => 'Log keamanan (ala WAF)', 'description' => 'Tab baru di Log Sistem admin: akses ditolak, sesi/CSRF gagal, rate limit, brute-force login, dan kegagalan captcha tercatat otomatis.'],
                    ['category' => 'Fitur Baru', 'icon' => 'clock', 'title' => 'Retensi log 14 hari', 'description' => 'Semua log (login, aktivitas, keamanan, kunjungan, file error) dihapus otomatis setelah 2 minggu — tanpa tindakan manual.'],
                    ['category' => 'Fitur Baru', 'icon' => 'megaphone', 'title' => 'Iklan halaman pengalihan', 'description' => 'Kode iklan (HTML/JS) bisa dipasang dari pengaturan admin, tampil HANYA di halaman pengalihan/splash.'],
                    ['category' => 'Perbaikan', 'icon' => 'bug', 'title' => 'Teks domain biolink', 'description' => 'Halaman "Domain untuk Akses Biolink" tidak lagi menampilkan kode mentah {{ auth()->user()->username }} — kini benar menampilkan username.'],
                    ['category' => 'Perbaikan', 'icon' => 'alert-triangle', 'title' => 'Halaman error 405', 'description' => 'Kesalahan "Cannot end a section without first starting one" pada halaman 405 diperbaiki.'],
                    ['category' => 'Perbaikan', 'icon' => 'database', 'title' => 'Log error mendeteksi semua error', 'description' => 'Log Error admin kini membaca SEMUA file log server-side (bukan hanya hari ini / console browser), termasuk pesan exception lengkap.'],
                ],
                'note' => 'Ketentuan Layanan dan Kebijakan Privasi diperbarui: pengungkapan iklan di halaman pengalihan, cookie pihak ketiga dari penyedia iklan, dan masa simpan log 14 hari.',
            ],
            [
                'version' => 'v1.4.0',
                'release_date' => '2026-08-11',
                'badge' => null,
                'summary' => 'Fokus pada biolink yang lebih fleksibel, kelola domain mandiri, dan jejak audit penuh. Semua halaman kini lebih rapi di mobile dan desktop.',
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'layout', 'title' => 'Editor tampilan biolink dilonggami', 'description' => '5 desain template (Classic, Gradient, Morph, Nature, Minimal) — dipilih lewat tombol, semua warna tetap dikustomisasi lewat pemilih warna.'],
                    ['category' => 'Fitur Baru', 'icon' => 'palette', 'title' => 'Pemilih warna penuh', 'description' => 'Warna latar, aksen, tombol, teks tombol, dan teks font — semua bisa diatur bebas via color picker.'],
                    ['category' => 'Fitur Baru', 'icon' => 'list', 'title' => 'Log aktivitas & login', 'description' => 'Halaman Log Aktivitas (user) dan Log Sistem (admin) — semua jejak login, aktivitas, dan error terpusat dalam satu tampilan ber-tab.'],
                    ['category' => 'Fitur Baru', 'icon' => 'shield', 'title' => 'Audit trail login', 'description' => 'Setiap login (berhasil/gagal) dan aktivitas penting (buat/edit/hapus shortlink, biolink, laporan) direkam otomatis dengan IP yang sudah dianonimkan.'],
                    ['category' => 'Perubahan', 'icon' => 'layout', 'title' => 'Custom CSS dihapus', 'description' => 'Input CSS manual gradient diganti 5 template desain yang sudah aman. Latar belakang dikontrol lewat pemilih warna + template.'],
                    ['category' => 'Perubahan', 'icon' => 'layout', 'title' => 'Mobile-friendly yang konsisten', 'description' => 'Preview biolink, daftar link, dan tabel shortlink dirapikan agar tidak bertumpuk di mobile maupun desktop.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.3.0',
                'release_date' => '2026-08-11',
                'badge' => null,
                'summary' => 'Biolink dirombak: hasil yang lebih rapi, fleksibel, dan tanpa konten yang tidak dipakai.',
                'changes' => [
                    ['category' => 'Perubahan', 'icon' => 'users', 'title' => 'Tombol sosial media di atas', 'description' => 'Semua tombol sosmed kini dikumpulkan jadi satu baris rapi di bagian atas halaman biolink, di atas daftar link — di mana pun posisinya di editor.'],
                    ['category' => 'Perubahan', 'icon' => 'x', 'title' => 'Tipe konten disederhanakan', 'description' => 'Video Embed, Galeri Gambar, dan Product Showcase dihapus dari editor. Konten lama dengan tipe itu ikut dibersihkan otomatis.'],
                    ['category' => 'Perubahan', 'icon' => 'menu', 'title' => 'Posisi tombol bisa dipilih', 'description' => 'Setelan baru "Posisi Tombol" di editor: Rata Tengah (default) atau Rata Kiri. Header, tombol link, donasi, dan baris sosmed mengikuti.'],
                    ['category' => 'Perubahan', 'icon' => 'list', 'title' => 'Tinggi tombol konsisten', 'description' => 'Semua style tombol (Solid, Outline, Gradient, Rounded) kini punya tinggi seragam sehingga daftar link selalu rapi tanpa lompatan ukuran.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.2.1',
                'release_date' => '2026-08-11',
                'badge' => null,
                'summary' => 'Peningkatan performa routing dan kestabilan sistem redirect.',
                'changes' => [
                    ['category' => 'Perubahan', 'icon' => 'shield', 'title' => 'Optimasi routing & keamanan', 'description' => 'Cache perutean ditingkatkan dan validasi origin diperkuat untuk performa maksimal.'],
                    ['category' => 'Perubahan', 'icon' => 'message', 'title' => 'Pusat bantuan', 'description' => 'Pembaruan panduan dan saluran bantuan melalui halaman Kontak jika mengalami kendala.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.2.0',
                'release_date' => '2026-08-11',
                'badge' => null,
                'summary' => 'Pembaruan pasca-peluncuran: backup lebih cerdas dan halaman masuk/daftar lebih sederhana.',
                'changes' => [
                    ['category' => 'Perubahan', 'icon' => 'database', 'title' => 'Backup selalu 5 terbaru', 'description' => 'Setiap backup baru selesai, file terlama langsung dihapus penuh — otomatis hanya 5 backup terbaru yang tersimpan, termasuk safety dump pre-restore. Tidak ada lagi penumpukan file.'],
                    ['category' => 'Perubahan', 'icon' => 'user', 'title' => 'Halaman masuk & daftar disederhanakan', 'description' => '"Daftar Sekarang" (di login) dan "Masuk" (di daftar) kini tautan teks biasa, bukan tombol besar.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.1.0',
                'release_date' => '2026-08-11',
                'badge' => 'Rilis Peluncuran',
                'summary' => 'Versi peluncuran (launching) — rangkuman lengkap persiapan rilis sebagai produk SaaS dari Zefoton Technologies.',
                'changes' => [
                    ['category' => 'Fitur Baru', 'icon' => 'bell', 'title' => 'Badge notifikasi admin', 'description' => 'Penghitung belum dibaca untuk laporan penyalahgunaan dan laporan bug di sidebar admin.'],
                    ['category' => 'Fitur Baru', 'icon' => 'chart', 'title' => 'Analitik admin mendalam', 'description' => 'Halaman /admin/analytics baru: KPI kunjungan/registrasi/klik, konversi & keterlibatan, aktivitas pengguna, komposisi tautan, grafik harian & per jam.'],
                    ['category' => 'Fitur Baru', 'icon' => 'shield', 'title' => 'Penguatan keamanan', 'description' => 'Sanitasi injeksi formula pada ekspor CSV, audit dependensi bersih.'],
                ],
                'note' => null,
            ],
            [
                'version' => 'v1.0.0',
                'release_date' => '2026-08-01',
                'badge' => 'Rilis Perdana',
                'summary' => 'Fondasi mysrc.me: platform shortlink & biolink dengan analytics, berjalan di PostgreSQL 17, PHP 8.3+, dan Docker.',
                'changes' => [
                    ['category' => 'Fitur Inti', 'icon' => 'link', 'title' => 'Shortlink', 'description' => 'Perpendek URL tanpa login; custom code dengan ketersediaan realtime, saran kode alternatif.'],
                    ['category' => 'Fitur Inti', 'icon' => 'star', 'title' => 'Biolink', 'description' => 'Halaman @username dengan profil, tautan, dan analytics.'],
                    ['category' => 'Fitur Inti', 'icon' => 'chart', 'title' => 'Analytics', 'description' => 'Klik per hari, perangkat, browser, OS, negara, referrer; IP dianonimkan.'],
                    ['category' => 'Fitur Inti', 'icon' => 'qr', 'title' => 'QR code', 'description' => 'Otomatis per link, format SVG tajam di segala ukuran.'],
                ],
                'note' => null,
            ],
        ];

        $now = now();
        foreach ($initialData as $data) {
            DB::table('changelogs')->insert([
                'id' => (string) Str::orderedUuid(),
                'version' => $data['version'],
                'release_date' => $data['release_date'],
                'badge' => $data['badge'],
                'is_published' => true,
                'summary' => $data['summary'],
                'changes' => json_encode($data['changes']),
                'note' => $data['note'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('changelogs');
    }
};
