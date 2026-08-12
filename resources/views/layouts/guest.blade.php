<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

        @if (config('turnstile.enabled'))
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endif

        <title>{{ $siteName }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-ink-900 font-sans text-ink-50 antialiased">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
            {{-- Faint grid, fading out toward the edges --}}
            <div class="surface-grid pointer-events-none absolute inset-0 opacity-40"
                 style="mask-image: radial-gradient(ellipse 70% 55% at 50% 40%, #000 20%, transparent 100%);
                        -webkit-mask-image: radial-gradient(ellipse 70% 55% at 50% 40%, #000 20%, transparent 100%);"></div>

            <div class="relative z-10 w-full max-w-[400px]">
                <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-3">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-12 w-12 object-contain">
                    <span class="text-xl font-semibold tracking-tightest text-ink-50">{{ $siteName }}</span>
                </a>

                <div class="rounded-card bg-ink-800 p-6 shadow-hairline sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-xs text-ink-500">
                    &copy; {{ date('Y') }} {{ $siteName }} &mdash; URL shortener &amp; biolink.
                </p>
            </div>
        </div>
    </body>
</html>
