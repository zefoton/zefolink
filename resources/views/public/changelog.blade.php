@extends('public._layout', [
    'title' => 'Catatan Rilis — BeznLink',
    'description' => 'Riwayat versi BeznLink: fitur baru, perbaikan, dan perubahan di tiap rilis. Versi 1.4.4 adalah pembaruan terbaru.',
])

@section('content')
<section class="mx-auto max-w-3xl px-4 py-16">
    <div class="text-center">
        <span class="badge badge-accent">Launching</span>
        <h1 class="mt-4 text-3xl font-medium tracking-tightest text-ink-50 sm:text-4xl">Catatan Rilis</h1>
        <p class="mx-auto mt-3 max-w-xl text-lg text-ink-300">
            Riwayat perubahan {{ $siteName }} — dari rilis perdana hingga pembaruan terbaru.
        </p>
    </div>

    <div class="mt-12 space-y-8">

        {{-- v1.4.4 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.4.4</h2>
                <span class="rounded-chip bg-ice-300/12 px-2 py-0.5 text-xs font-medium text-ice-300">Terbaru</span>
                <time class="text-xs text-ink-500">14 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Perbaikan zona waktu Asia/Jakarta (WIB) dan bug URL kartu kontak biolink — waktu log kini
                benar di jam WIB dan kartu kontak tidak lagi menampilkan URL sisa yang tidak relevan.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perbaikan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['clock', 'Waktu log benar di WIB', 'Zona waktu app kini dibaca dari pengaturan env (Asia/Jakarta). Sebelumnya di-hardcode UTC sehingga waktu di log meleset 7 jam bagi admin WIB.'],
                    ['server', 'Jam container disamakan', 'Container Docker memakai jam Asia/Jakarta (tzdata + TZ) agar jadwal backup otomatis 02:00 benar-benar jam 02:00 WIB.'],
                    ['phone', 'Kartu kontak tanpa URL sisa', 'Item kontak tidak lagi menyimpan/menampilkan URL — perbaikan aturan validasi dan input form agar submit memakai nilai yang benar.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.4.3 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.4.3</h2>
                <time class="text-xs text-ink-500">12 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Penangguhan akun pengguna oleh admin, manajemen iklan Google AdSense di halaman pengalihan,
                dan penyederhanaan profil biolink.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur Baru</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['lock', 'Penangguhan akun pengguna', 'Admin bisa menonaktifkan akun dari daftar / detail pengguna. Akun yang ditangguhkan otomatis di-logout dan tidak bisa login lagi.'],
                    ['megaphone', 'Iklan Google AdSense', 'Halaman admin /admin/ads baru: kelola script AdSense, tombol aktif/nonaktif, dan analitik impressions/clicks — iklan tampil hanya di halaman pengalihan.'],
                    ['star', 'Biolink disederhanakan', 'Tipe item donasi dihapus, kustomisasi tema/warna/font dihapus, font Poppins + rata tengah jadi default.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.4.2 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.4.2</h2>
                <time class="text-xs text-ink-500">12 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Log sistem dikunci ke 14 hari terakhir dengan tombol unduh .log, fitur log keamanan ala-WAF
                dihapus, dan alur Req Domain digabung ke halaman Domain.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur Baru</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['clock', 'Retensi log 14 hari', 'Semua log (login, aktivitas, kunjungan, file error) dihapus otomatis setelah 2 minggu. Rentang log sistem dikunci ke 14 hari terakhir.'],
                    ['download', 'Unduh log (.log)', 'Tombol per tab men-download isi tab dalam format file .log (rentang 14 hari).'],
                    ['shield', 'Penanganan WAF diserahkan', 'Tab log keamanan ala-WAF dihapus; penanganan WAF menjadi tanggung jawab reverse proxy/edge.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.4.1 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.4.1</h2>
                <time class="text-xs text-ink-500">12 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Fokus pada keamanan (log ala WAF), retensi log otomatis, perbaikan bug tampilan, iklan halaman pengalihan, dan pembaruan dokumen legal.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur Baru</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['shield', 'Log keamanan (ala WAF)', 'Tab baru di Log Sistem admin: akses ditolak, sesi/CSRF gagal, rate limit, brute-force login, dan kegagalan captcha tercatat otomatis.'],
                    ['clock', 'Retensi log 14 hari', 'Semua log (login, aktivitas, keamanan, kunjungan, file error) dihapus otomatis setelah 2 minggu — tanpa tindakan manual.'],
                    ['megaphone', 'Iklan halaman pengalihan', 'Kode iklan (HTML/JS) bisa dipasang dari pengaturan admin, tampil HANYA di halaman pengalihan/splash.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perbaikan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['bug', 'Teks domain biolink', 'Halaman "Domain untuk Akses Biolink" tidak lagi menampilkan kode mentah {{ auth()->user()->username }} — kini benar menampilkan username.'],
                    ['alert-triangle', 'Halaman error 405', 'Kesalahan "Cannot end a section without first starting one" pada halaman 405 diperbaiki.'],
                    ['database', 'Log error mendeteksi semua error', 'Log Error admin kini membaca SEMUA file log server-side (bukan hanya hari ini / console browser), termasuk pesan exception lengkap.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Dokumen Legal</h3>
            <p class="mt-3 text-sm text-ink-200">
                Ketentuan Layanan dan Kebijakan Privasi diperbarui: pengungkapan iklan di halaman pengalihan,
                cookie pihak ketiga dari penyedia iklan, dan masa simpan log 14 hari.
            </p>
        </article>

        {{-- v1.4.0 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.4.0</h2>
                <time class="text-xs text-ink-500">11 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Fokus pada biolink yang lebih fleksibel, kelola domain mandiri, dan jejak audit penuh. Semua halaman
                kini lebih rapi di mobile dan desktop.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur Baru</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['layout', 'Editor tampilan biolink dilonggami', '5 desain template (Classic, Gradient, Morph, Nature, Minimal) — dipilih lewat tombol, semua warna tetap dikustomisasi lewat pemilih warna.'],
                    ['palette', 'Pemilih warna penuh', 'Warna latar, aksen, tombol, teks tombol, dan teks font — semua bisa diatur bebas via color picker.'],
                    ['globe', 'Kelola custom domain mandiri', 'Halaman Domain Saya (di dashboard) memperbolehkan user mengatur target domain (biolink atau redirect ke web utama) dan menghapusnya sendiri.'],
                    ['list', 'Log aktivitas & login', 'Halaman Log Aktivitas (user) dan Log Sistem (admin) — semua jejak login, aktivitas, dan error terpusat dalam satu tampilan ber-tab.'],
                    ['shield', 'Audit trail login', 'Setiap login (berhasil/gagal) dan aktivitas penting (buat/edit/hapus shortlink, biolink, domain, laporan) direkam otomatis dengan IP yang sudah dianonimkan.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perubahan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['layout', 'Custom CSS dihapus', 'Input CSS manual gradient diganti 5 template desain yang sudah aman. Latar belakang dikontrol lewat pemilih warna + template.'],
                    ['layout', 'Mobile-friendly yang konsisten', 'Preview biolink, daftar link, dan tabel shortlink dirapikan agar tidak bertumpuk di mobile maupun desktop.'],
                    ['palette', 'Warna aksi biru', 'Indikator status "aktif" dan ikon mata di daftar link kini memakai warna biru, bukan hijau — konsisten dengan palet aksen.'],
                    ['database', 'Perbaikan query top creators', 'Query "top creators" di analitik admin yang sebelumnya error di PostgreSQL (HAVING pada alias kolom) diganti ke has() yang menghasilkan WHERE EXISTS.'],
                    ['list', 'Tombol aksi dikelompokkan', 'Tombol aksi di daftar link biolink dan shortlink kini lebih rapi di layar kecil — tidak menabrak frame lagi.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.3.0 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.3.0</h2>
                <time class="text-xs text-ink-500">11 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Biolink dirombak: hasil yang lebih rapi, fleksibel, dan tanpa konten yang tidak dipakai.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perubahan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['users', 'Tombol sosial media di atas', 'Semua tombol sosmed kini dikumpulkan jadi satu baris rapi di bagian atas halaman biolink, di atas daftar link — di mana pun posisinya di editor.'],
                    ['x', 'Tipe konten disederhanakan', 'Video Embed, Galeri Gambar, dan Product Showcase dihapus dari editor. Konten lama dengan tipe itu ikut dibersihkan otomatis.'],
                    ['menu', 'Posisi tombol bisa dipilih', 'Setelan baru "Posisi Tombol" di editor: Rata Tengah (default) atau Rata Kiri. Header, tombol link, donasi, dan baris sosmed mengikuti.'],
                    ['list', 'Tinggi tombol konsisten', 'Semua style tombol (Solid, Outline, Gradient, Rounded) kini punya tinggi seragam sehingga daftar link selalu rapi tanpa lompatan ukuran.'],
                    ['unfold-vertical', 'Jarak tombol lebih lega', 'Ruang antar tombol pada halaman biolink dilonggarkan sehingga daftar link tidak lagi terlihat berdempetan.'],
                    ['star', 'Header & kartu kontak dirapikan', 'Avatar, nama, dan @username tersusun rapi tanpa duplikasi; kartu kontak memakai ikon berchip dan teks panjang terpotong halus.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.2.1 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.2.1</h2>
                <time class="text-xs text-ink-500">11 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Perbaikan verifikasi custom domain: domain apex di belakang Cloudflare yang sudah jalan kini
                langsung terdeteksi.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perubahan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['globe', 'Verifikasi custom domain lebih cerdas', 'Domain terdeteksi valid saat CNAME literal mengarah ke target, ATAU domain benar-benar sampai ke server BeznLink (cek langsung via HTTPS/HTTP, cache 60 detik). Domain apex yang CNAME-nya di-flatten Cloudflare tidak lagi gagal terdeteksi.'],
                    ['shield', 'TXT tetap wajib', 'Record TXT kepemilikan tetap harus valid sebelum domain bisa diverifikasi.'],
                    ['message', 'Panduan DNS diperbarui', 'Info "harus DNS only / jangan proxied (Error 1014)" dihapus karena menyesatkan — proxy ke origin DNS-only kami aman. Ditambah langkah bantuan: kalau domain sudah jalan tapi tetap belum terdeteksi, hubungi kami lewat halaman Kontak.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.2.0 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.2.0</h2>
                <time class="text-xs text-ink-500">11 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Pembaruan pasca-peluncuran: backup lebih cerdas dan halaman masuk/daftar lebih sederhana.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Perubahan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['database', 'Backup selalu 5 terbaru', 'Setiap backup baru selesai, file terlama langsung dihapus penuh — otomatis hanya 5 backup terbaru yang tersimpan, termasuk safety dump pre-restore. Tidak ada lagi penumpukan file.'],
                    ['user', 'Halaman masuk & daftar disederhanakan', '"Daftar Sekarang" (di login) dan "Masuk" (di daftar) kini tautan teks biasa, bukan tombol besar.'],
                    ['menu', 'Catatan Rilis lebih mudah diakses', 'Tombol "Catatan Rilis" kini ada di menu atas situs (selain footer).'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.1.0 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.1.0</h2>
                <span class="rounded-chip bg-ice-300/12 px-2 py-0.5 text-xs font-medium text-ice-300">Rilis Peluncuran</span>
                <time class="text-xs text-ink-500">11 Agustus 2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Versi peluncuran (launching) — rangkuman lengkap persiapan rilis
                {{ $siteName }} sebagai produk SaaS dari Bezn Project.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur &amp; peningkatan</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['bell', 'Badge notifikasi admin', 'Penghitung belum dibaca untuk laporan penyalahgunaan, laporan bug, dan permintaan domain di sidebar admin.'],
                    ['chart', 'Analitik admin mendalam', 'Halaman /admin/analytics baru: KPI kunjungan/registrasi/klik, konversi & keterlibatan, aktivitas pengguna, komposisi tautan, top halaman/referrer/negara/shortlink, grafik harian & per jam, filter rentang 7/30/90 hari.'],
                    ['search', 'SEO & kehadiran di mesin pencari', 'Judul & deskripsi unik per halaman, canonical stabil, data terstruktur JSON-LD, sitemap diperbarui (termasuk /bio), noindex untuk halaman utilitas.'],
                    ['shield', 'Penguatan keamanan', 'Verifikasi DNS custom domain wajib (auto-verify nonaktif), sanitasi injeksi formula pada ekspor CSV, audit dependensi bersih (composer + npm, vite 6.4.3).'],
                    ['file-text', 'Legal akurat', 'Ketentuan Layanan & Kebijakan Privasi ditulis ulang: cookie, anonimisasi IP, TTL data anonim, custom domain via donasi, batasan tanggung jawab.'],
                    ['check', 'Kesiapan rilis', 'Template UAT lengkap (13 modul, ~120 skenario), dokumentasi keamanan & operasional, 264 test otomatis lulus.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        {{-- v1.0.0 --}}
        <article class="organic-card">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">v1.0.0</h2>
                <span class="rounded-chip bg-ink-700 px-2 py-0.5 text-xs font-medium text-ink-300">Rilis Perdana</span>
                <time class="text-xs text-ink-500">2025–2026</time>
            </div>
            <p class="mt-3 leading-relaxed text-ink-300">
                Fondasi {{ $siteName }}: platform shortlink &amp; biolink dengan analytics, berjalan di
                PostgreSQL 17, PHP 8.3+, dan Docker.
            </p>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Fitur inti</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['link', 'Shortlink', 'Perpendek URL tanpa login; custom code dengan ketersediaan realtime, saran kode alternatif.'],
                    ['star', 'Biolink', 'Halaman @username ala Linktree dengan drag &amp; drop, tema, dan avatar.'],
                    ['chart', 'Analytics', 'Klik per hari, perangkat, browser, OS, negara, referrer; IP dianonimkan.'],
                    ['qr', 'QR code', 'Otomatis per link, format SVG tajam di segala ukuran.'],
                    ['lock', 'Password & kadaluarsa', 'Lindungi link dengan password atau batasi masa berlaku.'],
                    ['mouse-pointer', 'Halaman splash', 'Pratinjau tujuan 3 detik sebelum dialihkan, demi transparansi.'],
                    ['globe', 'Custom domain', 'Request domain donasi-gated, verifikasi DNS CNAME + TXT, biolink di root domain.'],
                    ['flag', 'Moderasi & laporan', 'Laporkan penyalahgunaan & bug, panel admin untuk moderasi dan tindak lanjut.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>

            <h3 class="mt-6 text-sm font-medium text-ink-50">Operasional &amp; teknis</h3>
            <ul class="mt-3 space-y-2 text-sm text-ink-200">
                @foreach ([
                    ['server', 'Infrastruktur', 'Docker + PostgreSQL 17, nginx, worker antrean, scheduler, backup otomatis harian dengan restore.'],
                    ['shield', 'Keamanan', 'Cloudflare Turnstile, rate limit, security headers, PHP/JS yang di-escape ketat, tanpa secret ter-commit.'],
                    ['database', 'Data', 'Primary key UUID terurut, indeks performa, migrasi mudah.'],
                    ['user', 'Panel admin', 'Kelola pengguna, moderasi link, domain, laporan, pengaturan, dokumentasi dev, dan backup.'],
                ] as [$icon, $t, $d])
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span><strong class="text-ink-50">{{ $t }}</strong> — {{ $d }}</span>
                    </li>
                @endforeach
            </ul>
        </article>

        <div class="rounded-card bg-gradient-ice p-8 text-center">
            <h2 class="text-xl font-medium tracking-tightest text-ink-950">Siap mencoba {{ $siteName }}?</h2>
            <p class="mt-1 text-ink-800">Perpendek link pertamamu sekarang — tanpa login.</p>
            <div class="mt-4 flex justify-center gap-3">
                <a href="{{ route('home') }}" class="btn rounded-xl bg-ink-950 px-5 py-2.5 text-ink-50 hover:bg-black">Coba Sekarang</a>
                <a href="{{ route('register') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Daftar Gratis</a>
            </div>
        </div>
    </div>
</section>
@endsection
