<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield("title", config("app.name"))</title>
    <script>
        (function () {
            const pref = localStorage.getItem('bezn-theme') || 'auto';
            if (pref === 'dark' || (pref === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900 dark:bg-gray-900 dark:text-gray-100">
    <header class="sticky top-0 z-20 border-b border-gray-100 bg-white/80 backdrop-blur dark:border-gray-800 dark:bg-gray-900/80">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-brand-500 to-accent-500 text-white shadow-sm">
                    <x-icon name="zap" class="h-5 w-5" />
                </div>
                <span class="text-lg font-bold">Bezn<span class="text-brand-500">Link</span></span>
            </a>
            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('docs') }}" class="hidden font-medium text-gray-600 hover:text-brand-600 dark:text-gray-300 sm:inline">Dokumentasi</a>
                <a href="{{ route('pricing') }}" class="hidden font-medium text-gray-600 hover:text-brand-600 dark:text-gray-300 sm:inline">Harga</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-gray-600 hover:text-brand-600 dark:text-gray-300">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar Gratis</a>
                @endauth
            </nav>
        </div>
    </header>

    @yield("content")

    <footer class="border-t border-gray-100 py-10 text-center text-sm text-gray-400 dark:border-gray-800">
        <p>⚡ BeznLink — Shortlink & Biolink minimalis dengan analytics mendalam.</p>
        <nav class="mt-3 flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
            <a href="{{ route('docs') }}" class="hover:text-brand-600">Dokumentasi</a>
            <a href="{{ route('pricing') }}" class="hover:text-brand-600">Harga</a>
            <a href="{{ route('privacy') }}" class="hover:text-brand-600">Kebijakan Privasi</a>
            <a href="{{ route('terms') }}" class="hover:text-brand-600">Ketentuan Layanan</a>
            <a href="{{ route('report') }}" class="hover:text-brand-600">Laporkan Penyalahgunaan</a>
        </nav>
        <p class="mt-3">© {{ date('Y') }} BeznLink. Dibuat dengan Laravel · <a href="mailto:support@beznproject.com" class="hover:text-brand-600">support@beznproject.com</a></p>
    </footer>
</body>
</html>
