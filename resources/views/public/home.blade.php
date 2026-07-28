@extends('public._layout', ['title' => 'BeznLink — Shortlink & Biolink Minimalis'])

@section('content')
<section class="relative overflow-hidden bg-gray-900">
    <div class="absolute inset-0 -z-10 bg-nature-gradient opacity-10"></div>
    <div class="absolute inset-0 -z-10 bg-leaf-pattern opacity-10"></div>
    <div class="pointer-events-none absolute -left-20 -top-20 h-80 w-80 animate-blob-morph bg-gradient-to-br from-morph-500/20 to-brand-500/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-20 -right-20 h-80 w-80 animate-blob-morph bg-gradient-to-tr from-brand-500/20 to-morph-500/20 blur-3xl" style="animation-delay: -5s;"></div>

    <div class="mx-auto max-w-4xl px-4 py-24 text-center">
        <span class="inline-flex items-center rounded-full bg-gray-800/80 px-4 py-1.5 text-sm font-semibold text-morph-300 backdrop-blur-sm border border-morph-700/50 animate-fade-up">
            <svg class="mr-1.5 h-4 w-4 text-morph-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z"/>
            </svg>
            Cepat, minimalis, penuh insight
        </span>
        <h1 class="mt-8 text-4xl font-extrabold tracking-tight sm:text-6xl text-shadow-nature animate-fade-up" style="animation-delay: 0.2s;">
            <span class="text-gray-100">Satu link untuk </span><span class="text-gradient-morph">semua</span><span class="text-gray-100"> yang kamu bagikan</span>
        </h1>

        {{-- Inline shortener --}}
        <div class="mx-auto mt-10 max-w-2xl text-left animate-fade-up" style="animation-delay: 0.6s;">
            <form method="POST" action="{{ route('shorten.store') }}"
                  x-data="{ open: {{ $errors->has('short_code') ? 'true' : 'false' }} }"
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
                    <div x-show="open" x-cloak class="mt-2 flex items-stretch">
                        <span class="inline-flex items-center rounded-l-xl border border-r-0 border-gray-600 bg-gray-700 px-3 font-mono text-sm text-gray-300">{{ preg_replace('#^https?://#', '', config('shortlink.base_url')) }}/</span>
                        <input type="text" name="short_code" value="{{ old('short_code') }}"
                               placeholder="datajanuari" class="input rounded-l-none font-mono bg-gray-900/60 dark:bg-gray-900/80 text-gray-100 placeholder-gray-400">
                    </div>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                <p class="mt-3 text-xs text-gray-400">
                    @auth
                        Kamu login — link akan tersimpan di dashboard tanpa batas waktu.
                    @else
                        Tanpa login kamu hanya bisa atur custom code, dan link berlaku {{ (int) round(config('shortlink.anonymous_ttl_days') / 30) }} bulan.
                        <a href="{{ route('register') }}" class="font-semibold text-morph-300 hover:text-morph-200 transition-colors underline underline-offset-4 decoration-morph-500/50 hover:decoration-morph-400">Daftar gratis</a> untuk password, kadaluarsa & analytics.
                    @endauth
                </p>
            </form>
        </div>

        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row animate-fade-up" style="animation-delay: 0.8s;">
            <a href="{{ route('register') }}" class="btn-morph px-6 py-3 text-base ring-2 ring-morph-400 shadow-morph-lg">Mulai Gratis →</a>
            <a href="{{ route('docs') }}" class="btn-secondary px-6 py-3 text-base">Baca Dokumentasi</a>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-16">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach ([
            ['link', 'Custom Shortlink', 'Ubah URL panjang jadi ringkas. Pilih kode sendiri, cek ketersediaan realtime, plus QR code otomatis.'],
            ['chart', 'Analytics Mendalam', 'Lacak klik realtime: perangkat, browser, OS, negara, referrer, dan tren harian dalam grafik interaktif.'],
            ['star', 'Biolink Cantik', 'Halaman bezn.me/@kamu dengan banyak link, drag & drop, tema gelap, dan tombol yang bisa dikustomisasi.'],
        ] as [$icon, $t, $d])
            <div class="organic-card card-adaptive reveal-on-scroll bio-interactive">
                <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-morph-500/20 to-brand-500/20 text-morph-400 animate-float">
                    <x-icon :name="$icon" class="h-6 w-6" />
                </div>
                <h3 class="text-lg font-semibold text-gray-100">{{ $t }}</h3>
                <p class="mt-2 text-sm text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-4xl px-4 pb-24">
    <div class="grid grid-cols-2 gap-6 rounded-3xl bg-gradient-to-br from-morph-600 to-brand-600 p-10 text-center text-white shadow-morph-lg">
        @foreach ([['99.9%', 'Uptime'], ['<50ms', 'Redirect'], ['∞', 'Klik dilacak'], ['301', 'SEO friendly']] as [$n, $l])
            <div><p class="text-3xl font-extrabold">{{ $n }}</p><p class="text-sm text-white/80">{{ $l }}</p></div>
        @endforeach
    </div>
</section>
@endsection