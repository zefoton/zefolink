@extends('public._layout', [
    'title' => 'Dokumentasi — BeznLink',
    'description' => 'Panduan BeznLink: membuat shortlink, kode kustom, proteksi password, tanggal kadaluarsa, QR code, halaman biolink, analitik klik, dan cara menghubungkan custom domain lewat DNS.',
])

@php($base = \App\Support\SiteSettings::baseHost())
@php($anonMonths = \App\Support\SiteSettings::anonymousTtlMonths())

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[220px_1fr]">

        {{-- Sidebar TOC --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <p class="mb-2 text-[11px] font-medium uppercase tracking-wider text-ink-500">Daftar Isi</p>
            <nav class="space-y-0.5 text-sm">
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
                    <a href="#{{ $id }}" class="block rounded-input px-3 py-1.5 text-ink-300 transition-colors duration-fast hover:bg-ink-700/50 hover:text-ink-50">{{ $label }}</a>
                @endforeach
            </nav>
        </aside>

        {{-- Content --}}
        <div class="space-y-12">
            <div>
                <h1 class="text-3xl font-medium tracking-tightest text-ink-50 sm:text-4xl">Dokumentasi</h1>
                <p class="mt-3 text-lg text-ink-300">
                    Panduan lengkap memakai BeznLink — memperpendek URL, biolink, analytics, custom domain, dan lainnya.
                </p>
            </div>

            <section id="apa-itu">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Apa itu BeznLink?</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    BeznLink adalah platform <strong>shortlink</strong> (memperpendek URL) sekaligus <strong>biolink</strong>
                    (satu halaman berisi semua link kamu) dengan <strong>analytics mendalam</strong>. Kamu bisa mengubah
                    URL panjang menjadi ringkas seperti <code class="code">{{ $base }}/promo</code>,
                    lalu memantau setiap klik: perangkat, browser, OS, negara, dan referrer.
                </p>
            </section>

            <section id="tanpa-login">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Pakai tanpa login</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Kamu <strong>tidak wajib mendaftar</strong> untuk memperpendek link. Langsung dari
                    <a href="{{ route('home') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">halaman utama</a>:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 leading-relaxed text-ink-200">
                    <li>Tempel URL panjang di kolom "Tempel URL panjang di sini".</li>
                    <li>(Opsional) klik <em>+ Custom code</em> untuk memilih kode sendiri, mis. <code class="code">{{ $base }}/tokoku</code>.</li>
                    <li>Klik <strong>Perpendek</strong>. Link + QR code langsung siap disalin.</li>
                </ol>
                <div class="mt-4 rounded-card bg-amber-500/5 p-4 text-sm leading-relaxed text-amber-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
                    <strong>Batasan tanpa login:</strong> kamu hanya bisa mengatur <em>custom code</em>. Link otomatis
                    <strong>kadaluarsa setelah {{ $anonMonths }} bulan</strong>, dan tidak ada password, pengaturan
                    kadaluarsa manual, maupun analytics. Untuk semua itu, cukup
                    <a href="{{ route('register') }}" class="font-semibold text-amber-300 underline decoration-amber-300/30 underline-offset-4">daftar gratis</a>.
                </div>
            </section>

            <section id="dengan-akun">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Fitur setelah login</h2>
                <p class="mt-3 leading-relaxed text-ink-200">Dengan akun (gratis), kamu mendapat:</p>
                <ul class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                    @foreach ([
                        ['infinity', 'Link permanen', 'Tidak kadaluarsa otomatis.'],
                        ['lock', 'Password', 'Kunci link dengan password.'],
                        ['clock', 'Atur kadaluarsa', 'Tentukan sendiri kapan link mati.'],
                        ['chart', 'Analytics lengkap', 'Klik per hari, perangkat, negara, dsb.'],
                        ['edit', 'Kelola & edit', 'Ubah, nonaktifkan, hapus kapan saja.'],
                        ['star', 'Biolink', 'Halaman {{ $base }}/@kamu ala Linktree.'],
                    ] as [$icon, $t, $d])
                        <li class="flex gap-3 rounded-input bg-ink-800 p-3 shadow-hairline transition-colors duration-fast hover:bg-ink-700/40">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                                <x-icon :name="$icon" class="h-4 w-4" />
                            </span>
                            <span><strong class="block text-ink-50">{{ $t }}</strong><span class="text-sm text-ink-400">{{ $d }}</span></span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section id="shortlink">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Membuat shortlink (dashboard)</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 leading-relaxed text-ink-200">
                    <li>Masuk ke <a href="{{ route('dashboard') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">Dashboard</a> → <strong class="text-ink-50">Shortlinks</strong> → <strong class="text-ink-50">Buat Shortlink</strong>.</li>
                    <li>Isi <strong class="text-ink-50">URL Tujuan</strong> (wajib).</li>
                    <li>(Opsional) isi <strong class="text-ink-50">Custom Code</strong> — ketersediaan dicek realtime; jika terpakai, sistem menyarankan alternatif.</li>
                    <li>(Opsional) atur nama/deskripsi, kadaluarsa, password, dan custom domain.</li>
                    <li>Klik <strong class="text-ink-50">Buat Shortlink</strong>. QR code dibuat otomatis.</li>
                </ol>
            </section>

            <section id="password">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Password & kadaluarsa</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    <strong class="text-ink-50">Password:</strong> pengunjung harus memasukkan password sebelum diarahkan ke tujuan.
                    Isi kolom Password saat membuat/mengedit link; hapus proteksi kapan saja lewat halaman edit.
                </p>
                <p class="mt-3 leading-relaxed text-ink-200">
                    <strong class="text-ink-50">Kadaluarsa:</strong> pilih tanggal & jam. Setelah lewat, link menampilkan halaman
                    "link kadaluarsa" alih-alih redirect. Kosongkan agar permanen (khusus pengguna login).
                </p>
            </section>

            <section id="analytics">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Analytics</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Tiap klik direkam (IP dianonimkan demi privasi). Lihat total & tren harian, breakdown
                    perangkat/browser/OS/negara/referrer, dan distribusi per jam — semuanya dalam grafik interaktif
                    di menu <strong class="text-ink-50">Analytics</strong> atau per-link lewat ikon grafik.
                </p>
            </section>

            <section id="biolink">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Biolink</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Halaman <code class="code">{{ $base }}/@username</code> berisi banyak link
                    sekaligus — cocok untuk bio Instagram/TikTok. Atur di Dashboard → <strong class="text-ink-50">Biolink</strong>:
                    tambah link, drag & drop untuk mengurutkan, toggle visibility, pilih tema gelap, gaya tombol,
                    dan warna/gradient background.
                </p>
            </section>

            <section id="domain">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Domain</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Saat membuat shortlink di dashboard, kamu bisa memilih domain yang disediakan
                    (mis. <code class="code">{{ $base }}</code> atau domain lain
                    yang dikonfigurasi tim {{ $siteName }}). Pilih di dropdown <strong class="text-ink-50">Domain</strong>
                    saat membuat/mengedit link.
                </p>
                <p class="mt-3 leading-relaxed text-ink-200">
                    <strong class="text-ink-50">Custom domain milik sendiri</strong>
                    (mis. <code class="code">links.brand.com</code>) dapat dihubungkan
                    ke akunmu untuk rencana yang mendukung custom domain — hubungi
                    <a href="{{ route('contact') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">tim kami</a>
                    untuk informasi lebih lanjut.
                </p>
            </section>

            <section id="qr">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">QR code</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Setiap shortlink otomatis punya QR code (format SVG, tajam di segala ukuran). Salin dari halaman
                    hasil, atau unduh dari halaman edit link.
                </p>
            </section>

            <section id="bantuan">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">Bantuan &amp; lupa password</h2>
                <p class="mt-3 leading-relaxed text-ink-200">
                    Fitur reset password otomatis sengaja tidak disediakan. Jika kamu lupa password, ikuti langkah berikut:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 leading-relaxed text-ink-200">
                    <li>
                        Hubungi admin melalui
                        <a href="{{ route('contact') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">halaman kontak</a>
                        atau email
                        <code class="code">support@beznproject.com</code>.
                    </li>
                    <li>Sebutkan <strong class="text-ink-50">email</strong> (dan kalau bisa username) akun kamu.</li>
                    <li>Admin akan <strong class="text-ink-50">mereset password</strong> dan mengirimkan <strong class="text-ink-50">password baru</strong> kepadamu.</li>
                    <li>Masuk dengan email + password baru tersebut.</li>
                    <li>Setelah masuk, segera <strong class="text-ink-50">ganti password</strong> lewat
                        <strong class="text-ink-50">Dashboard → Profil → Ubah Password</strong>.</li>
                </ol>
                <div class="mt-4 rounded-card bg-amber-500/5 p-4 text-sm leading-relaxed text-amber-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
                    <strong>Kapan saja kamu bisa ganti password sendiri</strong> setelah login — tidak perlu menunggu bantuan admin.
                </div>
            </section>

            <section id="faq">
                <h2 class="text-2xl font-medium tracking-tightest text-ink-50">FAQ</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['Berapa lama link anonim bertahan?', $anonMonths.' bulan sejak dibuat. Login untuk link permanen.'],
                        ['Lupa password, bagaimana?', 'Reset otomatis tidak disediakan. Hubungi admin lewat halaman kontak, password baru akan diberikan. Baca bagian Bantuan di atas.'],
                        ['Kenapa saya diarahkan lewat halaman splash?', 'Demi transparansi: kamu melihat tujuan link selama 3 detik sebelum dialihkan otomatis.'],
                        ['Bagaimana privasi pengunjung?', 'IP dianonimkan (oktet terakhir dinolkan) sebelum disimpan.'],
                        ['Bisa lapor link berbahaya?', 'Bisa, lewat halaman Laporkan Penyalahgunaan di footer.'],
                    ] as [$q, $a])
                        <details class="group rounded-card bg-ink-800 p-4 shadow-hairline transition-colors duration-fast hover:bg-ink-700/40">
                            <summary class="cursor-pointer font-semibold text-ink-50 transition-colors duration-fast group-hover:text-ice-300">{{ $q }}</summary>
                            <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            <div class="rounded-card bg-gradient-ice p-8 text-center">
                <h2 class="text-xl font-medium tracking-tightest text-ink-950">Siap mencoba?</h2>
                <p class="mt-1 text-ink-800">Perpendek link pertamamu sekarang — tanpa login.</p>
                <div class="mt-4 flex justify-center gap-3">
                    <a href="{{ route('home') }}" class="btn rounded-xl bg-ink-950 px-5 py-2.5 text-ink-50 hover:bg-black">Coba Sekarang</a>
                    <a href="{{ route('register') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Daftar Gratis</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
