@extends('public._layout', [
    'title' => 'Link Siap — BeznLink',
    'description' => 'Tautan pendek kamu sudah siap dipakai.',
    'robots' => 'noindex,nofollow',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-lg items-center px-4">
    <div class="card w-full text-center" x-data="{ copied: false }">
        <div class="mb-3 text-5xl">
            <x-icon name="sparkles" class="mx-auto h-16 w-16 text-ice-300" />
        </div>
        <h1 class="text-xl font-medium tracking-tightest text-ink-50">Shortlink kamu siap!</h1>

        <div class="mt-5 flex items-stretch">
            <input type="text" readonly value="{{ $shortlink->shortUrl() }}"
                   class="input flex-1 rounded-r-none text-center font-mono font-medium text-ice-300"
                   x-ref="url" @focus="$el.select()">
            <button type="button"
                    @click="navigator.clipboard.writeText($refs.url.value); copied = true; setTimeout(() => copied = false, 1500)"
                    class="btn-primary rounded-l-none">
                <span x-show="!copied"><x-icon name="copy" /> Salin</span>
                     <span x-show="copied" x-cloak class="text-emerald-300"><x-icon name="check" class="h-4 w-4 inline" /> Tersalin</span>
            </button>
        </div>

        <div class="mt-2 text-left text-xs text-ink-400">
            Tujuan: <span class="break-all">{{ $shortlink->original_url }}</span>
        </div>

        @if ($shortlink->qr_code)
            <div class="mt-6">
                <p class="mb-2 text-sm font-medium text-ink-400">Atau scan QR code:</p>
                <img src="{{ $shortlink->qr_code }}" alt="QR code" loading="lazy" class="mx-auto h-40 w-40 rounded-card border border-ink-700 bg-white p-2">
            </div>
        @endif

        @guest
                <p class="mt-6 rounded-card bg-amber-500/5 p-3 text-xs text-amber-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
                    <x-icon name="clock" class="mr-1 inline h-3.5 w-3.5" /> Link ini berlaku sampai
                    <strong>{{ $shortlink->expires_at?->translatedFormat('d F Y') }}</strong>.
                <a href="{{ route('register') }}" class="font-semibold text-amber-300 underline decoration-amber-300/30 underline-offset-4">Daftar gratis</a>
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
