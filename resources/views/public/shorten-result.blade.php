@extends('public._layout', ['title' => 'Link Siap — BeznLink'])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-lg items-center px-4">
    <div class="card w-full text-center" x-data="{ copied: false }">
        <div class="mb-3 text-5xl">
            <x-icon name="sparkles" class="h-16 w-16 mx-auto text-brand-500" />
        </div>
        <h1 class="text-xl font-bold">Shortlink kamu siap!</h1>

        <div class="mt-5 flex items-stretch">
            <input type="text" readonly value="{{ $shortlink->shortUrl() }}"
                   class="input flex-1 rounded-r-none text-center font-mono font-medium text-brand-600"
                   x-ref="url" @focus="$el.select()">
            <button type="button"
                    @click="navigator.clipboard.writeText($refs.url.value); copied = true; setTimeout(() => copied = false, 1500)"
                    class="btn-primary rounded-l-none">
                <span x-show="!copied"><x-icon name="copy" /> Salin</span>
                     <span x-show="copied" x-cloak class="text-green-500"><x-icon name="check" class="h-4 w-4 inline" /> Tersalin</span>
            </button>
        </div>

        <div class="mt-2 text-left text-xs text-gray-400">
            Tujuan: <span class="break-all">{{ $shortlink->original_url }}</span>
        </div>

        @if ($shortlink->qr_code)
            <div class="mt-6">
                <p class="mb-2 text-sm font-medium text-gray-500 dark:text-gray-400">Atau scan QR code:</p>
                <img src="{{ $shortlink->qr_code }}" alt="QR code" loading="lazy" class="mx-auto h-40 w-40 rounded-lg border border-gray-100 bg-white p-2 dark:border-gray-700">
            </div>
        @endif

        @guest
                <p class="mt-6 rounded-lg bg-amber-900/20 p-3 text-xs text-amber-300">
                    <x-icon name="clock" class="inline h-3.5 w-3.5 mr-1" /> Link ini berlaku sampai
                    <strong>{{ $shortlink->expires_at?->translatedFormat('d F Y') }}</strong>.
                <a href="{{ route('register') }}" class="font-semibold underline">Daftar gratis</a>
                untuk link permanen, password, dan analytics lengkap.
            </p>
        @endguest

        <div class="mt-6 flex justify-center gap-2">
            <a href="{{ url('/') }}" class="btn-secondary">Perpendek lagi</a>
            @auth
                <a href="{{ route('shortlinks.index') }}" class="btn-primary">Ke Dashboard</a>
            @endauth
        </div>
    </div>
</section>
@endsection
