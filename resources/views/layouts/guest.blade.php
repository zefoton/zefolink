<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        {{-- Biophilic organic background --}}
        <div class="min-h-screen relative overflow-hidden bg-gradient-to-br from-bio-50 via-nature-50 to-bio-100 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800">
            {{-- Organic blob backgrounds --}}
            <div class="pointer-events-none absolute -left-40 -top-40 h-[500px] w-[500px] animate-blob-morph bg-gradient-to-br from-bio-200/40 to-nature-200/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-40 -right-40 h-[600px] w-[600px] animate-blob-morph bg-gradient-to-tr from-nature-200/50 to-bio-200/40 blur-3xl" style="animation-delay: -7s;"></div>
            <div class="pointer-events-none absolute left-1/4 top-1/3 h-80 w-80 animate-morph-grow bg-gradient-to-r from-bio-100/40 to-nature-100/30 blur-3xl"></div>

            {{-- Natural texture overlays --}}
            <div class="absolute inset-0 bg-leaf-pattern opacity-40"></div>
            <div class="absolute inset-0 bg-water-ripple opacity-30"></div>

            {{-- Grain texture --}}
            <div class="grain-overlay absolute inset-0"></div>

            <div class="relative z-10 flex min-h-screen flex-col sm:justify-center items-center pt-6 sm:pt-0">
                <div class="animate-fade-up mb-8">
                    <a href="/" class="group relative inline-flex items-center justify-center">
                        <div class="absolute -inset-4 rounded-full bg-nature-400/10 blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        <div class="relative flex h-16 w-16 items-center justify-center rounded-[2rem] bg-gradient-to-br from-nature-400 to-bio-500 shadow-nature animate-morph">
                            <svg class="h-9 w-9 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z" stroke="currentColor" fill="currentColor" opacity="0.3"/>
                                <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z" stroke="currentColor" fill="none"/>
                                <path d="M10 15h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                <path d="M12 12v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            </svg>
                        </div>
                    </a>
                </div>

                <div class="w-full sm:max-w-md animate-scale-in" style="animation-delay: 0.2s;">
                    <div class="organic-card">
                        {{ $slot }}
                    </div>
                </div>

                <p class="animate-fade-up mt-8 text-xs text-nature-500/70 dark:text-bio-300/70" style="animation-delay: 0.4s;">
                    &copy; {{ date('Y') }}
                    <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-nature-700 dark:text-bio-200 hover:text-nature-900 dark:hover:text-white transition-colors underline underline-offset-4 decoration-nature-300/50 hover:decoration-nature-500">
                        Bezn Project
                    </a>
                </p>
            </div>
        </div>
    </body>
</html>