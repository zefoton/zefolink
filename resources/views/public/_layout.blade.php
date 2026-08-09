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
<body class="bg-ink-900 font-sans text-ink-50 antialiased">
    <header class="sticky top-0 z-40 bg-ink-900/80 backdrop-blur-md hairline-b">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                <img src="{{ asset('img/logo.png') }}" alt="" class="h-8 w-8 object-contain">
                <span class="text-[15px] font-semibold tracking-tightest text-ink-50">{{ $siteName }}</span>
            </a>
            <nav class="flex items-center gap-1">
                <a href="{{ route('bio') }}" class="nav-link hidden sm:inline-block">Biolink</a>
                <a href="{{ route('pricing') }}" class="nav-link hidden sm:inline-block">Harga</a>
                <a href="{{ route('docs') }}" class="nav-link hidden sm:inline-block">Dokumentasi</a>
                <a href="{{ route('contact') }}" class="nav-link hidden sm:inline-block">Kontak</a>
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="nav-link hidden sm:inline-flex sm:items-center sm:gap-1.5">
                    <x-icon name="heart" class="h-3.5 w-3.5" /> Donasi
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary ml-1">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary ml-1">Daftar Gratis</a>
                @endauth
            </nav>
        </div>
    </header>

    @yield("content")

    <footer class="mt-24 hairline-t">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('img/logo.png') }}" alt="" class="h-7 w-7 object-contain">
                        <span class="text-sm font-semibold text-ink-50">{{ $siteName }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-ink-400">
                        URL shortener &amp; biolink dengan analytics. Gratis selamanya.
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-medium uppercase tracking-wider text-ink-500">Produk</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Beranda</a></li>
                        <li><a href="{{ route('bio') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Biolink</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Harga</a></li>
                        <li><a href="{{ route('docs') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Dokumentasi</a></li>
                        <li><a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-ink-300 transition-colors duration-fast hover:text-ink-50"><x-icon name="heart" class="h-3.5 w-3.5" /> Donasi</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-medium uppercase tracking-wider text-ink-500">Bantuan</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('contact') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Kontak</a></li>
                        <li><a href="{{ route('report') }}" class="inline-flex items-center gap-1.5 text-ink-300 transition-colors duration-fast hover:text-ink-50"><x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan Penyalahgunaan</a></li>
                        <li><a href="{{ route('report.bug') }}" class="inline-flex items-center gap-1.5 text-ink-300 transition-colors duration-fast hover:text-ink-50"><x-icon name="bug" class="h-3.5 w-3.5" /> Laporkan Bug/Error</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-medium uppercase tracking-wider text-ink-500">Legal</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('terms') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-ink-300 transition-colors duration-fast hover:text-ink-50">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-ink-700 pt-6 sm:flex-row">
                <p class="text-xs text-ink-500">
                    &copy; {{ date('Y') }} {{ $siteName }}. Semua hak dilindungi.
                </p>
                <p class="text-xs text-ink-500">
                    Dibuat oleh
                    <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="font-medium text-ink-300 underline decoration-ink-600 underline-offset-4 transition-colors duration-fast hover:text-ink-50 hover:decoration-ink-400">
                        Bezn Project
                    </a>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>