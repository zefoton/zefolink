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
    <title>{{ $title ?? 'Dashboard' }} · {{ $siteName }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-900 font-sans text-ink-50 antialiased">

<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-ink-950/70 backdrop-blur-sm lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 transform flex-col overflow-y-auto bg-ink-950 transition-transform duration-base ease-standard lg:translate-x-0"
           style="box-shadow: inset -1px 0 0 0 #35363B;">
        <div class="flex h-14 shrink-0 items-center gap-2.5 px-4">
            <img src="{{ asset('img/logo.png') }}" alt="" class="h-7 w-7 object-contain">
            <span class="text-[15px] font-semibold tracking-tightest text-ink-50">{{ $siteName }}</span>
        </div>

        <nav class="flex-1 space-y-0.5 px-3 pb-4">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                <x-icon name="home" class="h-4 w-4 shrink-0" /> Dashboard
            </a>
            <a href="{{ route('shortlinks.index') }}" class="sidebar-link {{ request()->routeIs('shortlinks.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="link" class="h-4 w-4 shrink-0" /> Shortlinks
            </a>
            <a href="{{ route('analytics.index') }}" class="sidebar-link {{ request()->routeIs('analytics.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" class="h-4 w-4 shrink-0" /> Analytics
            </a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('domains.index') }}" class="sidebar-link {{ request()->routeIs('domains.*') ? 'sidebar-link-active' : '' }}">
                    <x-icon name="globe" class="h-4 w-4 shrink-0" /> Domain
                </a>
            @endif

            <p class="px-3 pb-1 pt-5 text-[11px] font-medium uppercase tracking-wider text-ink-500">Biolink</p>
            <a href="{{ route('biolink.edit') }}" class="sidebar-link {{ request()->routeIs('biolink.edit') ? 'sidebar-link-active' : '' }}">
                <x-icon name="user" class="h-4 w-4 shrink-0" /> Profil Biolink
            </a>
            <a href="{{ route('biolink.links') }}" class="sidebar-link {{ request()->routeIs('biolink.links') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" class="h-4 w-4 shrink-0" /> Kelola Link
            </a>
            <a href="{{ route('biolink.analytics') }}" class="sidebar-link {{ request()->routeIs('biolink.analytics') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" class="h-4 w-4 shrink-0" /> Biolink Analytics
            </a>

            <p class="px-3 pb-1 pt-5 text-[11px] font-medium uppercase tracking-wider text-ink-500">Akun</p>
            <a href="{{ route('settings.profile') }}" class="sidebar-link {{ request()->routeIs('settings.profile') ? 'sidebar-link-active' : '' }}">
                <x-icon name="cog" class="h-4 w-4 shrink-0" /> Profil
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="flag" class="h-4 w-4 shrink-0" /> Laporan
            </a>
            <a href="{{ route('domain-requests.index') }}" class="sidebar-link {{ request()->routeIs('domain-requests.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="globe" class="h-4 w-4 shrink-0" /> Req Domain
            </a>
            <a href="{{ route('user-domains.index') }}" class="sidebar-link {{ request()->routeIs('user-domains.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="globe" class="h-4 w-4 shrink-0" /> Domain Saya
            </a>
            <a href="{{ route('dashboard.logs') }}" class="sidebar-link {{ request()->routeIs('dashboard.logs') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" class="h-4 w-4 shrink-0" /> Log Aktivitas
            </a>
            <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="sidebar-link">
                <x-icon name="heart" class="h-4 w-4 shrink-0 text-iris-200" /> Donasi
            </a>
            <a href="{{ route('report') }}" class="sidebar-link">
                <x-icon name="flag" class="h-4 w-4 shrink-0" /> Laporkan Penyalahgunaan
            </a>
            <a href="{{ route('report.bug') }}" class="sidebar-link">
                <x-icon name="bug" class="h-4 w-4 shrink-0" /> Laporkan Bug/Error
            </a>

            @if (auth()->user()->isAdmin())
                <p class="px-3 pb-1 pt-5 text-[11px] font-medium uppercase tracking-wider text-ink-500">Admin</p>
                <a href="{{ route('admin.index') }}" class="sidebar-link">
                    <x-icon name="cog" class="h-4 w-4 shrink-0" /> Panel Admin
                </a>
            @endif
        </nav>
    </aside>

    {{-- Main content --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 bg-ink-900/80 px-4 backdrop-blur-md hairline-b sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="-ml-1 rounded-input p-2 text-ink-400 transition-colors duration-fast hover:bg-ink-700/50 hover:text-ink-50 lg:hidden">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
            <h1 class="min-w-0 flex-1 truncate text-[15px] font-semibold tracking-tightest text-ink-50">{{ $title ?? 'Dashboard' }}</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('shortlinks.create') }}" class="btn-primary hidden sm:inline-flex">
                    <x-icon name="plus" class="h-4 w-4" /> Buat Link
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex h-8 w-8 items-center justify-center rounded-full bg-ink-700 text-xs font-semibold text-ink-100 transition-colors duration-fast hover:bg-ink-600">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         x-transition.opacity.duration.100ms
                         class="absolute right-0 mt-2 w-52 overflow-hidden rounded-card bg-ink-800 py-1 shadow-hairline shadow-lift">
                        <div class="truncate px-3 py-2 text-xs text-ink-400">{{ auth()->user()->email }}</div>
                        <div class="my-1 h-px bg-ink-700"></div>
                        <a href="{{ route('settings.profile') }}" class="block px-3 py-2 text-sm text-ink-200 transition-colors duration-fast hover:bg-ink-700/60 hover:text-ink-50">Pengaturan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-3 py-2 text-left text-sm text-red-300 transition-colors duration-fast hover:bg-red-500/10">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-shell p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition.opacity
                     class="mb-6 flex items-start justify-between gap-3 rounded-card bg-ice-300/10 px-4 py-3 text-sm text-ice-200 shadow-[inset_0_0_0_1px_rgba(178,213,255,0.18)]">
                    <span>{{ session('status') }}</span>
                    <button @click="show = false" class="text-ice-300/70 transition-colors duration-fast hover:text-ice-200">&times;</button>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="mx-auto max-w-shell px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-2 border-t border-ink-700 pt-6 text-xs text-ink-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $siteName }} — URL shortener &amp; biolink.</p>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                    <a href="{{ route('terms') }}" class="transition-colors duration-fast hover:text-ink-200">Ketentuan Layanan</a>
                    <a href="{{ route('privacy') }}" class="transition-colors duration-fast hover:text-ink-200">Kebijakan Privasi</a>
                    <a href="{{ route('report') }}" class="transition-colors duration-fast hover:text-ink-200">Laporkan</a>
                    <a href="{{ route('report.bug') }}" class="transition-colors duration-fast hover:text-ink-200">Laporkan Bug</a>
                </div>
            </div>
        </footer>
    </div>
</div>
<x-confirm-modal />
</body>
</html>
