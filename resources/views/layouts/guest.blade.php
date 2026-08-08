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
    <body class="font-sans antialiased bg-gray-900 text-gray-100">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
            {{-- Ambient background --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -right-32 top-20 h-80 w-80 animate-blob-morph bg-gradient-to-br from-morph-500/20 to-brand-500/10 blur-3xl"></div>
                <div class="absolute -left-32 bottom-20 h-96 w-96 animate-morph-grow bg-gradient-to-tr from-brand-500/20 to-morph-500/10 blur-3xl" style="animation-delay: -7s;"></div>
                <div class="absolute left-1/2 top-1/2 h-[30rem] w-[30rem] -translate-x-1/2 -translate-y-1/2 rounded-full bg-gradient-to-br from-nature-500/10 to-bio-500/10 blur-3xl"></div>
            </div>

            <div class="relative z-10 w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-4 transition-transform duration-500 hover:scale-[1.02]">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-16 w-16 object-contain drop-shadow-lg animate-morph">
                    <span class="text-2xl font-bold tracking-tight">Bezn<span class="text-gradient-morph">Link</span></span>
                </a>

                <div class="organic-card">
                    <div class="relative z-10">
                        {{ $slot }}
                    </div>
                </div>

                <p class="mt-8 text-center text-xs text-gray-500">
                    &copy; {{ date('Y') }} {{ $siteName }} &mdash; URL shortener &amp; biolink.
                </p>
            </div>
        </div>
    </body>
</html>
