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
    <title>{{ $title ?? 'Dashboard' }} &bull; {{ $siteName }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-950 font-sans text-ink-50 antialiased selection:bg-ice-300/20 selection:text-ink-50">

<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-ink-950/80 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 flex w-64 transform flex-col overflow-y-auto border-r border-ink-800 bg-ink-950 transition-transform duration-base ease-standard lg:translate-x-0">
        <div class="flex h-14 shrink-0 items-center gap-2.5 px-4 border-b border-ink-850">
            <img src="{{ asset('img/logo.png') }}" alt="" class="h-6 w-6 object-contain">
            <span class="text-sm font-semibold tracking-tight text-ink-50">{{ $siteName }}</span>
        </div>

        <nav class="flex-1 space-y-1 px-3 py-4">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                <x-icon name="home" class="h-4 w-4 shrink-0" /> Dashboard
            </a>
            <a href="{{ route('shortlinks.index') }}" class="sidebar-link {{ request()->routeIs('shortlinks.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="link" class="h-4 w-4 shrink-0" /> Shortlinks
            </a>
            <a href="{{ route('analytics.index') }}" class="sidebar-link {{ request()->routeIs('analytics.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" class="h-4 w-4 shrink-0" /> Analytics
            </a>

            <p class="px-3 pb-1 pt-4 text-xs font-medium text-ink-500">Biolink</p>
            <a href="{{ route('biolink.edit') }}" class="sidebar-link {{ request()->routeIs('biolink.edit') ? 'sidebar-link-active' : '' }}">
                <x-icon name="user" class="h-4 w-4 shrink-0" /> Profil Biolink
            </a>
            <a href="{{ route('biolink.links') }}" class="sidebar-link {{ request()->routeIs('biolink.links') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" class="h-4 w-4 shrink-0" /> Kelola Tautan
            </a>
            <a href="{{ route('biolink.analytics') }}" class="sidebar-link {{ request()->routeIs('biolink.analytics') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" class="h-4 w-4 shrink-0" /> Biolink Analytics
            </a>

            <p class="px-3 pb-1 pt-4 text-xs font-medium text-ink-500">Akun</p>
            <a href="{{ route('settings.profile') }}" class="sidebar-link {{ request()->routeIs('settings.profile') ? 'sidebar-link-active' : '' }}">
                <x-icon name="cog" class="h-4 w-4 shrink-0" /> Profil
            </a>
            <a href="{{ route('reports.index') }}" class="sidebar-link {{ request()->routeIs('reports.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="flag" class="h-4 w-4 shrink-0" /> Laporan
            </a>
            <a href="{{ route('dashboard.logs') }}" class="sidebar-link {{ request()->routeIs('dashboard.logs') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" class="h-4 w-4 shrink-0" /> Log Aktivitas
            </a>
            <a href="{{ config('shortlink.donate_url', 'https://zefoton.com/donate-id') }}" target="_blank" rel="noopener noreferrer" class="sidebar-link text-[#34D399] hover:text-white">
                <x-icon name="heart" class="h-4 w-4 shrink-0 text-[#00B67A]" /> Donasi
            </a>
            @if (\App\Support\SiteSettings::githubUrl())
                <a href="{{ \App\Support\SiteSettings::githubUrl() }}" target="_blank" rel="noopener noreferrer" class="sidebar-link text-[#9EB2FF] hover:text-white">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                    </svg>
                    GitHub
                </a>
            @endif
            <a href="{{ route('report') }}" class="sidebar-link">
                <x-icon name="flag" class="h-4 w-4 shrink-0" /> Laporkan Link
            </a>
            <a href="{{ route('report.bug') }}" class="sidebar-link">
                <x-icon name="bug" class="h-4 w-4 shrink-0" /> Laporkan Bug
            </a>

            @if (auth()->user()->isAdmin())
                <p class="px-3 pb-1 pt-4 text-xs font-medium text-ink-500">Administrator</p>
                <a href="{{ route('admin.index') }}" class="sidebar-link">
                    <x-icon name="cog" class="h-4 w-4 shrink-0" /> Panel Admin
                </a>
            @endif
        </nav>
    </aside>

    {{-- Main content --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-ink-800 bg-ink-950 px-4 sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="-ml-1 rounded-lg p-2 text-ink-400 transition-colors duration-fast hover:bg-ink-800 hover:text-ink-50 lg:hidden">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
            <h1 class="min-w-0 flex-1 truncate text-sm font-semibold tracking-tight text-ink-50">{{ $title ?? 'Dashboard' }}</h1>
            <div class="flex items-center gap-2">
                <a href="{{ route('shortlinks.create') }}" class="btn-primary hidden sm:inline-flex text-xs py-1.5">
                    <x-icon name="plus" class="h-3.5 w-3.5" /> Buat Link
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open"
                            class="flex h-8 w-8 items-center justify-center rounded-full border border-ink-700 bg-ink-800 text-xs font-semibold text-ink-100 hover:bg-ink-700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         x-transition.opacity.duration.100ms
                         class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-ink-800 bg-ink-900 py-1">
                        <div class="truncate px-3 py-2 text-xs text-ink-400">{{ auth()->user()->email }}</div>
                        <div class="my-1 h-px bg-ink-800"></div>
                        <a href="{{ route('settings.profile') }}" class="block px-3 py-2 text-xs text-ink-200 transition-colors hover:bg-ink-800 hover:text-ink-50">Pengaturan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-3 py-2 text-left text-xs text-red-400 transition-colors hover:bg-red-500/10">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-shell p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition.opacity
                     class="mb-6 flex items-start justify-between gap-3 rounded-lg border border-emerald-400/20 bg-emerald-400/10 px-4 py-3 text-xs text-emerald-300">
                    <span>{{ session('status') }}</span>
                    <button @click="show = false" class="text-emerald-300/70 hover:text-emerald-200">&times;</button>
                </div>
            @endif

            {{ $slot }}
        </main>

        <footer class="mx-auto max-w-shell px-4 py-6 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-2 border-t border-ink-800 pt-6 text-xs text-ink-500 sm:flex-row">
                <p>&copy; {{ date('Y') }} {{ $siteName }} &bull; Link Shortener &amp; Bio Link by <a href="https://zefoton.com" target="_blank" rel="noopener noreferrer" class="underline decoration-ink-600 hover:text-ink-200">Zefoton Technologies</a></p>
                <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-1">
                    <a href="{{ route('terms') }}" class="transition-colors hover:text-ink-200">Ketentuan</a>
                    <a href="{{ route('privacy') }}" class="transition-colors hover:text-ink-200">Privasi</a>
                    <a href="{{ route('report') }}" class="transition-colors hover:text-ink-200">Lapor Link</a>
                    <a href="{{ route('report.bug') }}" class="transition-colors hover:text-ink-200">Lapor Bug</a>
                </div>
            </div>
        </footer>
    </div>
</div>
<x-confirm-modal />
</body>
</html>
