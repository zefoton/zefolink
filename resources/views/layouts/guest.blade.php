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
    <body class="bg-ink-950 font-sans text-ink-50 antialiased selection:bg-ice-300/20 selection:text-ink-50">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6">
            <div class="relative z-10 w-full max-w-[420px]">
                <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-2.5">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-10 w-10 object-contain">
                    <span class="text-lg font-semibold tracking-tight text-ink-50">{{ $siteName }}</span>
                </a>

                <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-xs text-ink-500">
                    &copy; {{ date('Y') }} {{ $siteName }} &bull; Link Shortener &amp; Bio Link by <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="font-medium text-ink-400 underline decoration-ink-600 underline-offset-4 hover:text-ink-200">Beznproject</a>
                </p>
            </div>
        </div>
    </body>
</html>
