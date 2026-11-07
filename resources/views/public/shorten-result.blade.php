@extends('public._layout', [
    'title' => 'Link Siap — mysrc.me',
    'description' => 'Tautan pendek kamu sudah siap dipakai.',
    'robots' => 'noindex,nofollow',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-lg items-center px-4 py-12">
    <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8 w-full text-center" x-data="{ copied: false }">
        <h1 class="text-xl font-semibold tracking-tight text-ink-50">Tautan Berhasil Dibuat</h1>
        <p class="mt-1 text-xs text-ink-400">Tautan pendek Anda sudah siap digunakan dan dibagikan.</p>

        <div class="mt-6 flex items-stretch">
            <input type="text" readonly value="{{ $shortlink->shortUrl() }}"
                   class="input flex-1 rounded-r-none text-center font-mono font-medium text-ice-300 text-sm"
                   x-ref="url" @focus="$el.select()">
            <button type="button"
                    @click="navigator.clipboard.writeText($refs.url.value); copied = true; setTimeout(() => copied = false, 1500)"
                    class="btn-primary rounded-l-none text-xs px-4">
                <span x-show="!copied"><x-icon name="copy" class="h-3.5 w-3.5 inline mr-1" /> Salin</span>
                <span x-show="copied" x-cloak class="text-emerald-400"><x-icon name="check" class="h-3.5 w-3.5 inline mr-1" /> Tersalin</span>
            </button>
        </div>

        <div class="mt-2 text-left text-xs text-ink-400">
            Tujuan: <span class="break-all text-ink-300">{{ $shortlink->original_url }}</span>
        </div>

        @if ($shortlink->qr_code)
            <div class="mt-6">
                <p class="mb-2 text-xs font-medium text-ink-400">Atau gunakan QR code:</p>
                <img src="{{ $shortlink->qr_code }}" alt="QR code" loading="lazy" class="mx-auto h-36 w-36 rounded-lg border border-ink-700 bg-white p-2">
            </div>
        @endif

        @guest
            <p class="mt-6 rounded-lg border border-amber-500/20 bg-amber-500/10 p-3 text-xs text-amber-200">
                <x-icon name="clock" class="mr-1 inline h-3.5 w-3.5" /> Tautan anonim aktif sampai
                <strong>{{ $shortlink->expires_at?->translatedFormat('d F Y') }}</strong>.
                <a href="{{ route('register') }}" class="font-medium text-amber-300 underline underline-offset-4">Daftar gratis</a>
                untuk tautan permanen, password, dan analitik lengkap.
            </p>
        @endguest

        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url('/') }}" class="btn-secondary text-xs">Perpendek Lagi</a>
            @auth
                <a href="{{ route('shortlinks.index') }}" class="btn-primary text-xs">Ke Dashboard</a>
            @endauth
        </div>
    </div>
</section>
@endsection
