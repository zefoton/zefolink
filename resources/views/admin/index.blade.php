<x-layouts.admin title="Ringkasan Admin">
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-3">
        <x-stat label="Total Pengguna" :value="number_format($stats['users'])" icon="user" accent="brand" />
        <x-stat label="Admin" :value="number_format($stats['admins'])" icon="cog" accent="red" />
        <x-stat label="Total Shortlink" :value="number_format($stats['shortlinks'])" icon="link" accent="green" />
        <x-stat label="Total Biolink" :value="number_format($stats['biolinks'])" icon="globe" accent="accent" />
        <x-stat label="Total Klik" :value="number_format($stats['clicks'])" icon="chart" accent="blue" />
        <x-stat label="Klik Hari Ini" :value="number_format($stats['clicks_today'])" icon="eye" accent="purple" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold">Pengguna Terbaru</h2>
                <a href="{{ route('admin.users') }}" class="text-sm text-brand-600 hover:underline">Lihat semua</a>
            </div>
            <div class="space-y-3">
                @foreach ($recentUsers as $u)
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <a href="{{ route('admin.users.show', $u) }}" class="truncate font-medium hover:text-brand-600">{{ $u->name }}</a>
                            <p class="truncate text-xs text-gray-400">{{ $u->email }} · &#64;{{ $u->username ?? '—' }}</p>
                        </div>
                        <span class="badge {{ $u->isAdmin() ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }} uppercase">{{ $u->role }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card">
            <h2 class="mb-4 font-semibold">Shortlink Terpopuler</h2>
            <div class="space-y-3">
                @foreach ($topLinks as $link)
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-brand-600">/{{ $link->short_code }}</p>
                            <p class="truncate text-xs text-gray-400">oleh {{ $link->user?->email ?? 'N/A' }}</p>
                        </div>
                        <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">{{ $link->click_count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.admin>
