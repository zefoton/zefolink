<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data x-bind:class="$store.theme.dark ? 'dark' : ''">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Dashboard' }} · {{ config('app.name') }}</title>

    <script>
        // Apply theme before paint to avoid flash.
        (function () {
            const pref = localStorage.getItem('bezn-theme') || 'auto';
            const sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (pref === 'dark' || (pref === 'auto' && sysDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('theme', {
                pref: localStorage.getItem('bezn-theme') || 'auto',
                get dark() {
                    if (this.pref === 'auto') return window.matchMedia('(prefers-color-scheme: dark)').matches;
                    return this.pref === 'dark';
                },
                cycle() {
                    this.pref = this.pref === 'dark' ? 'light' : 'dark';
                    localStorage.setItem('bezn-theme', this.pref);
                },
            });
        });
    </script>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-gray-900 dark:text-gray-100">
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 transform border-r border-gray-200 bg-white transition-transform duration-200 dark:border-gray-700 dark:bg-gray-800 lg:translate-x-0">
        <div class="flex h-16 items-center gap-2 border-b border-gray-200 px-6 dark:border-gray-700">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-brand-500 to-accent-500 text-white font-bold">B</div>
            <span class="text-lg font-bold tracking-tight">Bezn<span class="text-brand-500">Link</span></span>
        </div>
        <nav class="space-y-1 p-4">
            @php $r = request()->routeIs(...); @endphp
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                <x-icon name="home" /> Dashboard
            </a>
            <a href="{{ route('shortlinks.index') }}" class="sidebar-link {{ request()->routeIs('shortlinks.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="link" /> Shortlinks
            </a>
            <a href="{{ route('analytics.index') }}" class="sidebar-link {{ request()->routeIs('analytics.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" /> Analytics
            </a>
            <a href="{{ route('domains.index') }}" class="sidebar-link {{ request()->routeIs('domains.*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="globe" /> Domain
            </a>
            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-400">Biolink</p>
            <a href="{{ route('biolink.edit') }}" class="sidebar-link {{ request()->routeIs('biolink.edit') ? 'sidebar-link-active' : '' }}">
                <x-icon name="user" /> Profil Biolink
            </a>
            <a href="{{ route('biolink.links') }}" class="sidebar-link {{ request()->routeIs('biolink.links') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" /> Kelola Link
            </a>
            <a href="{{ route('biolink.analytics') }}" class="sidebar-link {{ request()->routeIs('biolink.analytics') ? 'sidebar-link-active' : '' }}">
                <x-icon name="chart" /> Biolink Analytics
            </a>
            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-400">Akun</p>
            <a href="{{ route('settings.profile') }}" class="sidebar-link {{ request()->routeIs('settings.profile') ? 'sidebar-link-active' : '' }}">
                <x-icon name="cog" /> Profil
            </a>
            <a href="{{ route('settings.preferences') }}" class="sidebar-link {{ request()->routeIs('settings.preferences') ? 'sidebar-link-active' : '' }}">
                <x-icon name="sun" /> Preferensi
            </a>
            @if (auth()->user()->isAdmin())
                <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-red-400">Admin</p>
                <a href="{{ route('admin.index') }}" class="sidebar-link text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/20">
                    <x-icon name="cog" /> Panel Admin
                </a>
            @endif
        </nav>
    </aside>

    {{-- Main --}}
    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-200 bg-white/80 px-4 backdrop-blur dark:border-gray-700 dark:bg-gray-800/80 sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 lg:hidden">
                <x-icon name="menu" />
            </button>
            <div class="flex-1 lg:ml-2">
                <h1 class="text-base font-semibold sm:text-lg">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shortlinks.create') }}" class="btn-primary hidden sm:inline-flex">
                    <x-icon name="plus" /> Buat Link
                </a>
                <button @click="$store.theme.cycle()" title="Toggle tema" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700">
                    <span x-show="!$store.theme.dark"><x-icon name="moon" /></span>
                    <span x-show="$store.theme.dark" x-cloak><x-icon name="sun" /></span>
                </button>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 rounded-lg p-1.5 hover:bg-gray-100 dark:hover:bg-gray-700">
                        <div class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700 dark:bg-brand-900 dark:text-brand-200">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 rounded-xl border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800">
                        <div class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</div>
                        <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Pengaturan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-100 dark:hover:bg-gray-700">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     class="mb-6 flex items-start justify-between gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/30 dark:text-green-200">
                    <span>{{ session('status') }}</span>
                    <button @click="show = false" class="text-green-500">&times;</button>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
