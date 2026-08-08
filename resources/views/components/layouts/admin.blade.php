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
<body class="font-sans antialiased bg-gray-900 text-gray-100">
<div x-data="{ sidebarOpen: false }" class="min-h-screen">
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 transform border-r border-gray-700 bg-gray-800 transition-transform duration-200 dark:border-gray-700 dark:bg-gray-800 lg:translate-x-0">
        <div class="flex h-16 items-center gap-2 border-b border-gray-700 px-6 dark:border-gray-700">
            <img src="{{ asset('img/logo.png') }}" alt="{{ $siteName }}" class="h-8 w-8 object-contain">
            <span class="text-lg font-bold tracking-tight">Admin<span class="text-red-500">Panel</span></span>
        </div>
        <nav class="space-y-1 p-4">
            <a href="{{ route('admin.index') }}" class="sidebar-link {{ request()->routeIs('admin.index') ? 'sidebar-link-active' : '' }}"><x-icon name="home" /> Ringkasan</a>
            <a href="{{ route('admin.analytics') }}" class="sidebar-link {{ request()->routeIs('admin.analytics') ? 'sidebar-link-active' : '' }}"><x-icon name="chart" /> Analitik Situs</a>
            <a href="{{ route('admin.users') }}" class="sidebar-link {{ request()->routeIs('admin.users') || request()->routeIs('admin.users.create') || request()->routeIs('admin.users.show') || request()->routeIs('admin.users.edit') ? 'sidebar-link-active' : '' }}"><x-icon name="user" /> Pengguna</a>
            <a href="{{ route('admin.users.activity') }}" class="sidebar-link {{ request()->routeIs('admin.users.activity') ? 'sidebar-link-active' : '' }}"><x-icon name="activity" /> Aktivitas Pengguna</a>
            <a href="{{ route('admin.shortlinks') }}" class="sidebar-link {{ request()->routeIs('admin.shortlinks*') ? 'sidebar-link-active' : '' }}"><x-icon name="link" /> Semua Shortlink</a>
            <a href="{{ route('admin.domains') }}" class="sidebar-link {{ request()->routeIs('admin.domains*') ? 'sidebar-link-active' : '' }}"><x-icon name="globe" /> Domain</a>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ request()->routeIs('admin.reports*') ? 'sidebar-link-active' : '' }}"><x-icon name="shield" /> Laporan</a>
            <a href="{{ route('admin.settings') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'sidebar-link-active' : '' }}"><x-icon name="cog" /> Pengaturan</a>
            <a href="{{ route('admin.backups') }}" class="sidebar-link {{ request()->routeIs('admin.backups*') ? 'sidebar-link-active' : '' }}"><x-icon name="download" /> Backup Database</a>
            <p class="px-3 pt-4 pb-1 text-xs font-semibold uppercase tracking-wider text-gray-400">Navigasi</p>
            <a href="{{ route('admin.docs') }}" class="sidebar-link {{ request()->routeIs('admin.docs*') ? 'sidebar-link-active' : '' }}"><x-icon name="file-text" /> Dokumentasi Developer</a>
            <a href="{{ route('home') }}" class="sidebar-link"><x-icon name="external" /> Lihat Situs</a>
        </nav>
    </aside>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between border-b border-gray-700 bg-gray-800/80 px-4 backdrop-blur dark:border-gray-700 dark:bg-gray-800/80 sm:px-6">
            <button @click="sidebarOpen = !sidebarOpen" class="rounded-lg p-2 text-gray-400 hover:bg-gray-700 dark:hover:bg-gray-700 lg:hidden"><x-icon name="menu" /></button>
            <h1 class="flex-1 text-base font-semibold lg:ml-2 sm:text-lg">{{ $title ?? 'Admin' }}</h1>
            <div class="flex items-center gap-2">
                <span class="badge bg-red-900/40 text-red-400">ADMIN</span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-secondary">Keluar</button></form>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            @if (session('status') || session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 8000)"
                     class="mb-6 flex items-start justify-between gap-3 rounded-xl border px-4 py-3 text-sm {{ session('error') ? 'border-red-700 bg-red-900/30 text-red-300' : 'border-green-700 bg-green-900/30 text-green-300' }}">
                    <span>{{ session('error') ?? session('status') }}</span><button @click="show = false">&times;</button>
                </div>
            @endif
            {{ $slot }}
        </main>
    </div>
</div>
<x-confirm-modal />
</body>
</html>