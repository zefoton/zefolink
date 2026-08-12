@extends('public._layout', [
    'title' => 'Mengalihkan — BeznLink',
    'description' => 'Halaman pengalihan BeznLink.',
    'robots' => 'noindex,nofollow',
])

{{--
    Server-side fallback. Alpine drives the visible countdown, but if the JS
    bundle fails to load the counter freezes and the visitor is stranded — the
    browser performs this redirect either way.
--}}
@push('head')
    <meta http-equiv="refresh" content="4; url={{ $url }}">
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2790164942130887" crossorigin="anonymous"></script>
@endpush

@section('content')
<section x-data="{ seconds: 3, url: @js($url) }"
         x-init="let t = setInterval(() => { seconds--; if (seconds <= 0) { clearInterval(t); window.location.href = url; } }, 1000)"
         class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-input bg-ice-300/12 text-ice-300">
            <x-icon name="external" class="h-6 w-6" />
        </div>
        <h1 class="text-xl font-medium tracking-tightest text-ink-50">Mengalihkan Anda…</h1>
        <p class="mt-3 text-sm text-ink-400">Anda akan dialihkan ke</p>
        <div class="mt-3 break-all rounded-input bg-ink-900 px-4 py-3 font-mono text-sm text-ice-300 shadow-hairline">
            {{ $url }}
        </div>
        <p class="mt-6 text-5xl font-medium tracking-tightest text-ice-300" x-text="seconds">3</p>
        <p class="mt-1 text-xs text-ink-400">detik</p>
        <a href="{{ $url }}" rel="noopener noreferrer nofollow" class="btn-primary mt-6 w-full">Buka Sekarang</a>
        <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center justify-center gap-1.5 text-xs text-ink-400 transition-colors duration-fast hover:text-ink-200">
            <x-icon name="heart" class="h-3.5 w-3.5" /> Dukung BeznLink
        </a>
        <a href="{{ route('report') }}" class="mt-2 inline-flex items-center justify-center gap-1.5 text-xs text-ink-400 transition-colors duration-fast hover:text-red-300">
            <x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan tautan ini
        </a>
    </div>
</section>

{{-- Iklan — hanya di halaman pengalihan (splash), dikelola dari /admin/settings --}}
@if (\App\Support\SiteSettings::splashAd())
<section class="mx-auto mt-8 max-w-xl px-4 pb-10">
    <p class="mb-2 text-center text-[10px] uppercase tracking-widest text-ink-500">Iklan</p>
    <div class="flex justify-center overflow-hidden rounded-input border border-ink-800 bg-ink-900/60">
        {!! \App\Support\SiteSettings::splashAd() !!}
    </div>
</section>
@endif
<section class="mx-auto mt-4 max-w-xl px-4 pb-10">
    <ins class="adsbygoogle"
         style="display:block"
         data-ad-client="ca-pub-2790164942130887"
         data-ad-slot="auto"
         data-ad-format="auto"
         data-full-width-responsive="true"></ins>
    <script>
         (adsbygoogle = window.adsbygoogle || []).push({});
    </script>
</section>
@endsection
