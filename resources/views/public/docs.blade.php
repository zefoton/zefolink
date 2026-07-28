@extends('public._layout', ['title' => 'Dokumentasi — BeznLink'])

@php($base = preg_replace('#^https?://#', '', config('shortlink.base_url')))
@php($anonMonths = (int) round(config('shortlink.anonymous_ttl_days') / 30))

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[220px_1fr]">

        {{-- Sidebar TOC --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-gray-400">Daftar Isi</p>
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
                    'faq' => 'FAQ',
                ] as $id => $label)
                    <a href="#{{ $id }}" class="block rounded-lg px-3 py-1.5 text-gray-600 hover:bg-brand-50 hover:text-brand-700 dark:text-gray-300 dark:hover:bg-gray-800">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>

        {{-- Content --}}
        <div class="prose-docs space-y-12">
            <div>
                <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">Dokumentasi</h1>
                <p class="mt-3 text-lg text-gray-500 dark:text-gray-400">
                    Panduan lengkap memakai BeznLink — memperpendek URL, biolink, analytics, custom domain, dan lainnya.
                </p>
            </div>

            <section id="apa-itu">
                <h2 class="text-2xl font-bold">Apa itu BeznLink?</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    BeznLink adalah platform <strong>shortlink</strong> (memperpendek URL) sekaligus <strong>biolink</strong>
                    (satu halaman berisi semua link kamu) dengan <strong>analytics mendalam</strong>. Kamu bisa mengubah
                    URL panjang menjadi ringkas seperti <code class="font-mono text-brand-600">{{ $base }}/promo</code>,
                    lalu memantau setiap klik: perangkat, browser, OS, negara, dan referrer.
                </p>
            </section>

            <section id="tanpa-login">
                <h2 class="text-2xl font-bold">Pakai tanpa login</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Kamu <strong>tidak wajib mendaftar</strong> untuk memperpendek link. Langsung dari
                    <a href="{{ route('home') }}" class="text-brand-600 hover:underline">halaman utama</a>:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-gray-600 dark:text-gray-300">
                    <li>Tempel URL panjang di kolom "Tempel URL panjang di sini".</li>
                    <li>(Opsional) klik <em>+ Custom code</em> untuk memilih kode sendiri, mis. <code class="font-mono">{{ $base }}/tokoku</code>.</li>
                    <li>Klik <strong>Perpendek</strong>. Link + QR code langsung siap disalin.</li>
                </ol>
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-900/20 dark:text-amber-300">
                    <strong>Batasan tanpa login:</strong> kamu hanya bisa mengatur <em>custom code</em>. Link otomatis
                    <strong>kadaluarsa setelah {{ $anonMonths }} bulan</strong>, dan tidak ada password, pengaturan
                    kadaluarsa manual, maupun analytics. Untuk semua itu, cukup
                    <a href="{{ route('register') }}" class="font-semibold underline">daftar gratis</a>.
                </div>
            </section>

            <section id="dengan-akun">
                <h2 class="text-2xl font-bold">Fitur setelah login</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">Dengan akun (gratis), kamu mendapat:</p>
                <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ([
                        ['♾️', 'Link permanen', 'Tidak kadaluarsa otomatis.'],
                        ['🔒', 'Password', 'Kunci link dengan password.'],
                        ['⏰', 'Atur kadaluarsa', 'Tentukan sendiri kapan link mati.'],
                        ['📊', 'Analytics lengkap', 'Klik per hari, perangkat, negara, dsb.'],
                        ['✏️', 'Kelola & edit', 'Ubah, nonaktifkan, hapus kapan saja.'],
                        ['🌟', 'Biolink', 'Halaman {{ $base }}/@kamu ala Linktree.'],
                    ] as [$emoji, $t, $d])
                        <li class="flex gap-3 rounded-lg border border-gray-100 p-3 dark:border-gray-800">
                            <span class="text-xl">{{ $emoji }}</span>
                            <span><strong class="block">{{ $t }}</strong><span class="text-sm text-gray-500 dark:text-gray-400">{{ $d }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section id="shortlink">
                <h2 class="text-2xl font-bold">Membuat shortlink (dashboard)</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-gray-600 dark:text-gray-300">
                    <li>Masuk ke <a href="{{ route('dashboard') }}" class="text-brand-600 hover:underline">Dashboard</a> → <strong>Shortlinks</strong> → <strong>Buat Shortlink</strong>.</li>
                    <li>Isi <strong>URL Tujuan</strong> (wajib).</li>
                    <li>(Opsional) isi <strong>Custom Code</strong> — ketersediaan dicek realtime; jika terpakai, sistem menyarankan alternatif.</li>
                    <li>(Opsional) atur nama/deskripsi, kadaluarsa, password, dan custom domain.</li>
                    <li>Klik <strong>Buat Shortlink</strong>. QR code dibuat otomatis.</li>
                </ol>
            </section>

            <section id="password">
                <h2 class="text-2xl font-bold">Password & kadaluarsa</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    <strong>Password:</strong> pengunjung harus memasukkan password sebelum diarahkan ke tujuan.
                    Isi kolom Password saat membuat/mengedit link; hapus proteksi kapan saja lewat halaman edit.
                </p>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    <strong>Kadaluarsa:</strong> pilih tanggal & jam. Setelah lewat, link menampilkan halaman
                    "link kadaluarsa" alih-alih redirect. Kosongkan agar permanen (khusus pengguna login).
                </p>
            </section>

            <section id="analytics">
                <h2 class="text-2xl font-bold">Analytics</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Tiap klik direkam (IP dianonimkan demi privasi). Lihat total & tren harian, breakdown
                    perangkat/browser/OS/negara/referrer, dan distribusi per jam — semuanya dalam grafik interaktif
                    di menu <strong>Analytics</strong> atau per-link lewat ikon grafik.
                </p>
            </section>

            <section id="biolink">
                <h2 class="text-2xl font-bold">Biolink</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Halaman <code class="font-mono text-brand-600">{{ $base }}/@username</code> berisi banyak link
                    sekaligus — cocok untuk bio Instagram/TikTok. Atur di Dashboard → <strong>Biolink</strong>:
                    tambah link, drag & drop untuk mengurutkan, toggle visibility, pilih tema light/dark, gaya tombol,
                    dan warna/gradient background.
                </p>
            </section>

            <section id="domain">
                <h2 class="text-2xl font-bold">Custom domain</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Pengguna berbayar (paket <strong>Business</strong>) bisa menyajikan link dari domain sendiri, mis.
                    <code class="font-mono">links.brand.com/promo</code>. Langkah:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-gray-600 dark:text-gray-300">
                    <li>Dashboard → <strong>Domain</strong> → masukkan host (mis. <code class="font-mono">links.brand.com</code>).</li>
                    <li>Arahkan DNS domain tersebut (A/CNAME) ke server BeznLink.</li>
                    <li>Tambahkan DNS <strong>TXT</strong> record berisi token verifikasi yang ditampilkan, lalu klik <strong>Verifikasi</strong>.</li>
                    <li>Setelah terverifikasi, pilih domain itu saat membuat/mengedit shortlink.</li>
                </ol>
                <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                    Domain dasar aplikasi diatur admin lewat variabel <code class="font-mono">SHORTLINK_BASE_URL</code> di <code class="font-mono">.env</code>.
                </p>
            </section>

            <section id="qr">
                <h2 class="text-2xl font-bold">QR code</h2>
                <p class="mt-3 text-gray-600 dark:text-gray-300">
                    Setiap shortlink otomatis punya QR code (format SVG, tajam di segala ukuran). Salin dari halaman
                    hasil, atau unduh dari halaman edit link.
                </p>
            </section>

            <section id="faq">
                <h2 class="text-2xl font-bold">FAQ</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['Apakah gratis?', 'Ya. Memperpendek link bisa tanpa akun. Akun gratis menambah link permanen, password, dan analytics.'],
                        ['Berapa lama link anonim bertahan?', $anonMonths.' bulan sejak dibuat. Login untuk link permanen.'],
                        ['Apakah redirect SEO-friendly?', 'Ya, memakai HTTP 301 (permanent redirect).'],
                        ['Bagaimana privasi pengunjung?', 'IP dianonimkan (oktet terakhir dinolkan) sebelum disimpan.'],
                        ['Bisa lapor link berbahaya?', 'Bisa, lewat halaman Laporkan Penyalahgunaan di footer.'],
                    ] as [$q, $a])
                        <details class="rounded-lg border border-gray-100 p-4 dark:border-gray-800">
                            <summary class="cursor-pointer font-semibold">{{ $q }}</summary>
                            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            <div class="rounded-2xl bg-gradient-to-br from-brand-600 to-accent-500 p-8 text-center text-white">
                <h2 class="text-xl font-bold">Siap mencoba?</h2>
                <p class="mt-1 text-white/80">Perpendek link pertamamu sekarang — tanpa login.</p>
                <div class="mt-4 flex justify-center gap-3">
                    <a href="{{ route('home') }}" class="rounded-lg bg-white px-5 py-2.5 font-semibold text-brand-600 hover:bg-white/90">Coba Sekarang</a>
                    <a href="{{ route('register') }}" class="rounded-lg border border-white/40 px-5 py-2.5 font-semibold hover:bg-white/10">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
