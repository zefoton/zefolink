@extends('public._layout', ['title' => 'Mengalihkan — BeznLink'])

{{--
    Server-side fallback. Alpine drives the visible countdown, but if the JS
    bundle fails to load the counter freezes and the visitor is stranded — the
    browser performs this redirect either way.
--}}
@push('head')
    <meta http-equiv="refresh" content="4; url={{ $url }}">
@endpush

@section('content')
<section x-data="{ seconds: 3, url: @js($url) }"
         x-init="let t = setInterval(() => { seconds--; if (seconds <= 0) { clearInterval(t); window.location.href = url; } }, 1000)"
         class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-morph-100 text-morph-600 animate-morph dark:bg-morph-900/40 dark:text-morph-300">
            <x-icon name="external" class="h-7 w-7" />
        </div>
        <h1 class="text-xl font-bold">Mengalihkan Anda…</h1>
        <p class="mt-3 text-sm text-gray-500 dark:text-gray-400">Anda akan dialihkan ke</p>
        <div class="mt-3 break-all rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm text-morph-700 dark:border-gray-700 dark:bg-gray-900 dark:text-morph-300">
            {{ $url }}
        </div>
        <p class="mt-6 text-5xl font-extrabold text-brand-500" x-text="seconds">3</p>
        <p class="mt-1 text-xs text-gray-400">detik</p>
        <a href="{{ $url }}" rel="noopener noreferrer nofollow" class="btn-primary mt-6 w-full">Buka Sekarang</a>
        <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center justify-center gap-1.5 text-xs text-gray-400 hover:text-accent-500 transition-colors">
            <x-icon name="heart" class="h-3.5 w-3.5" /> Dukung BeznLink
        </a>
        <a href="{{ route('report') }}" class="mt-2 inline-flex items-center justify-center gap-1.5 text-xs text-gray-400 hover:text-red-500 transition-colors">
            <x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan tautan ini
        </a>
    </div>
</section>
@endsection
