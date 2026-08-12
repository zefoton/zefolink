@extends('public._layout', [
    'title' => 'BeznLink — Shortlink & Biolink Minimalis',
    'description' => 'Perpendek URL, buat halaman biolink di /@username, dan pantau setiap klik: perangkat, browser, OS, dan referrer. Bisa pakai custom domain sendiri. Produk Bezn Project.',
])

@push('head')
{{-- Only features the app actually ships are listed here. --}}
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'BeznLink',
    'url' => rtrim(\App\Support\SiteSettings::baseUrl(), '/').'/',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
    'inLanguage' => 'id-ID',
    'publisher' => ['@id' => 'https://beznproject.com/#organization'],
    'featureList' => [
        'Pemendek URL dengan kode kustom',
        'Proteksi kata sandi per tautan',
        'Tanggal kadaluarsa per tautan',
        'QR code otomatis untuk setiap tautan',
        'Analitik klik: perangkat, browser, sistem operasi, dan referrer',
        'Halaman biolink di /@username dengan tema dan pilihan font',
        'Custom domain untuk shortlink dan biolink',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@endpush

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden">
    <div class="surface-grid pointer-events-none absolute inset-0"
         style="mask-image: radial-gradient(ellipse 60% 50% at 50% 0%, #000 10%, transparent 100%);
                -webkit-mask-image: radial-gradient(ellipse 60% 50% at 50% 0%, #000 10%, transparent 100%);"></div>

    <div class="relative mx-auto max-w-4xl px-4 pb-16 pt-20 text-center sm:pt-24">
        <span class="badge badge-accent">Cepat, minimalis, penuh insight</span>

        <h1 class="mx-auto mt-6 max-w-3xl text-4xl font-medium tracking-tightest text-ink-50 sm:text-6xl">
            One short link,<br class="hidden sm:block">
            <span class="bg-gradient-ice bg-clip-text text-transparent">infinite possibilities.</span>
        </h1>

        <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-ink-400">
            {{ $siteName }} memendekkan tautan, membuka halaman biolink, dan melacak setiap klik —
            semuanya gratis, tanpa batas.
        </p>

        {{-- Inline shortener --}}
        <div class="mx-auto mt-10 max-w-2xl text-left">
            <form method="POST" action="{{ route('shorten.store') }}"
                  x-data="codeChecker(@js(route('shorten.check')), {{ $errors->has('short_code') ? 'true' : 'false' }}, @js(old('short_code')))"
                  @submit="if (! canSubmit()) $event.preventDefault()"
                  class="rounded-card bg-ink-800 p-5 shadow-hairline">
                @csrf
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required
                           placeholder="Tempel URL panjang di sini…"
                           class="input flex-1 font-mono">
                    <button type="submit" class="btn-primary whitespace-nowrap px-5 py-2.5">
                        <x-icon name="link" class="h-4 w-4" />
                        Perpendek
                    </button>
                </div>
                <x-input-error :messages="$errors->get('original_url')" />

                <div class="mt-3">
                    <button type="button" @click="open = !open" class="text-sm font-medium text-ink-300 transition-colors duration-fast hover:text-ink-50">
                        <span x-show="!open">+ Custom code (opsional)</span>
                        <span x-show="open" x-cloak>− Sembunyikan custom code</span>
                    </button>
                    <div x-show="open" x-cloak class="mt-2">
                        <div class="flex items-stretch">
                            <span class="inline-flex items-center rounded-l-input bg-ink-700 px-3 font-mono text-sm text-ink-300">{{ \App\Support\SiteSettings::baseHost() }}/</span>
                            <input type="text" name="short_code" x-model="code" @input.debounce.400ms="check()"
                                   placeholder="datajanuari" class="input rounded-l-none font-mono">
                        </div>
                        <p class="mt-1.5 text-xs" x-show="status" x-cloak>
                            <span x-show="status === 'checking'" class="text-ink-400">Mengecek ketersediaan…</span>
                            <span x-show="status === 'available'" class="font-medium text-emerald-300">Tersedia — kode ini bisa dipakai.</span>
                            <span x-show="status === 'unavailable'" class="text-red-300" x-text="message"></span>
                        </p>
                        <p class="mt-1.5 text-xs text-ink-400" x-show="suggestions.length" x-cloak>
                            Coba:
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="code = s; check()"
                                        class="ml-1 rounded-chip bg-ink-700 px-1.5 font-mono text-ice-300 transition-colors duration-fast hover:bg-ink-600"
                                        x-text="s"></button>
                            </template>
                        </p>
                    </div>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                <div class="mt-4">
                    <x-turnstile />
                    <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
                </div>

                <p class="mt-3 text-xs leading-relaxed text-ink-400">
                    @auth
                        Kamu login — link akan tersimpan di dashboard tanpa batas waktu.
                    @else
                        Tanpa login kamu hanya bisa atur custom code, dan link berlaku {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan.
                        <a href="{{ route('register') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">Daftar gratis</a> untuk password, kadaluarsa &amp; analytics.
                    @endauth
                </p>
            </form>
        </div>

        <div class="mt-6 flex flex-col items-center justify-center gap-2 sm:flex-row">
            <a href="{{ route('register') }}" class="btn-primary">Mulai Gratis</a>
            <a href="{{ route('pricing') }}" class="btn-ghost">Lihat Harga</a>
            <a href="{{ route('docs') }}" class="btn-ghost">Dokumentasi</a>
        </div>
    </div>
</section>

{{-- Intro --}}
<section class="mx-auto max-w-2xl px-4 py-12 text-center">
    <p class="text-base leading-relaxed text-ink-400">
        A short link is a powerful marketing tool when you use it carefully. It is not just a link
        but a medium between your customer and their destination. A short link allows you to collect
        so much data about your customers and their behaviors.
    </p>
</section>

{{-- Core features --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach ([
            ['link', 'Link Management', 'Kelola semua shortlink dalam satu tempat. Pilih kode sendiri, tambahkan password, atur masa kadaluarsa, dan perbaiki tautan kapan saja.'],
            ['chart', 'In-Depth Analytics', 'Lacak setiap klik: perangkat, browser, OS, negara asal, referrer, dan tren harian dalam grafik yang mudah dibaca. IP pengunjung dianonimkan sebelum disimpan.'],
            ['user', 'Beautiful Profiles', 'Halaman biolink di '.\App\Support\SiteSettings::baseHost().'/@kamu dengan banyak link, drag & drop, tema, dan avatar.'],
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

{{-- Stats band — the one gradient brand moment --}}
<section class="mx-auto max-w-4xl px-4 pb-16">
    <div class="grid grid-cols-2 gap-6 rounded-card bg-gradient-ice p-8 text-center sm:grid-cols-4">
        @foreach ([['301', 'Redirect SEO-friendly'], ['∞', 'Klik dilacak'], ['QR', 'Otomatis per link'], ['Rp 0', 'Gratis selamanya']] as [$n, $l])
            <div>
                <p class="text-3xl font-medium tracking-tightest text-ink-950">{{ $n }}</p>
                <p class="mt-1 text-xs text-ink-800">{{ $l }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Perfect for sales & marketing --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
        <div>
            <h2 class="text-title text-ink-50">Perfect for sales &amp; marketing</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Memahami pengguna dan pelanggan kamu membantu meningkatkan konversi. Sistem kami
                melacak hampir semuanya — jumlah klik, negara, atau referrer — semua datanya ada
                untuk kamu analisis di dashboard.
            </p>
            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    ['trending-up', 'Total klik dan klik harian, termasuk perubahan tren 14 hari'],
                    ['globe', 'Negara asal pengunjung (tanpa kota, tanpa titik lokasi)'],
                    ['external', 'Referrer — tahu dari mana pengunjung datang'],
                    ['smartphone', 'Perangkat, browser, dan sistem operasi pengunjung'],
                ] as [$icon, $label])
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="organic-card">
            <div class="flex items-center justify-between">
                <h3 class="text-subhead text-ink-50">Yang bisa kamu lihat</h3>
                <span class="badge badge-accent">Analytics</span>
            </div>
            <ul class="mt-4 space-y-2">
                @foreach ([
                    ['chart', 'Grafik tren klik 14 hari'],
                    ['globe', 'Persebaran klik per negara'],
                    ['external', 'Sumber referrer pengunjung'],
                    ['smartphone', 'Rincian perangkat, browser & OS'],
                ] as [$icon, $label])
                    <li class="flex items-center gap-3 rounded-input bg-ink-900 p-3">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip text-ink-400">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        <span class="text-sm text-ink-300">{{ $label }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-4 text-xs text-ink-500">Semua angka diambil dari klik asli pada akun kamu.</p>
        </div>
    </div>
</section>

{{-- Powerful tools that work --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">Powerful tools that work</h2>
    <p class="mx-auto mt-3 max-w-xl text-center text-sm leading-relaxed text-ink-400">
        Berbagai alat untuk memahami perilaku pengunjung dan menghadirkan pengalaman yang lebih baik.
    </p>
    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach ([
            ['zap', 'Redirection Tools', 'Redirect 301 yang SEO-friendly, halaman splash 3 detik sebelum membuka tujuan, dan kode unik untuk setiap tautan.'],
            ['shield', 'Privacy Control', 'IP pengunjung dianonimkan sebelum disimpan. Link rahasia bisa dipassword agar hanya yang punya akses yang membuka.'],
            ['chart', 'Powerful Dashboard', 'Semua analytics, shortlink, dan biolink dalam satu dashboard yang ringan dan cepat.'],
        ] as [$icon, $t, $d])
            <div class="organic-card">
                <div class="mb-4 flex h-9 w-9 items-center justify-center rounded-input bg-ink-700 text-ink-200">
                    <x-icon :name="$icon" class="h-4 w-4" />
                </div>
                <h3 class="text-subhead text-ink-50">{{ $t }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- More features than asked for --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-title text-ink-50">More features than asked for</h2>
    <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach ([
            ['user', 'Custom Landing Page', 'Promosikan produk atau layanan dengan halaman biolink khusus — drag & drop link, atur tema, dan gunakan untuk kampanye kamu.'],
            ['qr', 'QR Codes', 'QR code otomatis dan dinamis untuk setiap shortlink. Cocok untuk cetakan, kemasan, dan kampanye offline.'],
            ['lock', 'Password & Kadaluarsa', 'Lindungi tautan dengan password atau batasi masa berlaku — kontrol penuh atas siapa yang bisa membukanya.'],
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

{{-- Custom domain --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
        <div>
            <span class="badge badge-accent">Custom Domain</span>
            <h2 class="mt-4 text-title text-ink-50">Shortlink &amp; biolink pakai domain sendiri</h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Bawa brand kamu sampai ke tautannya. Gunakan domain milikmu seperti
                <code class="code">links.brand.com</code> untuk shortlink — atau langsung tampilkan halaman
                biolink kamu di root domain tanpa perlu <code class="code">/@username</code>.
            </p>
            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    ['globe', 'Tautan ber-domain sendiri, bukan cuma di domain utama'],
                    ['link', 'Shortlink dengan brand yang konsisten di setiap kampanye'],
                    ['user', 'Biolink tampil langsung di domain milikmu'],
                ] as [$icon, $label])
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                            <x-icon :name="$icon" class="h-3.5 w-3.5" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="organic-card">
            <div class="flex items-center justify-between">
                <h3 class="text-subhead text-ink-50">Contoh hasil</h3>
                <span class="badge bg-ice-300 text-ink-950 text-[10px]">VERIFIED</span>
            </div>
            <div class="mt-4 space-y-2">
                <div class="flex items-center gap-3 rounded-input bg-ink-900 p-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip text-ink-400"><x-icon name="link" class="h-3.5 w-3.5" /></span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">https://links.brand.com/kampanye</p>
                        <p class="text-xs text-ink-500">Shortlink ber-domain sendiri</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-input bg-ink-900 p-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip text-ink-400"><x-icon name="user" class="h-3.5 w-3.5" /></span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">https://links.brand.com</p>
                        <p class="text-xs text-ink-500">Biolink tampil langsung di root domain</p>
                    </div>
                </div>
            </div>
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('domain-requests.create') }}" class="btn-primary">
                    <x-icon name="globe" class="h-4 w-4" /> Ajukan Domain
                </a>
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="btn-accent">
                    <x-icon name="heart" class="h-4 w-4" /> Donasi &amp; Aktifkan
                </a>
                <a href="{{ route('contact') }}" class="btn-ghost">
                    <x-icon name="mail" class="h-4 w-4" /> Hubungi admin
                </a>
            </div>
            <p class="mt-4 text-xs leading-relaxed text-ink-500">
                Custom domain adalah bentuk dukungan ke BeznLink. Ajukan request, lakukan donasi, lalu
                verifikasi DNS — setelah terverifikasi, domain langsung bisa dipakai untuk shortlink &amp; biolink.
            </p>
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="mx-auto max-w-4xl px-4 pb-20">
    <div class="flex flex-col items-center justify-between gap-5 rounded-card bg-ink-800 p-8 text-center shadow-hairline sm:flex-row sm:text-left">
        <div>
            <h2 class="text-heading text-ink-50">Siap mencoba?</h2>
            <p class="mt-1.5 text-sm text-ink-400">Gratis selamanya. Daftar dalam satu menit.</p>
        </div>
        <a href="{{ route('register') }}" class="btn-primary shrink-0 px-5 py-2.5">Daftar Gratis</a>
    </div>
</section>
@endsection
