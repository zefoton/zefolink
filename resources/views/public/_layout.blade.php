<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $pageTitle = $title ?? ($siteName.' - Platform Shortlink & Biolink Open-Source');
        $sectionDescription = trim($__env->yieldContent('meta_description'));
        $pageDescription = $description
            ?? ($sectionDescription !== '' ? $sectionDescription : 'mysrc - Zefolink adalah platform shortlink dan biolink open-source dari Zefoton Technologies dengan analitik klik akurat dan arsitektur self-host.');
        $canonicalBase = rtrim(\App\Support\SiteSettings::baseUrl(), '/');
        $canonicalPath = trim(request()->path(), '/');
        $canonical = $canonicalPath === '' ? $canonicalBase.'/' : $canonicalBase.'/'.$canonicalPath;
        $pageRobots = $robots ?? 'index,follow,max-snippet:-1,max-image-preview:large';
        $githubUrl = \App\Support\SiteSettings::githubUrl();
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
    <link rel="alternate" hreflang="id" href="{{ $canonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $canonical }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">

    <script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            '@id' => 'https://zefoton.com/#organization',
            'name' => 'Zefoton Technologies',
            'url' => 'https://zefoton.com',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => 'support@zefoton.com',
                'availableLanguage' => ['id', 'en'],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id' => $canonicalBase.'/#website',
            'url' => $canonicalBase.'/',
            'name' => $siteName,
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => 'https://zefoton.com/#organization'],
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

    @if (\App\Support\SiteSettings::turnstileEnabled())
        <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body data-zf-motion="public" class="min-h-screen bg-[var(--zf-canvas)] font-sans text-[var(--zf-text)] antialiased overflow-x-clip">
    {{-- Top Scroll Progress Bar --}}
    <div id="zf-scroll-progress" class="fixed top-0 left-0 right-0 z-50 h-[2px] bg-gradient-to-r from-[#3B5BFF] via-[#6B85FF] to-[#00B67A] pointer-events-none"></div>

    {{-- Sticky Header --}}
    <header x-data="{ scrolled: false, mobileOpen: false }"
            @scroll.window="scrolled = (window.scrollY > 16)"
            :class="scrolled ? 'bg-[#07090E]/95 backdrop-blur-md border-b border-[var(--zf-divider)]' : 'bg-transparent border-b border-transparent'"
            class="sticky top-0 z-40 h-16 transition-colors duration-200">
        <div class="mx-auto flex h-full max-w-[1200px] items-center justify-between gap-4 px-6">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
                <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-7 w-7 object-contain">
                <span class="font-display text-[15px] font-bold tracking-tight text-white">{{ $siteName }}</span>
                <span class="hidden sm:inline-flex items-center rounded-full border border-[#3B5BFF]/35 bg-[#3B5BFF]/12 px-2 py-0.5 font-mono text-[10px] font-medium text-[#9EB2FF]">OSS</span>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden md:flex items-center gap-1">
                <a href="{{ route('bio') }}" class="nav-link">Biolink</a>
                <a href="{{ route('pricing') }}" class="nav-link">Fitur</a>
                <a href="{{ route('docs') }}" class="nav-link">Dokumentasi</a>
                <a href="{{ route('changelog') }}" class="nav-link">Rilis</a>
                <a href="{{ route('contact') }}" class="nav-link">Kontak</a>
                <a href="{{ config('shortlink.donate_url', 'https://zefoton.com/donate-id') }}" target="_blank" rel="noopener noreferrer"
                   class="nav-link inline-flex items-center gap-1.5 text-[#34D399] hover:text-white">
                    <x-icon name="heart" class="h-3.5 w-3.5" />
                    Donasi
                </a>
                @if ($githubUrl)
                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer"
                       class="nav-link inline-flex items-center gap-1.5 text-white hover:text-[#9EB2FF]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                        </svg>
                        GitHub
                    </a>
                @endif
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.index') : route('dashboard') }}" class="btn-primary py-2 px-4 text-[13px]">
                        {{ auth()->user()->isAdmin() ? 'Console' : 'Dashboard' }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link hidden sm:inline-block">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary py-2 px-4 text-[13px]">Daftar Gratis</a>
                @endauth

                <button type="button" @click="mobileOpen = !mobileOpen"
                        aria-label="Menu navigasi"
                        class="inline-flex md:hidden h-9 w-9 items-center justify-center rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] text-[var(--zf-muted)] hover:text-white">
                    <x-icon name="menu" class="h-4 w-4" />
                </button>
            </div>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div x-show="mobileOpen" x-cloak @click.outside="mobileOpen = false"
             x-transition.opacity.duration.150ms
             class="md:hidden border-b border-[var(--zf-divider)] bg-[#07090E]/98 backdrop-blur-md px-6 py-4 space-y-2">
            <a href="{{ route('bio') }}" class="block py-2 text-sm text-[var(--zf-muted)] hover:text-white">Biolink</a>
            <a href="{{ route('pricing') }}" class="block py-2 text-sm text-[var(--zf-muted)] hover:text-white">Fitur</a>
            <a href="{{ route('docs') }}" class="block py-2 text-sm text-[var(--zf-muted)] hover:text-white">Dokumentasi</a>
            <a href="{{ route('changelog') }}" class="block py-2 text-sm text-[var(--zf-muted)] hover:text-white">Rilis</a>
            <a href="{{ route('contact') }}" class="block py-2 text-sm text-[var(--zf-muted)] hover:text-white">Kontak</a>
            <a href="{{ config('shortlink.donate_url', 'https://zefoton.com/donate-id') }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 py-2 text-sm font-medium text-[#34D399]">
                Donasi Komputasi
            </a>
            @if ($githubUrl)
                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 py-2 text-sm font-medium text-[#9EB2FF]">
                    GitHub Repository
                </a>
            @endif
            @guest
                <div class="pt-2 border-t border-[var(--zf-divider)] flex gap-2">
                    <a href="{{ route('login') }}" class="btn-secondary flex-1 py-2 text-xs">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary flex-1 py-2 text-xs">Daftar</a>
                </div>
            @endguest
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="border-t border-[var(--zf-divider)] bg-[var(--zf-canvas)]">
        <div class="mx-auto max-w-[1200px] px-6 py-14">
            <div class="grid grid-cols-2 gap-10 md:grid-cols-4">
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-6 w-6 object-contain">
                        <span class="font-display text-sm font-bold text-white">{{ $siteName }}</span>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-[var(--zf-muted)]">
                        Platform shortlink dan biolink open-source dengan analitik akurat. Bagian dari ekosistem Zefoton Technologies.
                    </p>
                </div>

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[var(--zf-dim)]">Produk</p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('bio') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Biolink</a></li>
                        <li><a href="{{ route('pricing') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Fitur</a></li>
                        <li><a href="{{ route('docs') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Dokumentasi</a></li>
                        <li><a href="{{ route('changelog') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Catatan Rilis</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[var(--zf-dim)]">Komunitas</p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <a href="{{ config('shortlink.donate_url', 'https://zefoton.com/donate-id') }}" target="_blank" rel="noopener noreferrer"
                   class="nav-link inline-flex items-center gap-1.5 text-[#34D399] hover:text-white">
                    <x-icon name="heart" class="h-3.5 w-3.5" />
                    Donasi
                </a>
                @if ($githubUrl)
                            <li><a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="text-[var(--zf-muted)] transition-colors hover:text-white">GitHub Repository</a></li>
                        @endif
                        <li><a href="{{ route('contact') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Kontak</a></li>
                        <li><a href="{{ route('report') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Laporkan Link</a></li>
                        <li><a href="{{ route('report.bug') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Laporkan Bug</a></li>
                    </ul>
                </div>

                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[var(--zf-dim)]">Legal</p>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('terms') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Ketentuan Layanan</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-[var(--zf-muted)] transition-colors hover:text-white">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-[var(--zf-divider)] pt-6 text-xs text-[var(--zf-dim)] sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $siteName }} - Open-Source Shortlink &amp; Biolink by <a href="https://zefoton.com" target="_blank" rel="noopener noreferrer" class="text-[var(--zf-muted)] underline decoration-[var(--zf-border)] underline-offset-4 hover:text-white">Zefoton Technologies</a></p>
                <p class="font-mono tabular-nums text-[var(--zf-dim)]">v{{ config('shortlink.version') }}</p>
            </div>
        </div>
    </footer>
</body>
</html>
