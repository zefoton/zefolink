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

{{-- Morphic sidebar with adaptive states --}}
<div x-data="{ sidebarOpen: false, sidebarMorph: false }" class="min-h-screen">
    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-gray-900/40 backdrop-blur-sm lg:hidden transition-all duration-500"></div>

    {{-- Sidebar — morphs between compact and expanded --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-72 transform border-r border-morph-200/60 bg-gradient-to-b from-white/90 via-white/70 to-morph-50/80 transition-all duration-700 ease-out dark:border-gray-700 dark:from-gray-800/90 dark:via-gray-800/70 dark:to-gray-900/80 lg:translate-x-0 shadow-morph backdrop-blur-md"
           @mouseenter="sidebarMorph = true" @mouseleave="sidebarMorph = false"
           :class="sidebarMorph ? 'w-80 shadow-morph-lg' : 'w-72'">
        {{-- Logo area --}}
        <div class="flex h-16 items-center gap-3 border-b border-morph-200/40 px-6 dark:border-gray-700">
            <div class="relative flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-morph-500 to-brand-500 text-white font-bold shadow-morph animate-morph">
                <span class="relative z-10 text-lg">B</span>
                <div class="absolute inset-0 rounded-2xl bg-gradient-to-br from-white/20 to-transparent"></div>
            </div>
            <div class="flex flex-col transition-all duration-500" :class="sidebarMorph ? 'opacity-100 translate-x-0' : 'opacity-80'">
                <span class="text-lg font-bold tracking-tight">Bezn<span class="text-gradient-morph">Link</span></span>
                <span class="text-xs text-morph-500/70 dark:text-morph-400/70 font-medium">Morphic Dashboard</span>
            </div>
        </div>

        {{-- Adaptive nav --}}
        <nav class="space-y-1.5 p-4">
            @php $r = request()->routeIs(...); @endphp
            <a href="{{ route('dashboard') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="home" class="h-4 w-4" />
                </span>
                <span class="font-medium">Dashboard</span>
            </a>
            <a href="{{ route('shortlinks.index') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('shortlinks.*') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="link" class="h-4 w-4" />
                </span>
                <span class="font-medium">Shortlinks</span>
            </a>
            <a href="{{ route('analytics.index') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('analytics.*') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="chart" class="h-4 w-4" />
                </span>
                <span class="font-medium">Analytics</span>
            </a>
            <a href="{{ route('domains.index') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('domains.*') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="globe" class="h-4 w-4" />
                </span>
                <span class="font-medium">Domain</span>
            </a>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-morph-400 dark:text-morph-500">Biolink</p>
            <a href="{{ route('biolink.edit') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('biolink.edit') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="user" class="h-4 w-4" />
                </span>
                <span class="font-medium">Profil Biolink</span>
            </a>
            <a href="{{ route('biolink.links') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('biolink.links') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="list" class="h-4 w-4" />
                </span>
                <span class="font-medium">Kelola Link</span>
            </a>
            <a href="{{ route('biolink.analytics') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('biolink.analytics') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="chart" class="h-4 w-4" />
                </span>
                <span class="font-medium">Biolink Analytics</span>
            </a>

            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-morph-400 dark:text-morph-500">Akun</p>
            <a href="{{ route('settings.profile') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('settings.profile') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="cog" class="h-4 w-4" />
                </span>
                <span class="font-medium">Profil</span>
            </a>
            <a href="{{ route('settings.preferences') }}" class="sidebar-morph sidebar-link {{ request()->routeIs('settings.preferences') ? 'sidebar-link-active' : '' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-nature-100 dark:bg-gray-700">
                    <x-icon name="sun" class="h-4 w-4" />
                </span>
                <span class="font-medium">Preferensi</span>
            </a>
            @if (auth()->user()->isAdmin())
                <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-red-500">Admin</p>
                <a href="{{ route('admin.index') }}" class="sidebar-morph sidebar-link text-red-600 hover:bg-red-50 hover:text-red-700 dark:text-red-400 dark:hover:bg-red-900/20">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-100 dark:bg-red-900/30">
                        <x-icon name="cog" class="h-4 w-4" />
                    </span>
                    <span class="font-medium">Panel Admin</span>
                </a>
            @endif
        </nav>
    </aside>

    {{-- Main content with morphic background --}}
    <div class="lg:pl-72">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-morph-200/50 bg-white/60 px-4 backdrop-blur-xl dark:border-gray-700 dark:bg-gray-900/60 sm:px-6 transition-all duration-500">
            <button @click="sidebarOpen = !sidebarOpen" class="rounded-xl p-2 text-morph-500 hover:bg-morph-50 dark:hover:bg-gray-800 lg:hidden transition-all duration-300">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
            <div class="flex-1 lg:ml-4">
                <h1 class="text-base font-semibold sm:text-lg text-gradient-morph">{{ $title ?? 'Dashboard' }}</h1>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('shortlinks.create') }}" class="btn-morph hidden sm:inline-flex">
                    <x-icon name="plus" class="h-4 w-4" /> Buat Link
                </a>
                <button @click="$store.theme.cycle()" title="Toggle tema" class="rounded-xl p-2 text-morph-500 hover:bg-morph-50 dark:hover:bg-gray-800 transition-all duration-300">
                    <span x-show="!$store.theme.dark"><x-icon name="moon" class="h-5 w-5" /></span>
                    <span x-show="$store.theme.dark" x-cloak><x-icon name="sun" class="h-5 w-5" /></span>
                </button>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center gap-2 rounded-xl p-1.5 hover:bg-morph-50 dark:hover:bg-gray-800 transition-all duration-300">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-morph-400 to-brand-500 text-sm font-bold text-white shadow-morph">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </button>
                    <div x-show="open" x-cloak @click.outside="open = false"
                         class="absolute right-0 mt-2 w-48 rounded-2xl border border-morph-200/60 bg-white/90 py-1 shadow-morph backdrop-blur-md dark:border-gray-700 dark:bg-gray-800/90">
                        <div class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</div>
                        <a href="{{ route('settings.profile') }}" class="block px-4 py-2 text-sm hover:bg-morph-50 dark:hover:bg-gray-700 transition-colors">Pengaturan</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="relative p-4 sm:p-6 lg:p-8">
            {{-- Morphic ambient background --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden">
                <div class="absolute -right-32 top-20 h-80 w-80 animate-blob-morph bg-gradient-to-br from-morph-200/30 to-brand-200/20 blur-3xl"></div>
                <div class="absolute -left-32 bottom-20 h-96 w-96 animate-morph-grow bg-gradient-to-tr from-brand-200/30 to-morph-200/20 blur-3xl" style="animation-delay: -7s;"></div>
            </div>

            @if (session('status'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)"
                     class="mb-6 flex items-start justify-between gap-3 rounded-2xl border border-morph-200 bg-morph-50/80 px-4 py-3 text-sm text-morph-800 dark:border-morph-700 dark:bg-morph-900/30 dark:text-morph-200 backdrop-blur-sm morph-transition">
                    <span>{{ session('status') }}</span>
                    <button @click="show = false" class="text-morph-500 hover:text-morph-700">&times;</button>
                </div>
            @endif

            <div class="relative z-10">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>