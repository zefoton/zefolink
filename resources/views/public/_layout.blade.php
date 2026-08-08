<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", $siteName)</title>
    <meta name="description" content="@yield('meta_description', 'URL shortener & biolink gratis dengan analytics. Persingkat tautan, bagikan biolink, dan pantau performanya.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('meta_description', 'URL shortener & biolink gratis dengan analytics. Persingkat tautan, bagikan biolink, dan pantau performanya.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', $siteName)">
    <meta name="twitter:description" content="@yield('meta_description', 'URL shortener & biolink gratis dengan analytics. Persingkat tautan, bagikan biolink, dan pantau performanya.')">
    <meta name="twitter:image" content="{{ asset('og-image.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    @stack('head')

    @if (config('turnstile.enabled'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-900 text-gray-100">
    <header class="sticky top-0 z-40 border-b border-bio-200/60 bg-gray-800/70 backdrop-blur-md dark:border-gray-700 dark:bg-gray-900/70">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-9 w-9 object-contain drop-shadow-lg transition-transform duration-500 group-hover:scale-105">
                <span class="text-lg font-bold text-gradient-nature">BeznLink</span>
            </a>
            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('pricing') }}" class="nav-link hidden font-medium text-nature-600 dark:text-bio-200 sm:inline">Harga</a>
                <a href="{{ route('docs') }}" class="nav-link hidden font-medium text-nature-600 dark:text-bio-200 sm:inline">Dokumentasi</a>
                <a href="{{ route('contact') }}" class="nav-link hidden font-medium text-nature-600 dark:text-bio-200 sm:inline">Kontak</a>
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="nav-link hidden font-medium text-accent-500 dark:text-accent-400 sm:inline-flex sm:items-center sm:gap-1.5">
                    <x-icon name="heart" class="h-4 w-4" /> Donasi
                </a>
                <a href="{{ route('report') }}" class="nav-link hidden font-medium text-red-500 dark:text-red-400 sm:inline-flex sm:items-center sm:gap-1.5">
                    <x-icon name="flag" class="h-4 w-4" /> Laporkan
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-nature">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link font-medium text-nature-600 dark:text-bio-200 hover:text-nature-900 dark:hover:text-white">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-nature">Daftar Gratis</a>
                @endauth
            </nav>
        </div>
    </header>

    @yield("content")

    <footer class="relative border-t border-bio-200/60 bg-gray-800/40 backdrop-blur-sm dark:border-gray-700 dark:bg-gray-900/40">
        <div class="pointer-events-none absolute inset-0 overflow-hidden">
            <div class="absolute -left-20 -bottom-20 h-40 w-40 animate-blob-morph bg-gradient-to-br from-nature-200/30 to-bio-200/20 blur-2xl"></div>
            <div class="absolute -right-20 -bottom-20 h-48 w-48 animate-blob-morph bg-gradient-to-tr from-bio-200/40 to-nature-200/30 blur-2xl" style="animation-delay: -7s;"></div>
        </div>
        <div class="relative z-10 mx-auto max-w-6xl px-4 py-10">
            <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-8 w-8 object-contain">
                        <span class="font-semibold text-nature-700 dark:text-bio-200">{{ $siteName }}</span>
                    </div>
                    <p class="mt-3 text-xs text-nature-600/80 dark:text-bio-300/80">
                        URL shortener &amp; biolink dengan analytics. Gratis selamanya.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-nature-600 dark:text-bio-400">Produk</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Beranda</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Harga</a></li>
                        <li><a href="{{ route('docs') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Dokumentasi</a></li>
                        <li><a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-accent-500 hover:text-accent-400 transition-colors"><x-icon name="heart" class="h-3.5 w-3.5" /> Donasi</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-nature-600 dark:text-bio-400">Bantuan</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('contact') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Kontak</a></li>
                        <li><a href="{{ route('report') }}" class="inline-flex items-center gap-1.5 text-red-500/90 hover:text-red-400 transition-colors"><x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan Penyalahgunaan</a></li>
                        <li><a href="{{ route('report.bug') }}" class="inline-flex items-center gap-1.5 text-morph-400 hover:text-morph-300 transition-colors"><x-icon name="bug" class="h-3.5 w-3.5" /> Laporkan Bug/Error</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-nature-600 dark:text-bio-400">Legal</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('terms') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-nature-600/80 hover:text-nature-900 dark:text-bio-300/80 dark:hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-8 flex flex-col items-center justify-between gap-3 border-t border-bio-200/40 pt-6 dark:border-gray-700 sm:flex-row">
                <p class="text-xs text-nature-600/70 dark:text-bio-300/70">
                    &copy; {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.
                </p>
                <p class="text-xs text-nature-600/70 dark:text-bio-300/70">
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
        .nav-link {
            @apply px-3 py-2 rounded-lg transition-all duration-300 hover:bg-nature-50 dark:hover:bg-gray-800;
        }
    </style>
</body>
</html>