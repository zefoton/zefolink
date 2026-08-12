@extends('public._layout', [
    'title' => 'Biolink — Halaman untuk Semua Link Kamu | BeznLink',
    'description' => 'Buat halaman biolink di bezn.me/@username. Semua link kamu dalam satu halaman: sosmed, toko, video, kontak, produk, donasi. Bisa pakai custom domain sendiri.',
])

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="surface-grid pointer-events-none absolute inset-0"
         style="mask-image: radial-gradient(ellipse 60% 50% at 50% 0%, #000 10%, transparent 100%);
                -webkit-mask-image: radial-gradient(ellipse 60% 50% at 50% 0%, #000 10%, transparent 100%);"></div>

    <div class="relative mx-auto max-w-4xl px-4 pb-16 pt-20 text-center sm:pt-24">
        <span class="badge badge-accent">Biolink gratis — satu halaman, semua link</span>

        <h1 class="mx-auto mt-6 max-w-3xl text-4xl font-medium tracking-tightest text-ink-50 sm:text-6xl">
            Lebih dari sekadar daftar link,<br class="hidden sm:block">
            <span class="bg-gradient-ice bg-clip-text text-transparent">website mini kamu sendiri.</span>
        </h1>

        <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-ink-400">
            Sosmed, toko, YouTube, WhatsApp, kontak, produk — semuanya tertata rapi di satu
            halaman <span class="font-mono text-ink-300">{{ \App\Support\SiteSettings::baseHost() }}/@kamu</span>.
        </p>

        <div class="mt-8 flex flex-col items-center justify-center gap-2 sm:flex-row">
            <a href="{{ route('register') }}" class="btn-primary px-5 py-2.5">Buat Biolink Gratis</a>
            <a href="#cara" class="btn-ghost">Cara Kerja</a>
        </div>

        <p class="mt-4 text-xs text-ink-500">Gratis selamanya &middot; Tanpa kartu kredit &middot; Jadi dalam 5 menit</p>
    </div>
</section>

{{-- Stats band --}}
<section class="mx-auto max-w-4xl px-4 pb-16">
    <div class="grid grid-cols-2 gap-6 rounded-card bg-gradient-ice p-8 text-center sm:grid-cols-4">
        @foreach ([['∞', 'Link dalam satu halaman'], ['7+', 'Tipe konten siap pakai'], ['QR', 'Tersedia untuk shortlink'], ['Rp 0', 'Gratis selamanya']] as [$n, $l])
            <div>
                <p class="text-3xl font-medium tracking-tightest text-ink-950">{{ $n }}</p>
                <p class="mt-1 text-xs text-ink-800">{{ $l }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Why bio --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="mx-auto max-w-xl text-center">
        <h2 class="text-title text-ink-50">Semua yang kamu butuhkan untuk tampil profesional</h2>
        <p class="mt-3 text-sm leading-relaxed text-ink-400">
            Halaman biolink {{ $siteName }} memberi kamu segalanya agar terlihat profesional di
            Instagram, TikTok, dan media sosial lainnya — gratis.
        </p>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
        @foreach ([
            ['link', 'Semua link dalam satu tempat', 'Sosmed, toko, YouTube, WhatsApp — semua terorganisir di satu halaman biolink.'],
            ['smartphone', 'Cantik di mobile & desktop', 'Desain menyesuaikan otomatis di setiap layar. Sempurna untuk bio Instagram & TikTok.'],
            ['sun', 'Tema sesuai gaya kamu', 'Pilih tema light/dark, warna latar, font, dan gaya tombol agar cocok dengan brand kamu.'],
            ['chart', 'Analytics bawaan', 'Pantau kunjungan halaman dan klik per link secara real time di dashboard.'],
        ] as [$icon, $t, $d])
            <div class="organic-card">
                <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-input bg-ice-300/12 text-ice-300">
                    <x-icon :name="$icon" class="h-4 w-4" />
                </div>
                <h3 class="text-subhead text-ink-50">{{ $t }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Components --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">Komponen siap pakai</h2>
    <p class="mx-auto mt-3 max-w-xl text-center text-sm leading-relaxed text-ink-400">
        Seret &amp; letakkan, langsung tampil. Tambahkan komponen tanpa perlu menulis kode.
    </p>

    <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-4">
        @foreach ([
            ['link', 'Links'], ['at', 'Sosial Media'], ['video', 'Video'], ['image', 'Galeri Gambar'],
            ['mail', 'Kontak'], ['box', 'Product Showcase'], ['heart', 'Tombol Donasi'], ['plus', 'Dan lainnya'],
        ] as [$icon, $label])
            <div class="organic-card flex items-center gap-3 p-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-chip bg-ink-700 text-ice-300">
                    <x-icon :name="$icon" class="h-4 w-4" />
                </span>
                <span class="text-sm font-medium text-ink-100">{{ $label }}</span>
            </div>
        @endforeach
    </div>
</section>

{{-- 3 steps --}}
<section id="cara" class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">Buat halaman biolink dalam 3 langkah</h2>
    <p class="mx-auto mt-3 max-w-xl text-center text-sm leading-relaxed text-ink-400">
        Tanpa kode, tanpa desainer. Siap dalam 5 menit.
    </p>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach ([
            ['01', 'user-plus', 'Daftar Gratis', 'Buat akun dalam 30 detik. Tanpa kartu kredit, tanpa ribet.'],
            ['02', 'settings', 'Atur Tema & Tambah Link', 'Pilih username, atur tema, dan tambahkan link, video, atau kontak yang kamu mau.'],
            ['03', 'send', 'Bagikan ke Semua', 'Tempel link biolink di bio Instagram atau TikTok, atau bagikan lewat pesan.'],
        ] as [$no, $icon, $t, $d])
            <div class="organic-card relative overflow-hidden">
                <span class="absolute right-4 top-4 text-4xl font-medium tracking-tightest text-ink-700">{{ $no }}</span>
                <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-input bg-ice-300/12 text-ice-300">
                    <x-icon :name="$icon" class="h-4 w-4" />
                </div>
                <h3 class="text-subhead text-ink-50">{{ $t }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Perfect for everyone --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">Cocok untuk semua</h2>
    <p class="mx-auto mt-3 max-w-xl text-center text-sm leading-relaxed text-ink-400">
        Dari content creator sampai pemilik usaha kecil — biolink menyesuaikan kebutuhanmu.
    </p>

    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['camera', 'Content Creator', 'Satu halaman untuk YouTube, TikTok, Instagram, podcast, dan link afiliasi. Setup jauh lebih cepat.'],
            ['box', 'UMKM & Merchant', 'Tampilkan katalog produk, link marketplace, nomor WhatsApp, dan promo dalam satu halaman rapi.'],
            ['sparkles', 'Freelancer & Kreatif', 'Portofolio profesional yang siap dibagikan kapan saja — karya, testimoni, dan cara menghubungimu.'],
            ['users', 'Pelajar & Profesional', 'Personal branding lebih kuat dari CV. Tunjukkan keahlian, portofolio, dan identitas dalam satu link.'],
        ] as [$icon, $t, $d])
            <div class="organic-card">
                <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-input bg-iris-200/12 text-iris-200">
                    <x-icon :name="$icon" class="h-4 w-4" />
                </div>
                <h3 class="text-subhead text-ink-50">{{ $t }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Features checklist --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
        <div>
            <h2 class="text-title text-ink-50">Fitur builder yang benar-benar kamu pakai</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Builder yang sederhana tapi fleksibel — fitur yang kamu butuhkan untuk membuat
                halaman biolink yang profesional.
            </p>
            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    ['drag', 'Urutkan komponen dengan drag &amp; drop'],
                    ['image', 'Galeri gambar &amp; embed video langsung di halaman'],
                    ['sun', 'Tema light/dark, warna, font, dan gaya tombol'],
                    ['chart', 'Analytics klik per item di dashboard'],
                    ['eye', 'Sembunyikan/tampilkan item kapan saja'],
                    ['qr', 'QR code dinamis untuk setiap shortlink kamu'],
                ] as [$icon, $label])
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('register') }}" class="btn-primary mt-8">Coba Gratis</a>
        </div>

        <div class="organic-card">
            <h3 class="text-subhead text-ink-50">Apa itu Bio Link?</h3>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Bio link — atau biolink — adalah satu halaman yang bisa dibagikan dan memuat semua
                link penting kamu dalam satu tempat. Cocok untuk bio Instagram, TikTok, YouTube, atau
                media sosial lainnya. Alih-alih dibatasi satu URL, pengikut kamu bisa mengakses
                semuanya hanya dengan sekali tap.
            </p>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Dengan {{ $siteName }} kamu bisa membuat halaman biolink gratis. Sesuaikan warna
                brand, tambahkan link, embed video, tampilkan produk, dan lainnya — tanpa perlu
                menulis kode.
            </p>
        </div>
    </div>
</section>

{{-- Custom domain --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
        <div>
            <span class="badge badge-accent">Custom Domain</span>
            <h2 class="mt-4 text-title text-ink-50">Biolink tampil di domain sendiri</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Daripada <code class="code">{{ \App\Support\SiteSettings::baseHost() }}/@username</code>,
                biolink kamu bisa tampil langsung di root domain milikmu — misalnya
                <code class="code">https://namakamu.id</code>. Terlihat jauh lebih profesional untuk brand.
            </p>
            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    ['globe', 'Biolink langsung di root domain tanpa /@username'],
                    ['link', 'Shortlink ber-brand memakai domain yang sama'],
                    ['heart', 'Cara mendapatkannya: ajukan request &amp; donasi'],
                ] as [$icon, $label])
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
            <a href="{{ route('domain-requests.create') }}" class="btn-primary mt-8">
                <x-icon name="globe" class="h-4 w-4" /> Ajukan Domain Kustom
            </a>
        </div>
        <div class="organic-card">
            <div class="flex items-center justify-between">
                <h3 class="text-subhead text-ink-50">Contoh hasil</h3>
                <span class="badge bg-ice-300 text-ink-950 text-[10px]">VERIFIED</span>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex items-center gap-3 rounded-input bg-ink-900 p-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip text-ink-400"><x-icon name="user" class="h-3.5 w-3.5" /></span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">https://namakamu.id</p>
                        <p class="text-xs text-ink-500">Biolink tampil langsung di root domain</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-input bg-ink-900 p-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip text-ink-400"><x-icon name="link" class="h-3.5 w-3.5" /></span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">https://namakamu.id/toko</p>
                        <p class="text-xs text-ink-500">Shortlink ber-brand dari domain yang sama</p>
                    </div>
                </div>
            </div>
            <p class="mt-4 text-xs leading-relaxed text-ink-500">
                Custom domain adalah bentuk dukungan ke BeznLink: ajukan request, donasi,
                lalu verifikasi DNS — domain langsung aktif.
            </p>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="mx-auto max-w-3xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">Pertanyaan umum</h2>
    <div class="mt-6 space-y-3">
        @foreach ([
            ['Apakah biolink benar-benar gratis?', 'Ya. Membuat dan menggunakan halaman biolink tidak dipungut biaya, tanpa batas jumlah link.'],
            ['Apakah perlu kartu kredit?', 'Tidak. Cukup daftar dengan nama, username, dan email.'],
            ['Bisakah memakai username sendiri?', 'Bisa. Username kamu menjadi alamat halaman: '. \App\Support\SiteSettings::baseHost() .'/@kamu. Username juga dipakai untuk login.'],
            ['Bagaimana dengan shortlink?', 'Satu akun untuk semua: shortlink dengan analytics, QR code, password, dan kadaluarsa, plus halaman biolink.'],
            ['Bisakah memakai domain sendiri untuk biolink?', 'Bisa. Domain kustom tersedia lewat donasi: ajukan request di halaman Req Domain, lalu verifikasi DNS — biolink kamu tampil langsung di root domain milikmu.'],
        ] as [$q, $a])
            <details class="group rounded-card bg-ink-800 p-4 shadow-hairline transition-colors duration-fast hover:bg-ink-700/40">
                <summary class="cursor-pointer font-semibold text-ink-50 transition-colors duration-fast group-hover:text-ice-300">{{ $q }}</summary>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $a }}</p>
            </details>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="mx-auto max-w-4xl px-4 pb-20">
    <div class="flex flex-col items-center justify-between gap-5 rounded-card bg-ink-800 p-8 text-center shadow-hairline sm:flex-row sm:text-left">
        <div>
            <h2 class="text-heading text-ink-50">Siap membuat halaman biolink kamu?</h2>
            <p class="mt-1.5 text-sm text-ink-400">Gratis selamanya &middot; Tanpa kartu kredit &middot; Siap dalam 5 menit</p>
        </div>
        <a href="{{ route('register') }}" class="btn-primary shrink-0 px-5 py-2.5">Buat Biolink Gratis</a>
    </div>
</section>
@endsection
