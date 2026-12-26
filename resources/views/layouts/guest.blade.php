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

        @if (\App\Support\SiteSettings::turnstileEnabled())
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endif

        <title>{{ $siteName }} - Zefoton Technologies</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-[var(--zf-canvas)] font-sans text-white antialiased overflow-x-clip">
        <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-12 sm:px-6 zf-hero-glow">
            <div class="relative z-10 w-full max-w-[440px]">
                <a href="{{ route('home') }}" class="mb-8 flex flex-col items-center gap-2.5">
                    <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-10 w-10 object-contain">
                    <span class="font-display text-lg font-bold tracking-tight text-white">{{ $siteName }}</span>
                </a>

                <div class="rounded-[24px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-6 sm:p-8 shadow-[0_24px_80px_-24px_rgba(0,0,0,0.7)]">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-xs text-[var(--zf-dim)]">
                    &copy; {{ date('Y') }} {{ $siteName }} - by <a href="https://zefoton.com" target="_blank" rel="noopener noreferrer" class="font-medium text-[var(--zf-muted)] underline decoration-[var(--zf-border)] underline-offset-4 hover:text-white">Zefoton Technologies</a>
                </p>
            </div>
        </div>
    </body>
</html>
