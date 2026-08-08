@extends('public._layout', ['title' => 'Dokumentasi — BeznLink'])

@php($base = \App\Support\SiteSettings::baseHost())
@php($anonMonths = \App\Support\SiteSettings::anonymousTtlMonths())

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[220px_1fr]">

        {{-- Sidebar TOC --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-nature-400">Daftar Isi</p>
            <nav class="space-y-1 text-sm">
                @foreach ([
                    'apa-itu' => 'Apa itu BeznLink',
                    'tanpa-login' => 'Pakai tanpa login',
                    'dengan-akun' => 'Fitur setelah login',
                    'shortlink' => 'Membuat shortlink',
                    'password' => 'Password & kadaluarsa',
                    'analytics' => 'Analytics',
                    'biolink' => 'Biolink',
                    'domain' => 'Custom domain',
                    'qr' => 'QR code',
                    'bantuan' => 'Bantuan & lupa password',
                    'faq' => 'FAQ',
                ] as $id => $label)
                    <a href="#{{ $id }}" class="block rounded-lg px-3 py-1.5 text-nature-600 hover:bg-nature-50 hover:text-nature-800 dark:text-bio-200 dark:hover:bg-gray-800 transition-colors">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>

        {{-- Content --}}
        <div class="space-y-12">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Dokumentasi</h1>
                <p class="mt-3 text-lg text-nature-600 dark:text-bio-200">
                    Panduan lengkap memakai BeznLink — memperpendek URL, biolink, analytics, custom domain, dan lainnya.
                </p>
            </div>

            <section id="apa-itu">
                <h2 class="text-2xl font-bold">Apa itu BeznLink?</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    BeznLink adalah platform <strong>shortlink</strong> (memperpendek URL) sekaligus <strong>biolink</strong>
                    (satu halaman berisi semua link kamu) dengan <strong>analytics mendalam</strong>. Kamu bisa mengubah
                    URL panjang menjadi ringkas seperti <code class="font-mono text-nature-600">{{ $base }}/promo</code>,
                    lalu memantau setiap klik: perangkat, browser, OS, negara, dan referrer.
                </p>
            </section>

            <section id="tanpa-login">
                <h2 class="text-2xl font-bold">Pakai tanpa login</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Kamu <strong>tidak wajib mendaftar</strong> untuk memperpendek link. Langsung dari
                    <a href="{{ route('home') }}" class="text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-white font-medium transition-colors">halaman utama</a>:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-nature-700 dark:text-bio-100">
                    <li>Tempel URL panjang di kolom "Tempel URL panjang di sini".</li>
                    <li>(Opsional) klik <em>+ Custom code</em> untuk memilih kode sendiri, mis. <code class="font-mono">{{ $base }}/tokoku</code>.</li>
                    <li>Klik <strong>Perpendek</strong>. Link + QR code langsung siap disalin.</li>
                </ol>
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/80 p-4 text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-900/20 dark:text-amber-300 backdrop-blur-sm">
                    <strong>Batasan tanpa login:</strong> kamu hanya bisa mengatur <em>custom code</em>. Link otomatis
                    <strong>kadaluarsa setelah {{ $anonMonths }} bulan</strong>, dan tidak ada password, pengaturan
                    kadaluarsa manual, maupun analytics. Untuk semua itu, cukup
                    <a href="{{ route('register') }}" class="font-semibold underline underline-offset-4 decoration-amber-300 hover:decoration-amber-500">daftar gratis</a>.
                </div>
            </section>

            <section id="dengan-akun">
                <h2 class="text-2xl font-bold">Fitur setelah login</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">Dengan akun (gratis), kamu mendapat:</p>
                <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ([
                        ['infinity', 'Link permanen', 'Tidak kadaluarsa otomatis.'],
                        ['lock', 'Password', 'Kunci link dengan password.'],
                        ['clock', 'Atur kadaluarsa', 'Tentukan sendiri kapan link mati.'],
                        ['chart', 'Analytics lengkap', 'Klik per hari, perangkat, negara, dsb.'],
                        ['edit', 'Kelola & edit', 'Ubah, nonaktifkan, hapus kapan saja.'],
                        ['star', 'Biolink', 'Halaman {{ $base }}/@kamu ala Linktree.'],
                    ] as [$icon, $t, $d])
                        <li class="flex gap-3 rounded-lg border border-nature-200/50 bg-white/60 p-3 dark:border-gray-800 dark:bg-gray-800/60 backdrop-blur-sm transition-all duration-300 hover:shadow-nature hover:scale-[1.01]">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-nature-100 dark:bg-gray-700 text-nature-600 dark:text-bio-300">
                                <x-icon :name="$icon" class="h-4 w-4" />
                            </span>
                            <span><strong class="block">{{ $t }}</strong><span class="text-sm text-nature-600 dark:text-bio-300">{{ $d }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section id="shortlink">
                <h2 class="text-2xl font-bold">Membuat shortlink (dashboard)</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-nature-700 dark:text-bio-100">
                    <li>Masuk ke <a href="{{ route('dashboard') }}" class="text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-white font-medium transition-colors">Dashboard</a> → <strong class="text-nature-800 dark:text-bio-100">Shortlinks</strong> → <strong class="text-nature-800 dark:text-bio-100">Buat Shortlink</strong>.</li>
                    <li>Isi <strong class="text-nature-800 dark:text-bio-100">URL Tujuan</strong> (wajib).</li>
                    <li>(Opsional) isi <strong class="text-nature-800 dark:text-bio-100">Custom Code</strong> — ketersediaan dicek realtime; jika terpakai, sistem menyarankan alternatif.</li>
                    <li>(Opsional) atur nama/deskripsi, kadaluarsa, password, dan custom domain.</li>
                    <li>Klik <strong class="text-nature-800 dark:text-bio-100">Buat Shortlink</strong>. QR code dibuat otomatis.</li>
                </ol>
            </section>

            <section id="password">
                <h2 class="text-2xl font-bold">Password & kadaluarsa</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    <strong class="text-nature-800 dark:text-bio-100">Password:</strong> pengunjung harus memasukkan password sebelum diarahkan ke tujuan.
                    Isi kolom Password saat membuat/mengedit link; hapus proteksi kapan saja lewat halaman edit.
                </p>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    <strong class="text-nature-800 dark:text-bio-100">Kadaluarsa:</strong> pilih tanggal & jam. Setelah lewat, link menampilkan halaman
                    "link kadaluarsa" alih-alih redirect. Kosongkan agar permanen (khusus pengguna login).
                </p>
            </section>

            <section id="analytics">
                <h2 class="text-2xl font-bold">Analytics</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Tiap klik direkam (IP dianonimkan demi privasi). Lihat total & tren harian, breakdown
                    perangkat/browser/OS/negara/referrer, dan distribusi per jam — semuanya dalam grafik interaktif
                    di menu <strong class="text-nature-800 dark:text-bio-100">Analytics</strong> atau per-link lewat ikon grafik.
                </p>
            </section>

            <section id="biolink">
                <h2 class="text-2xl font-bold">Biolink</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Halaman <code class="font-mono text-nature-600">{{ $base }}/@username</code> berisi banyak link
                    sekaligus — cocok untuk bio Instagram/TikTok. Atur di Dashboard → <strong class="text-nature-800 dark:text-bio-100">Biolink</strong>:
                    tambah link, drag & drop untuk mengurutkan, toggle visibility, pilih tema gelap, gaya tombol,
                    dan warna/gradient background.
                </p>
            </section>

            <section id="domain">
                <h2 class="text-2xl font-bold">Domain</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Saat membuat shortlink di dashboard, kamu bisa memilih domain yang disediakan
                    (mis. <code class="font-mono text-nature-600">{{ $base }}</code> atau domain lain
                    yang dikonfigurasi tim {{ $siteName }}). Pilih di dropdown <strong class="text-nature-800 dark:text-bio-100">Domain</strong>
                    saat membuat/mengedit link.
                </p>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    <strong class="text-nature-800 dark:text-bio-100">Custom domain milik sendiri</strong>
                    (mis. <code class="font-mono text-nature-600">links.brand.com</code>) dapat dihubungkan
                    ke akunmu untuk rencana yang mendukung custom domain — hubungi
                    <a href="{{ route('contact') }}" class="text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-white font-medium transition-colors">tim kami</a>
                    untuk informasi lebih lanjut.
                </p>
            </section>

            <section id="qr">
                <h2 class="text-2xl font-bold">QR code</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Setiap shortlink otomatis punya QR code (format SVG, tajam di segala ukuran). Salin dari halaman
                    hasil, atau unduh dari halaman edit link.
                </p>
            </section>

            <section id="bantuan">
                <h2 class="text-2xl font-bold">Bantuan &amp; lupa password</h2>
                <p class="mt-3 text-nature-700 dark:text-bio-100">
                    Fitur reset password otomatis sengaja tidak disediakan. Jika kamu lupa password, ikuti langkah berikut:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-nature-700 dark:text-bio-100">
                    <li>
                        Hubungi admin melalui
                        <a href="{{ route('contact') }}" class="text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-white font-medium transition-colors">halaman kontak</a>
                        atau email
                        <code class="font-mono text-nature-600">support@beznproject.com</code>.
                    </li>
                    <li>Sebutkan <strong class="text-nature-800 dark:text-bio-100">email</strong> (dan kalau bisa username) akun kamu.</li>
                    <li>Admin akan <strong class="text-nature-800 dark:text-bio-100">mereset password</strong> dan mengirimkan <strong class="text-nature-800 dark:text-bio-100">password baru</strong> kepadamu.</li>
                    <li>Masuk dengan email + password baru tersebut.</li>
                    <li>Setelah masuk, segera <strong class="text-nature-800 dark:text-bio-100">ganti password</strong> lewat
                        <strong class="text-nature-800 dark:text-bio-100">Dashboard → Profil → Ubah Password</strong>.</li>
                </ol>
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50/80 p-4 text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-900/20 dark:text-amber-300 backdrop-blur-sm">
                    <strong>Kapan saja kamu bisa ganti password sendiri</strong> setelah login — tidak perlu menunggu bantuan admin.
                </div>
            </section>

            <section id="faq">
                <h2 class="text-2xl font-bold">FAQ</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['Berapa lama link anonim bertahan?', $anonMonths.' bulan sejak dibuat. Login untuk link permanen.'],
                        ['Lupa password, bagaimana?', 'Reset otomatis tidak disediakan. Hubungi admin lewat halaman kontak, password baru akan diberikan. Baca bagian Bantuan di atas.'],
                        ['Kenapa saya diarahkan lewat halaman splash?', 'Demi transparansi: kamu melihat tujuan link selama 3 detik sebelum dialihkan otomatis.'],
                        ['Bagaimana privasi pengunjung?', 'IP dianonimkan (oktet terakhir dinolkan) sebelum disimpan.'],
                        ['Bisa lapor link berbahaya?', 'Bisa, lewat halaman Laporkan Penyalahgunaan di footer.'],
                    ] as [$q, $a])
                        <details class="rounded-lg border border-nature-200/60 bg-white/60 p-4 dark:border-gray-800 dark:bg-gray-800/60 backdrop-blur-sm transition-all duration-300 hover:shadow-nature group">
                            <summary class="cursor-pointer font-semibold text-nature-800 dark:text-bio-100 group-hover:text-nature-900 dark:group-hover:text-white transition-colors">{{ $q }}</summary>
                            <p class="mt-2 text-sm text-nature-600 dark:text-bio-300">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            <div class="rounded-2xl bg-gradient-to-br from-nature-600 to-bio-700 p-8 text-center text-white shadow-nature-lg">
                <h2 class="text-xl font-bold">Siap mencoba?</h2>
                <p class="mt-1 text-white/80">Perpendek link pertamamu sekarang — tanpa login.</p>
                <div class="mt-4 flex justify-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-xl bg-white px-5 py-2.5 font-semibold text-nature-700 hover:bg-white/90 transition-colors">Coba Sekarang</a>
                    <a href="{{ route('register') }}" class="rounded-xl border border-white/40 px-5 py-2.5 font-semibold hover:bg-white/10 transition-colors">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection