<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'BeznLink') }}</title>
        <meta name="description" content="{{ $description ?? 'BeznLink — Shortlink & Biolink minimalis dengan analytics mendalam.' }}">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        {{-- Global biophilic decorations --}}
        <div class="fixed inset-0 -z-10 overflow-hidden pointer-events-none">
            <div class="absolute -left-32 -top-32 h-[400px] w-[400px] animate-blob-morph bg-gradient-to-br from-nature-200/30 to-bio-200/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-32 h-[500px] w-[500px] animate-blob-morph bg-gradient-to-tr from-bio-200/40 to-nature-200/30 blur-3xl" style="animation-delay: -5s;"></div>
        </div>

        {{-- Navigation --}}
        <header class="sticky top-0 z-40 border-b border-bio-200/60 bg-white/70 backdrop-blur-md dark:border-gray-700 dark:bg-gray-900/70">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-8">
                        <a href="{{ route('home') }}" class="group flex items-center gap-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-[1.25rem] bg-gradient-to-br from-nature-500 to-bio-500 shadow-nature group-hover:shadow-nature-lg transition-all duration-300 animate-morph">
                                <svg class="h-5 w-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z"/>
                                </svg>
                            </div>
                            <span class="text-lg font-bold tracking-tight text-gradient-nature">BeznLink</span>
                        </a>
                        <nav class="hidden md:flex items-center gap-1">
                            <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-link-active' : 'nav-link-inactive' }}">
                                Beranda
                            </a>
                            <a href="{{ route('pricing') }}" class="nav-link {{ request()->routeIs('pricing') ? 'nav-link-active' : 'nav-link-inactive' }}">
                                Harga
                            </a>
                            <a href="{{ route('docs') }}" class="nav-link {{ request()->routeIs('docs') ? 'nav-link-active' : 'nav-link-inactive' }}">
                                Dokumentasi
                            </a>
                            <a href="{{ route('privacy') }}" class="nav-link {{ request()->routeIs('privacy') ? 'nav-link-active' : 'nav-link-inactive' }}">
                                Privasi
                            </a>
                            <a href="{{ route('terms') }}" class="nav-link {{ request()->routeIs('terms') ? 'nav-link-active' : 'nav-link-inactive' }}">
                                Ketentuan
                            </a>
                        </nav>
                    </div>
                    <div class="flex items-center gap-3">
                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-nature">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-nature">
                                Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn-secondary">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="mt-20 border-t border-bio-200/60 bg-white/40 backdrop-blur-sm dark:border-gray-700 dark:bg-gray-900/40">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
                    <div class="flex items-center gap-2">
                        <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-gradient-to-br from-nature-500 to-bio-500">
                            <svg class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3c-1.5 2.5-3 5-3 8 0 2 1 3 2 4.5 1 1.5 2 3 3 3s2-1.5 3-3c1-1.5 2-2.5 2-4.5 0-3-1.5-5.5-3-8z"/>
                            </svg>
                        </div>
                        <span class="font-semibold text-nature-700 dark:text-bio-200">BeznLink</span>
                    </div>
                    <p class="text-sm text-nature-600/80 dark:text-bio-300/80">
                        Dibuat dengan
                        <span class="inline-flex items-center gap-0.5 mx-0.5 text-red-500 animate-pulse">&#10084;</span>
                        oleh
                        <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="font-semibold text-nature-700 dark:text-bio-200 hover:text-nature-900 dark:hover:text-white transition-colors underline underline-offset-4 decoration-nature-300/50 hover:decoration-nature-500">
                            Bezn Project
                        </a>
                    </p>
                </div>
            </div>
        </footer>

        <style>
            .nav-link { @apply px-3 py-2 text-sm font-medium text-nature-600 dark:text-bio-200 rounded-lg transition-all duration-300 hover:bg-nature-50 dark:hover:bg-gray-800; }
            .nav-link-active { @apply bg-nature-100 text-nature-800 dark:bg-gray-800 dark:text-white; }
            .nav-link-inactive { @apply text-nature-600/80 dark:text-bio-300/80 hover:text-nature-800 dark:hover:text-white; }
        </style>
    </body>
</html>