@php
    $badge = fn (string $status) => match ($status) {
        'active' => 'bg-green-900/40 text-green-300 border border-green-700',
        'idle' => 'bg-yellow-900/40 text-yellow-300 border border-yellow-700',
        'dormant' => 'bg-red-900/40 text-red-300 border border-red-700',
        default => 'bg-gray-700 text-gray-300',
    };
@endphp

<x-layouts.admin title="Aktivitas Pengguna">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Aktivitas Pengguna</h2>
            <p class="text-sm text-gray-400">Siapa yang paling sering login, siapa yang mulai menghilang (IP dianonimkan).</p>
        </div>
        <a href="{{ route('admin.users') }}" class="btn-secondary text-sm"><x-icon name="user" class="h-4 w-4" /> Kelola Pengguna</a>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        <x-stat label="Total Pengguna" :value="number_format($stats['total'])" icon="user" accent="brand" />
        <x-stat label="Aktif 7 Hari" :value="number_format($stats['active_7d'])" icon="activity" accent="green" />
        <x-stat label="Aktif 30 Hari" :value="number_format($stats['active_30d'])" icon="clock" accent="morph" />
        <x-stat label="Dorman (>30 Hari)" :value="number_format($stats['dormant'])" icon="moon" accent="accent" />
        <x-stat label="Total Login" :value="number_format($stats['total_logins'])" icon="key" accent="blue" />
    </div>

    @php
        $tables = [
            ['title' => 'Paling Sering Login', 'desc' => 'Peringkat berdasarkan jumlah login seumur akun.', 'rows' => $mostActive, 'icon' => 'trending-up'],
            ['title' => 'Paling Jarang Login', 'desc' => 'Sudah pernah login, tapi paling sedikit.', 'rows' => $leastActive, 'icon' => 'activity'],
            ['title' => 'Login Terbaru', 'desc' => 'Akun yang paling baru masuk.', 'rows' => $recent, 'icon' => 'clock'],
            ['title' => 'Dorman (>30 Hari)', 'desc' => 'Lama tidak terlihat — kandidat pembersihan.', 'rows' => $dormant, 'icon' => 'moon'],
            ['title' => 'Belum Pernah Login', 'desc' => 'Terdaftar tapi tidak pernah masuk.', 'rows' => $neverLoggedIn, 'icon' => 'user-plus'],
        ];
    @endphp

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        @foreach ($tables as $table)
            <div class="organic-card">
                <div class="mb-4 flex items-start gap-3">
                    <x-icon :name="$table['icon']" class="mt-0.5 h-5 w-5 text-morph-400" />
                    <div>
                        <h3 class="font-semibold text-gray-100">{{ $table['title'] }}</h3>
                        <p class="text-xs text-gray-400">{{ $table['desc'] }}</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead>
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                                <th class="px-3 py-2">Pengguna</th>
                                <th class="px-3 py-2">Login</th>
                                <th class="px-3 py-2">Terakhir</th>
                                <th class="px-3 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse ($table['rows'] as $u)
                                <tr class="text-sm transition-all duration-300 hover:bg-gray-800/50">
                                    <td class="px-3 py-2">
                                        <a href="{{ route('admin.users.show', $u) }}" class="font-medium text-gray-200 hover:text-morph-400 transition-colors">{{ $u->name }}</a>
                                        <p class="font-mono text-xs text-gray-400">&#64;{{ $u->username ?? '—' }}</p>
                                    </td>
                                    <td class="px-3 py-2 text-gray-300">{{ number_format($u->login_count) }}</td>
                                    <td class="px-3 py-2 text-gray-400">
                                        {{ $u->last_login_at ? $u->last_login_at->diffForHumans() : '—' }}
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="badge {{ $badge($u->activityStatus()) }}">{{ $u->activityLabel() }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-3 py-8 text-center text-gray-400">Belum ada data.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    </div>
</x-layouts.admin>
