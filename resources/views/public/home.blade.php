@extends('public._layout', ['title' => 'BeznLink — Shortlink & Biolink Minimalis'])

@section('content')
{{-- Hero --}}
<section class="relative overflow-hidden bg-gray-900">
    <div class="absolute inset-0 -z-10 bg-nature-gradient opacity-10"></div>
    <div class="absolute inset-0 -z-10 bg-leaf-pattern opacity-10"></div>
    <div class="pointer-events-none absolute -left-20 -top-20 h-80 w-80 animate-blob-morph bg-gradient-to-br from-morph-500/20 to-brand-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 -right-20 h-80 w-80 animate-blob-morph bg-gradient-to-tr from-brand-500/20 to-morph-500/20 blur-3xl" style="animation-delay: -5s;"></div>

    <div class="mx-auto max-w-4xl px-4 py-20 text-center sm:py-24">
        <span class="inline-flex items-center rounded-full bg-gray-800/80 px-3 py-1 text-xs font-semibold text-morph-300 backdrop-blur-sm border border-morph-700/50 animate-fade-up">
            <svg class="mr-1.5 h-3.5 w-3.5 text-morph-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z"/>
            </svg>
            Cepat, minimalis, penuh insight
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-5xl text-shadow-nature animate-fade-up" style="animation-delay: 0.2s;">
            <span class="text-gray-100">One short link, </span><span class="text-gradient-morph">infinite possibilities.</span>
        </h1>
        <p class="mx-auto mt-4 max-w-2xl text-sm text-gray-400 animate-fade-up sm:text-base" style="animation-delay: 0.3s;">
            {{ $siteName }} memendekkan tautan, membuka halaman biolink, dan melacak setiap klik —
            semuanya gratis, tanpa batas.
        </p>

        {{-- Inline shortener --}}
        <div class="mx-auto mt-8 max-w-2xl text-left animate-fade-up" style="animation-delay: 0.6s;">
            <form method="POST" action="{{ route('shorten.store') }}"
                  x-data="codeChecker(@js(route('shorten.check')), {{ $errors->has('short_code') ? 'true' : 'false' }}, @js(old('short_code')))"
                  @submit="if (! canSubmit()) $event.preventDefault()"
                  class="organic-card ring-2 ring-morph-500 shadow-morph-lg">
                @csrf
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required
                           placeholder="Tempel URL panjang di sini…"
                           class="input flex-1 font-mono bg-gray-900/60 dark:bg-gray-900/80 text-gray-100 placeholder-gray-400">
                    <button type="submit" class="btn-morph whitespace-nowrap px-6 py-3 text-base">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                        Perpendek
                    </button>
                </div>
                <x-input-error :messages="$errors->get('original_url')" />

                <div class="mt-3">
                    <button type="button" @click="open = !open" class="text-sm font-medium text-morph-300 hover:text-morph-200 transition-colors">
                        <span x-show="!open">+ Custom code (opsional)</span>
                        <span x-show="open" x-cloak>− Sembunyikan custom code</span>
                    </button>
                    <div x-show="open" x-cloak class="mt-2">
                        <div class="flex items-stretch">
                            <span class="inline-flex items-center rounded-l-xl border border-r-0 border-gray-600 bg-gray-700 px-3 font-mono text-sm text-gray-300">{{ \App\Support\SiteSettings::baseHost() }}/</span>
                            <input type="text" name="short_code" x-model="code" @input.debounce.400ms="check()"
                                   placeholder="datajanuari" class="input rounded-l-none font-mono bg-gray-900/60 dark:bg-gray-900/80 text-gray-100 placeholder-gray-400">
                        </div>
                        <p class="mt-1 text-xs" x-show="status" x-cloak>
                            <span x-show="status === 'checking'" class="text-gray-400">Mengecek ketersediaan…</span>
                            <span x-show="status === 'available'" class="font-medium text-green-400">Tersedia — kode ini bisa dipakai.</span>
                            <span x-show="status === 'unavailable'" class="text-red-400" x-text="message"></span>
                        </p>
                        <p class="mt-1 text-xs text-gray-400" x-show="suggestions.length" x-cloak>
                            Coba:
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="code = s; check()"
                                        class="ml-1 rounded bg-gray-700 px-1.5 font-mono text-morph-300 transition-colors hover:bg-gray-600"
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

                <p class="mt-3 text-xs text-gray-400">
                    @auth
                        Kamu login — link akan tersimpan di dashboard tanpa batas waktu.
                    @else
                        Tanpa login kamu hanya bisa atur custom code, dan link berlaku {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan.
                        <a href="{{ route('register') }}" class="font-semibold text-morph-300 hover:text-morph-200 transition-colors underline underline-offset-4 decoration-morph-500/50 hover:decoration-morph-400">Daftar gratis</a> untuk password, kadaluarsa & analytics.
                    @endauth
                </p>
            </form>
        </div>

        <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row animate-fade-up" style="animation-delay: 0.8s;">
            <a href="{{ route('register') }}" class="btn-morph px-5 py-2.5 text-sm ring-2 ring-morph-400 shadow-morph-lg">Mulai Gratis</a>
            <a href="{{ route('pricing') }}" class="btn-secondary px-5 py-2.5 text-sm">Lihat Harga</a>
            <a href="{{ route('docs') }}" class="btn-secondary px-5 py-2.5 text-sm">Dokumentasi</a>
        </div>
    </div>
</section>

{{-- Intro --}}
<section class="mx-auto max-w-3xl px-4 py-12 text-center">
    <p class="text-sm leading-relaxed text-gray-400 sm:text-base">
        A short link is a powerful marketing tool when you use it carefully. It is not just a link
        but a medium between your customer and their destination. A short link allows you to collect
        so much data about your customers and their behaviors.
    </p>
</section>

{{-- Core features --}}
<section class="mx-auto max-w-6xl px-4 pb-12">
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ([
            ['link', 'Link Management', 'Kelola semua shortlink dalam satu tempat. Pilih kode sendiri, tambahkan password, atur masa kadaluarsa, dan perbaiki tautan kapan saja.'],
            ['chart', 'In-Depth Analytics', 'Lacak setiap klik: perangkat, browser, OS, negara asal, referrer, dan tren harian dalam grafik yang mudah dibaca.'],
            ['user', 'Beautiful Profiles', 'Halaman biolink di '.\App\Support\SiteSettings::baseHost().'/@kamu dengan banyak link, drag & drop, tema, dan avatar.'],
        ] as [$icon, $t, $d])
            <div class="organic-card card-adaptive">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-morph-500/20 to-brand-500/20 text-morph-400 animate-float">
                    <x-icon :name="$icon" class="h-5 w-5" />
                </div>
                <h3 class="text-base font-semibold text-gray-100">{{ $t }}</h3>
                <p class="mt-1.5 text-sm text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Stats band (fakta, tanpa angka palsu) --}}
<section class="mx-auto max-w-4xl px-4 pb-16">
    <div class="grid grid-cols-2 gap-4 rounded-2xl bg-gradient-to-br from-morph-600 to-brand-600 p-8 text-center text-white shadow-morph-lg sm:grid-cols-4">
        @foreach ([['301', 'Redirect SEO-friendly'], ['∞', 'Klik dilacak'], ['QR', 'Otomatis per link'], ['Rp 0', 'Gratis selamanya']] as [$n, $l])
            <div><p class="text-2xl font-extrabold sm:text-3xl">{{ $n }}</p><p class="mt-1 text-xs text-white/80">{{ $l }}</p></div>
        @endforeach
    </div>
</section>

{{-- Perfect for sales & marketing --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-2">
        <div>
            <h2 class="text-2xl font-bold text-gray-100">Perfect for sales &amp; marketing</h2>
            <p class="mt-3 text-sm leading-relaxed text-gray-400">
                Memahami pengguna dan pelanggan kamu membantu meningkatkan konversi. Sistem kami
                melacak hampir semuanya — jumlah klik, negara, atau referrer — semua datanya ada
                untuk kamu analisis di dashboard.
            </p>
            <ul class="mt-6 space-y-3 text-sm text-gray-300">
                @foreach ([
                    ['trending-up', 'Total klik dan klik harian, termasuk perubahan tren 14 hari'],
                    ['globe', 'Negara asal pengunjung via GeoIP'],
                    ['external', 'Referrer — tahu dari mana pengunjung datang'],
                    ['smartphone', 'Perangkat, browser, dan sistem operasi pengunjung'],
                ] as [$icon, $label])
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-morph-500/15 text-morph-400">
                            <x-icon :name="$icon" class="h-4 w-4" />
                        </span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="organic-card">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-100">Yang bisa kamu lihat</h3>
                <span class="badge bg-nature-100 text-nature-700 dark:bg-nature-900/40 dark:text-nature-300">Analytics</span>
            </div>
            <ul class="mt-4 space-y-3 text-sm text-gray-300">
                @foreach ([
                    ['chart', 'Grafik tren klik 14 hari'],
                    ['globe', 'Persebaran klik per negara'],
                    ['external', 'Sumber referrer pengunjung'],
                    ['smartphone', 'Rincian perangkat, browser & OS'],
                ] as [$icon, $label])
                    <li class="flex items-center gap-3 rounded-xl bg-white/60 p-3 backdrop-blur-sm dark:bg-gray-800/60">
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-nature-500/15 text-nature-400">
                            <x-icon :name="$icon" class="h-4 w-4" />
                        </span>
                        <span class="text-gray-400">{{ $label }}</span>
                    </li>
                @endforeach
            </ul>
            <p class="mt-3 text-xs text-gray-500">Semua angka diambil dari klik asli pada akun kamu.</p>
        </div>
    </div>
</section>

{{-- Powerful tools that work --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-2xl font-bold text-gray-100">Powerful tools that work</h2>
    <p class="mx-auto mt-2 max-w-2xl text-center text-sm text-gray-400">
        Berbagai alat untuk memahami perilaku pengunjung dan menghadirkan pengalaman yang lebih baik.
    </p>
    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ([
            ['zap', 'Redirection Tools', 'Redirect 301 yang SEO-friendly, halaman splash 3 detik sebelum membuka tujuan, dan kode unik untuk setiap tautan.'],
            ['shield', 'Privacy Control', 'IP pengunjung dianonimkan sebelum disimpan. Link rahasia bisa dipassword agar hanya yang punya akses yang membuka.'],
            ['chart', 'Powerful Dashboard', 'Semua analytics, shortlink, dan biolink dalam satu dashboard yang ringan dan cepat.'],
        ] as [$icon, $t, $d])
            <div class="organic-card card-adaptive">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-nature-500/20 to-bio-500/20 text-nature-400 animate-float">
                    <x-icon :name="$icon" class="h-5 w-5" />
                </div>
                <h3 class="text-base font-semibold text-gray-100">{{ $t }}</h3>
                <p class="mt-1.5 text-sm text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- More features than asked for --}}
<section class="mx-auto max-w-6xl px-4 pb-16">
    <h2 class="text-center text-2xl font-bold text-gray-100">More features than asked for</h2>
    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
        @foreach ([
            ['user', 'Custom Landing Page', 'Promosikan produk atau layanan dengan halaman biolink khusus — drag & drop link, atur tema, dan gunakan untuk kampanye kamu.'],
            ['qr', 'QR Codes', 'QR code otomatis dan dinamis untuk setiap shortlink. Cocok untuk cetakan, kemasan, dan kampanye offline.'],
            ['lock', 'Password & Kadaluarsa', 'Lindungi tautan dengan password atau batasi masa berlaku — kontrol penuh atas siapa yang bisa membukanya.'],
        ] as [$icon, $t, $d])
            <div class="organic-card card-adaptive">
                <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500/20 to-morph-500/20 text-brand-400 animate-float">
                    <x-icon :name="$icon" class="h-5 w-5" />
                </div>
                <h3 class="text-base font-semibold text-gray-100">{{ $t }}</h3>
                <p class="mt-1.5 text-sm text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="mx-auto max-w-4xl px-4 pb-20">
    <div class="organic-card flex flex-col items-center justify-between gap-4 p-8 text-center ring-2 ring-morph-500 shadow-morph-lg sm:flex-row sm:text-left">
        <div>
            <h2 class="text-xl font-bold text-gray-100">Siap mencoba?</h2>
            <p class="mt-1 text-sm text-gray-400">Gratis selamanya. Daftar dalam satu menit.</p>
        </div>
        <a href="{{ route('register') }}" class="btn-morph whitespace-nowrap px-6 py-3 text-sm ring-2 ring-morph-400 shadow-morph-lg">Daftar Gratis →</a>
    </div>
</section>
@endsection
