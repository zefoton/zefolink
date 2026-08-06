<x-layouts.admin title="Ringkasan Admin">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
        <x-stat label="Total Pengguna" :value="number_format($stats['users'])" icon="user" accent="brand" />
        <x-stat label="Admin" :value="number_format($stats['admins'])" icon="cog" accent="red" />
        <x-stat label="Total Shortlink" :value="number_format($stats['shortlinks'])" icon="link" accent="green" />
        <x-stat label="Total Biolink" :value="number_format($stats['biolinks'])" icon="globe" accent="accent" />
        <x-stat label="Total Klik" :value="number_format($stats['clicks'])" icon="chart" accent="blue" />
        <x-stat label="Klik Hari Ini" :value="number_format($stats['clicks_today'])" icon="eye" accent="purple" />
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 organic-card">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-morph-600/20 text-morph-400">
                <x-icon name="globe" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-gray-400">Domain utama (base URL shortlink)</p>
                <p class="font-mono text-base font-semibold text-morph-300">{{ \App\Support\SiteSettings::baseUrl() }}</p>
            </div>
        </div>
        <a href="{{ route('admin.domains') }}" class="btn-secondary text-sm">Kelola Domain</a>
    </div>

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 organic-card">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-nature-600/20 text-nature-400">
                <x-icon name="download" class="h-5 w-5" />
            </div>
            <div>
                <p class="text-xs text-gray-400">Backup database (format PostgreSQL custom, restore via <code class="font-mono text-gray-300">./restore.sh</code>)</p>
                <p class="font-mono text-base font-semibold text-nature-300">Unduh dump terbaru</p>
            </div>
        </div>
        <a href="{{ route('admin.backup') }}" class="btn-nature text-sm"><x-icon name="download" class="h-4 w-4" /> Unduh Backup</a>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold text-nature-800 dark:text-bio-100">Pengguna Terbaru</h2>
                <a href="{{ route('admin.users') }}" class="text-sm text-morph-400 hover:text-morph-300 transition-colors">Lihat semua</a>
            </div>

            <div class="space-y-3">
                @foreach ($recentUsers as $u)
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <a href="{{ route('admin.users.show', $u) }}" class="truncate font-medium text-gray-200 hover:text-morph-400 transition-colors">{{ $u->name }}</a>
                            <p class="truncate text-xs text-gray-400">{{ $u->email }} · &#64;{{ $u->username ?? '—' }}</p>
                        </div>
                        <span class="badge {{ $u->isAdmin() ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-gray-700 text-gray-300' }} uppercase">{{ $u->role }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Shortlink Terpopuler</h2>
            <div class="space-y-3">
                @foreach ($topLinks as $link)
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-morph-400">{{ $link->shortUrl() }}</p>
                            <p class="truncate text-xs text-gray-400">oleh {{ $link->user?->email ?? 'N/A' }}</p>
                        </div>
                        <span class="badge bg-morph-900/40 text-morph-300 border border-morph-700">{{ number_format($link->click_count) }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.admin>