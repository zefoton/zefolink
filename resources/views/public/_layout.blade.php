<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        // Child views pass `title`/`description` as @extends view-data. The old
        // @yield('title') never saw those, so every page rendered the fallback.
        $pageTitle = $title ?? $siteName;
        $sectionDescription = trim($__env->yieldContent('meta_description'));
        $pageDescription = $description
            ?? ($sectionDescription !== '' ? $sectionDescription : 'Perpendek URL, buat halaman biolink, dan pantau setiap klik. mysrc.me dari Bezn Project.');
        // Canonical is derived from the admin-managed base URL, not the live
        // request, so foreign domains and proxies cannot fork the canonical set.
        $canonicalBase = rtrim(\App\Support\SiteSettings::baseUrl(), '/');
        $canonicalPath = trim(request()->path(), '/');
        $canonical = $canonicalPath === '' ? $canonicalBase.'/' : $canonicalBase.'/'.$canonicalPath;
        $pageRobots = $robots ?? 'index,follow,max-snippet:-1,max-image-preview:large';
    @endphp
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="robots" content="{{ $pageRobots }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ asset('og-image.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ asset('og-image.png') }}">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    {{-- Entity graph: Bezn Project is the publisher, mysrc.me the product. --}}
    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => 'https://beznproject.com/#organization',
            'name' => 'Bezn Project',
            'url' => 'https://beznproject.com',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => 'support@beznproject.com',
                'availableLanguage' => ['id', 'en'],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $canonicalBase.'/#website',
            'url' => $canonicalBase.'/',
            'name' => $siteName,
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => 'https://beznproject.com/#organization'],
        ],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
    </script>

    @if ($canonicalPath !== '')
        <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => $canonicalBase.'/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => $pageTitle, 'item' => $canonical],
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
        </script>
    @endif

    @stack('head')

    @if (config('turnstile.enabled'))
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif


    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-950 font-sans text-ink-50 antialiased selection:bg-ice-300/20 selection:text-ink-50">
    <header class="sticky top-0 z-40 bg-ink-950 border-b border-ink-800">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3 sm:px-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <img src="{{ asset('img/logo.png') }}" alt="" class="h-7 w-7 object-contain">
                <span class="text-sm font-semibold tracking-tight text-ink-50">{{ $siteName }}</span>
            </a>
            <nav class="flex items-center gap-1 sm:gap-2">
                <a href="{{ route('bio') }}" class="nav-link hidden sm:inline-block">Biolink</a>
                <a href="{{ route('pricing') }}" class="nav-link hidden sm:inline-block">Harga</a>
                <a href="{{ route('docs') }}" class="nav-link hidden sm:inline-block">Dokumentasi</a>
                <a href="{{ route('changelog') }}" class="nav-link hidden sm:inline-block">Catatan Rilis</a>
                <a href="{{ route('contact') }}" class="nav-link hidden sm:inline-block">Kontak</a>
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="nav-link hidden sm:inline-flex sm:items-center sm:gap-1.5 text-ink-400 hover:text-ink-100">
                    <x-icon name="heart" class="h-3.5 w-3.5" /> Donasi
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary ml-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary ml-1">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    @yield("content")

    <footer class="mt-28 border-t border-ink-800 bg-ink-950">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6">
            <div class="grid grid-cols-2 gap-8 md:grid-cols-4">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('img/logo.png') }}" alt="" class="h-6 w-6 object-contain">
                        <span class="text-sm font-semibold text-ink-50">{{ $siteName }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-ink-400">
                        URL shortener &amp; biolink platform dengan analisis klik akurat.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-ink-400">Produk</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Beranda</a></li>
                        <li><a href="{{ route('bio') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Biolink</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Harga</a></li>
                        <li><a href="{{ route('docs') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Dokumentasi</a></li>
                        <li><a href="{{ route('changelog') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Catatan Rilis</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-medium text-ink-400">Bantuan</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('contact') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Kontak</a></li>
                        <li><a href="{{ route('report') }}" class="inline-flex items-center gap-1.5 text-ink-400 transition-colors duration-fast hover:text-ink-100"><x-icon name="flag" class="h-3.5 w-3.5" /> Laporkan Link</a></li>
                        <li><a href="{{ route('report.bug') }}" class="inline-flex items-center gap-1.5 text-ink-400 transition-colors duration-fast hover:text-ink-100"><x-icon name="bug" class="h-3.5 w-3.5" /> Laporkan Bug/Error</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-xs font-medium text-ink-400">Legal</p>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('terms') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-ink-400 transition-colors duration-fast hover:text-ink-100">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-ink-800 pt-6 text-xs text-ink-400 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $siteName }} &bull; Link Shortener &amp; Bio Link by <a href="https://beznproject.com" target="_blank" rel="noopener noreferrer" class="font-medium text-ink-300 underline decoration-ink-600 underline-offset-4 transition-colors duration-fast hover:text-ink-100">Beznproject</a></p>
                <p class="text-ink-500">v{{ config('shortlink.version') }}</p>
            </div>
        </div>
    </footer>
</body>
</html>