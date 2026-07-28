@extends('public._layout', ['title' => 'BeznLink — Shortlink & Biolink Minimalis'])

@section('content')
<section class="relative overflow-hidden">
    <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-50 to-white dark:from-gray-800 dark:to-gray-900"></div>
    <div class="mx-auto max-w-4xl px-4 py-24 text-center">
        <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">⚡ Cepat, minimalis, penuh insight</span>
        <h1 class="mt-6 text-4xl font-extrabold tracking-tight sm:text-6xl">
            Satu link untuk <span class="bg-gradient-to-r from-brand-500 to-accent-500 bg-clip-text text-transparent">semua</span> yang kamu bagikan
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg text-gray-600 dark:text-gray-300">
            Buat shortlink custom seperti <code class="font-mono text-brand-600">{{ preg_replace('#^https?://#', '', config('shortlink.base_url')) }}/datajanuari</code>, halaman biolink, dan pantau setiap klik dengan analytics mendalam.
        </p>

        {{-- Inline shortener — bisa dipakai tanpa login --}}
        <div class="mx-auto mt-10 max-w-2xl text-left">
            <form method="POST" action="{{ route('shorten.store') }}"
                  x-data="{ open: {{ $errors->has('short_code') ? 'true' : 'false' }} }"
                  class="card space-y-3">
                @csrf
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required
                           placeholder="Tempel URL panjang di sini…"
                           class="input flex-1 font-mono">
                    <button type="submit" class="btn-primary whitespace-nowrap px-6 py-3 text-base">
                        <x-icon name="link" /> Perpendek
                    </button>
                </div>
                <x-input-error :messages="$errors->get('original_url')" />

                <div>
                    <button type="button" @click="open = !open" class="text-sm font-medium text-brand-600 hover:underline">
                        <span x-show="!open">+ Custom code (opsional)</span>
                        <span x-show="open" x-cloak>− Sembunyikan custom code</span>
                    </button>
                    <div x-show="open" x-cloak class="mt-2 flex items-stretch">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 font-mono text-sm text-gray-500 dark:border-gray-600 dark:bg-gray-700">{{ preg_replace('#^https?://#', '', config('shortlink.base_url')) }}/</span>
                        <input type="text" name="short_code" value="{{ old('short_code') }}"
                               placeholder="datajanuari" class="input rounded-l-none font-mono">
                    </div>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                <p class="text-xs text-gray-400">
                    @auth
                        Kamu login — link akan tersimpan di dashboard tanpa batas waktu.
                    @else
                        Tanpa login kamu hanya bisa atur custom code, dan link berlaku {{ (int) round(config('shortlink.anonymous_ttl_days') / 30) }} bulan.
                        <a href="{{ route('register') }}" class="text-brand-600 hover:underline">Daftar gratis</a> untuk password, kadaluarsa & analytics.
                    @endauth
                </p>
            </form>
        </div>

        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="{{ route('register') }}" class="btn-primary px-6 py-3 text-base">Mulai Gratis →</a>
            <a href="{{ route('docs') }}" class="btn-secondary px-6 py-3 text-base">Baca Dokumentasi</a>
        </div>
    </div>
</section>

<section class="mx-auto max-w-6xl px-4 py-16">
    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach ([
            ['🔗', 'Custom Shortlink', 'Ubah URL panjang jadi ringkas. Pilih kode sendiri, cek ketersediaan realtime, plus QR code otomatis.'],
            ['📊', 'Analytics Mendalam', 'Lacak klik realtime: perangkat, browser, OS, negara, referrer, dan tren harian dalam grafik interaktif.'],
            ['🌟', 'Biolink Cantik', 'Halaman bezn.me/@kamu dengan banyak link, drag & drop, tema light/dark, dan tombol yang bisa dikustomisasi.'],
        ] as [$emoji, $t, $d])
            <div class="card">
                <div class="mb-3 text-3xl">{{ $emoji }}</div>
                <h3 class="text-lg font-semibold">{{ $t }}</h3>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ $d }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="mx-auto max-w-4xl px-4 pb-24">
    <div class="grid grid-cols-2 gap-6 rounded-3xl bg-gradient-to-br from-brand-600 to-accent-500 p-10 text-center text-white sm:grid-cols-4">
        @foreach ([['99.9%', 'Uptime'], ['<50ms', 'Redirect'], ['∞', 'Klik dilacak'], ['301', 'SEO friendly']] as [$n, $l])
            <div><p class="text-3xl font-extrabold">{{ $n }}</p><p class="text-sm text-white/80">{{ $l }}</p></div>
        @endforeach
    </div>
</section>
@endsection
