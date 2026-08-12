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
    <title>{{ $title ?? 'Admin' }} · {{ $siteName }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-900 font-sans text-ink-50 antialiased">
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-ink-950/70 backdrop-blur-sm lg:hidden"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 transform overflow-y-auto bg-ink-950 transition-transform duration-base ease-standard lg:translate-x-0"
           style="box-shadow: inset -1px 0 0 0 #35363B;">
        <div class="flex h-14 items-center gap-2.5 px-4">
            <img src="{{ asset('img/logo.png') }}" alt="" class="h-7 w-7 object-contain">
            <span class="text-[15px] font-semibold tracking-tightest text-ink-50">Admin</span>
            <span class="badge badge-danger">Panel</span>
        </div>
        <nav class="space-y-0.5 px-3 pb-4">
            <a href="{{ route('admin.index') }}" class="sidebar-link {{ request()->routeIs('admin.index') ? 'sidebar-link-active' : '' }}"><x-icon name="home" /> Ringkasan</a>
            <a href="{{ route('admin.analytics') }}" class="sidebar-link {{ request()->routeIs('admin.analytics') ? 'sidebar-link-active' : '' }}"><x-icon name="chart" /> Analitik Situs</a>
            <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') || request()->routeIs('admin.users.create') || request()->routeIs('admin.users.show') || request()->routeIs('admin.users.edit') ? 'sidebar-link-active' : '' }}"><x-icon name="user" /> Pengguna</a>
            <a href="{{ route('admin.users.activity') }}" class="sidebar-link {{ request()->routeIs('admin.users.activity') ? 'sidebar-link-active' : '' }}"><x-icon name="activity" /> Aktivitas Pengguna</a>
            <a href="{{ route('admin.logs') }}" class="sidebar-link {{ request()->routeIs('admin.logs*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="list" /> Log Sistem
                <x-admin.nav-badge :count="$adminBadges['errors_today'] ?? 0" tone="danger" />
            </a>
            <a href="{{ route('admin.shortlinks') }}" class="sidebar-link {{ request()->routeIs('admin.shortlinks*') ? 'sidebar-link-active' : '' }}"><x-icon name="link" /> Semua Shortlink</a>
            <a href="{{ route('admin.domains') }}" class="sidebar-link {{ request()->routeIs('admin.domains*') ? 'sidebar-link-active' : '' }}"><x-icon name="globe" /> Domain</a>
            <a href="{{ route('admin.domain-requests') }}" class="sidebar-link {{ request()->routeIs('admin.domain-requests*') ? 'sidebar-link-active' : '' }}">
                <x-icon name="globe" /> <span>Req Domain</span>
                <x-admin.nav-badge :count="$adminBadges['domain_requests'] ?? 0" tone="warning" />
            </a>
            <a href="{{ route('admin.reports', ['type' => 'abuse']) }}" class="sidebar-link {{ request()->routeIs('admin.reports*') && request('type') === 'abuse' ? 'sidebar-link-active' : '' }}">
                <x-icon name="flag" /> <span>Laporan Penyalahgunaan</span>
                <x-admin.nav-badge :count="$adminBadges['reports_abuse'] ?? 0" />
            </a>
            <a href="{{ route('admin.reports', ['type' => 'bug']) }}" class="sidebar-link {{ request()->routeIs('admin.reports*') && request('type') === 'bug' ? 'sidebar-link-active' : '' }}">
                <x-icon name="bug" /> <span>Laporan Bug</span>
                <x-admin.nav-badge :count="$adminBadges['reports_bug'] ?? 0" tone="warning" />
            </a>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') && ! in_array(request('type'), ['abuse', 'bug'], true) ? 'sidebar-link-active' : '' }}">
                <x-icon name="shield" /> <span>Semua Laporan</span>
                <x-admin.nav-badge :count="$adminBadges['reports'] ?? 0" />
            </a>
            <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'sidebar-link-active' : '' }}"><x-icon name="cog" /> Pengaturan</a>
            <a href="{{ route('admin.ads') }}" class="sidebar-link {{ request()->routeIs('admin.ads*') ? 'sidebar-link-active' : '' }}"><x-icon name="eye" /> Iklan</a>
            <a href="{{ route('admin.backups') }}" class="sidebar-link {{ request()->routeIs('admin.backups*') ? 'sidebar-link-active' : '' }}"><x-icon name="download" /> Backup Database</a>
            <p class="px-3 pb-1 pt-5 text-[11px] font-medium uppercase tracking-wider text-ink-500">Navigasi</p>
            <a href="{{ route('admin.docs') }}" class="sidebar-link {{ request()->routeIs('admin.docs*') ? 'sidebar-link-active' : '' }}"><x-icon name="file-text" /> Dokumentasi Developer</a>
            <a href="{{ route('home') }}" class="sidebar-link"><x-icon name="external" /> Lihat Situs</a>
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 bg-ink-900/80 px-4 backdrop-blur-md hairline-b sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen" class="-ml-1 rounded-input p-2 text-ink-400 transition-colors duration-fast hover:bg-ink-700/50 hover:text-ink-50 lg:hidden"><x-icon name="menu" class="h-5 w-5" /></button>
            <h1 class="min-w-0 flex-1 truncate text-[15px] font-semibold tracking-tightest text-ink-50">{{ $title ?? 'Admin' }}</h1>
            <div class="flex items-center gap-2">
                <span class="badge badge-danger">ADMIN</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-secondary">Keluar</button></form>
            </div>
        </header>

        <main class="mx-auto max-w-shell p-4 sm:p-6 lg:p-8">
            @if (session('status') || session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)" x-transition.opacity
                     class="mb-6 flex items-start justify-between gap-3 rounded-card px-4 py-3 text-sm {{ session('error') ? 'bg-red-500/10 text-red-300 shadow-[inset_0_0_0_1px_rgba(248,113,113,0.20)]' : 'bg-emerald-500/10 text-emerald-300 shadow-[inset_0_0_0_1px_rgba(52,211,153,0.20)]' }}">
                    <span>{{ session('error') ?? session('status') }}</span><button @click="show = false" class="opacity-70 transition-opacity duration-fast hover:opacity-100">&times;</button>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
<x-confirm-modal />
</body>
</html>