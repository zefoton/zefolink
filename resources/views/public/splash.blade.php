@extends('public._layout', [
    'title' => 'Mengalihkan - mysrc.me',
    'description' => 'Halaman pengalihan mysrc.me.',
    'robots' => 'noindex,nofollow',
])

@push('head')
    <meta http-equiv="refresh" content="4; url={{ $url }}">
@endpush

@section('content')
<section x-data="{ seconds: 3, url: @js($url) }"
         x-init="let t = setInterval(() => { seconds--; if (seconds <= 0) { clearInterval(t); window.location.href = url; } }, 1000)"
         class="mx-auto flex min-h-[70vh] max-w-md items-center px-4 py-12">
    <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8 w-full text-center">
        <h1 class="text-lg font-semibold tracking-tight text-ink-50">Mengalihkan Anda</h1>
        <p class="mt-1 text-xs text-ink-400">Anda akan segera diarahkan ke alamat tujuan:</p>

        <div class="mt-4 break-all rounded-lg border border-ink-800 bg-ink-950 px-4 py-3 font-mono text-xs text-ink-200">
            {{ $url }}
        </div>

        <div class="my-6">
            <p class="font-mono text-4xl font-semibold tracking-tight text-ink-50" x-text="seconds">3</p>
            <p class="mt-1 text-xs text-ink-400">detik</p>
        </div>

        <a href="{{ $url }}" rel="noopener noreferrer nofollow" class="btn-primary w-full">Buka Tujuan Sekarang</a>

        <div class="mt-6 flex flex-col items-center gap-2 border-t border-ink-800/80 pt-4 text-xs text-ink-400">
            <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 transition-colors hover:text-ink-100">
                <x-icon name="heart" class="h-3.5 w-3.5 text-ice-300" /> Dukung mysrc.me
            </a>
            <a href="{{ route('report') }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-red-300">
                <x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan tautan ini
            </a>
        </div>

        <p class="mt-4 text-xs text-ink-500">
            Link Shortener &amp; Bio Link by <a href="https://zefoton.com" target="_blank" rel="noopener noreferrer" class="font-medium text-ink-300 underline decoration-ink-600 underline-offset-4 hover:text-white">Zefoton Technologies</a>
        </p>
    </div>
</section>

@if ($ad && $ad->script)
    <section class="mx-auto mt-4 max-w-xl px-4 pb-10">
        <p class="mb-2 text-center text-xs text-ink-500">Iklan Sponsor</p>
        <div class="flex justify-center overflow-hidden rounded-lg border border-ink-800 bg-ink-900/60 p-2">
            {!! $ad->script !!}
        </div>
    </section>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var adContainer = document.querySelector('.adsbygoogle');
            if (adContainer && window.adsbygoogle) {
                try { (adsbygoogle = window.adsbygoogle || []).push({}); } catch (e) {}
            }
        });
    </script>
@endif
@endsection
