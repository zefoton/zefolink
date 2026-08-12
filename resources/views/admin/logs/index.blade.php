@use('Illuminate\Support\Str')

@php
    $tabs = [
        'error' => ['icon' => 'alert-triangle', 'label' => 'Error', 'count' => $counts['error']],
        'system' => ['icon' => 'activity', 'label' => 'Sistem', 'count' => $counts['system']],
        'login' => ['icon' => 'key', 'label' => 'Login', 'count' => $counts['login']],
        'activity' => ['icon' => 'list', 'label' => 'Aktivitas', 'count' => $counts['activity']],
    ];
@endphp

<x-layouts.admin title="Log Sistem">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-semibold text-ink-50">Log Sistem</h2>
            <p class="mt-1 text-sm text-ink-400">
                Semua jejak sistem: error server, log sistem, login, dan aktivitas pengguna. Semua IP sudah dianonimkan.
            </p>
            <p class="mt-1 text-xs text-ink-500">
                <x-icon name="clock" class="mb-0.5 inline h-3.5 w-3.5" />
                Hanya 2 minggu (14 hari) terakhir yang ditampilkan. Log sebelum itu otomatis terhapus oleh penjadwal tanpa perlu tindakan manual.
            </p>
        </div>
    </div>

    {{-- Tab bar --}}
    <div class="mb-6 flex flex-wrap gap-1 rounded-card border border-ink-700 bg-ink-900 p-1">
        @foreach ($tabs as $tabKey => $t)
            <a href="{{ route('admin.logs', ['tab' => $tabKey]) }}"
               class="flex flex-1 items-center justify-center gap-1.5 rounded-lg px-4 py-2 text-sm font-semibold transition-colors duration-fast
                   {{ $tab === $tabKey
                       ? 'bg-ice-300 text-ink-950'
                       : 'text-ink-300 hover:text-ink-100' }}">
                <x-icon :name="$t['icon']" class="h-4 w-4" />
                {{ $t['label'] }}
                <span class="text-xs opacity-70">({{ $t['count'] }})</span>
            </a>
        @endforeach
    </div>

    <div class="mb-4 flex flex-wrap justify-end gap-2">
        <form method="GET" action="{{ route('admin.logs.download', ['type' => $tab]) }}">
            <button type="submit" class="btn-secondary text-sm">
                <x-icon name="download" class="h-4 w-4" /> Unduh Log (.log)
            </button>
        </form>
        @if ($tab === 'error')
            <form method="POST" action="{{ route('admin.logs.clear', ['type' => 'error']) }}" class="inline">
                @csrf @method('DELETE')
                <button type="button"
                        class="btn-secondary text-sm text-red-300 hover:bg-red-900/20"
                        @click="confirmDialog({
                            title: 'Hapus semua log error?',
                            message: 'Semua log error 14 hari terakhir akan dihapus permanen.',
                            danger: true,
                            callback: () => $el.closest('form').submit()
                        })">
                    <x-icon name="trash" class="h-4 w-4" /> Bersihkan Log Error
                </button>
            </form>
        @endif
    </div>

    {{-- Tab: Error logs --}}
    @if ($tab === 'error')
        <div class="space-y-3">
            @forelse ($data as $entry)
                <div class="rounded-input border border-red-900/40 bg-red-900/10 px-4 py-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="badge bg-red-900/30 text-red-300 border border-red-700/60">
                            {{ $entry['level'] }}
                        </span>
                        <span class="text-xs text-ink-500">{{ $entry['timestamp'] }}</span>
                    </div>
                    <p class="mt-2 font-mono text-sm text-red-200 break-all">{{ $entry['message'] }}</p>
                    <p class="mt-1 text-xs text-ink-500">{{ $entry['source'] }}</p>
                </div>
            @empty
                <div class="organic-card text-center text-sm text-ink-400">
                    Tidak ada error dalam 14 hari terakhir.
                </div>
            @endforelse
        </div>
    @endif

    {{-- Tab: System (site visits) --}}
    @if ($tab === 'system')
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink-800">
                <thead>
                    <tr class="table-head text-left text-xs uppercase tracking-wider">
                        <th class="px-3 py-3 font-medium">Waktu</th>
                        <th class="px-3 py-3 font-medium">Jalur</th>
                        <th class="px-3 py-3 font-medium">Perangkat</th>
                        <th class="hidden px-3 py-3 font-medium sm:table-cell">Browser / OS</th>
                        <th class="px-3 py-3 font-medium">Referrer</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-800">
                    @forelse ($data as $v)
                        <tr class="text-sm">
                            <td class="px-3 py-2 text-ink-400">{{ $v->created_at->format('d M H:i') }}</td>
                            <td class="px-3 py-2 font-mono text-ink-200 truncate max-w-[180px]">{{ $v->path }}</td>
                            <td class="px-3 py-2 text-ink-300">{{ $v->device_type }}</td>
                            <td class="hidden sm:table-cell px-3 py-2 text-ink-300">{{ $v->browser_name }} / {{ $v->os_name }}</td>
                            <td class="px-3 py-2 text-ink-400 truncate max-w-[140px]">{{ $v->referrer_domain ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-sm text-ink-400">Tidak ada data sistem.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- Tab: Login logs --}}
    @if ($tab === 'login')
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink-800">
                <thead>
                    <tr class="table-head text-left text-xs uppercase tracking-wider">
                        <th class="px-3 py-3 font-medium">Waktu</th>
                        <th class="px-3 py-3 font-medium">Pengguna</th>
                        <th class="px-3 py-3 font-medium">Email / IP</th>
                        <th class="px-3 py-3 font-medium">Status</th>
                        <th class="hidden px-3 py-3 font-medium sm:table-cell">User Agent</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-800">
                    @forelse ($data as $log)
                        <tr class="text-sm">
                            <td class="px-3 py-2 text-ink-400">{{ $log->created_at->format('d M H:i') }}</td>
                            <td class="px-3 py-2">
                                <span class="font-medium text-ink-200">{{ $log->user?->name ?? '—' }}</span>
                                @if ($log->user?->username)
                                    <span class="text-xs text-ink-500">/{{ $log->user->username }}</span>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-ink-400 truncate max-w-[160px]">
                                {{ $log->email ?? '—' }}
                                <div class="text-xs">{{ $log->ip_address ?: '—' }}</div>
                            </td>
                            <td class="px-3 py-2">
                                @if ($log->status === \App\Models\LoginLog::STATUS_SUCCESS)
                                    <span class="badge bg-emerald-900/20 border border-emerald-700/60 text-emerald-300">Berhasil</span>
                                @else
                                    <span class="badge bg-red-900/20 border border-red-700/60 text-red-300">Gagal</span>
                                @endif
                            </td>
                            <td class="hidden truncate px-3 py-2 text-xs text-ink-500 sm:table-cell">{{ Str::limit($log->user_agent, 80) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-sm text-ink-400">Belum ada log login.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    {{-- Tab: Activity logs --}}
    @if ($tab === 'activity')
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-ink-800">
                <thead>
                    <tr class="table-head text-left text-xs uppercase tracking-wider">
                        <th class="px-3 py-3 font-medium">Waktu</th>
                        <th class="px-3 py-3 font-medium">Aktor</th>
                        <th class="px-3 py-3 font-medium">Aksi</th>
                        <th class="hidden px-3 py-3 font-medium md:table-cell">Deskripsi</th>
                        <th class="px-3 py-3 font-medium">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-800">
                    @forelse ($data as $log)
                        <tr class="text-sm">
                            <td class="px-3 py-2 text-ink-400">{{ $log->created_at->format('d M H:i') }}</td>
                            <td class="px-3 py-2">
                                <span class="font-medium text-ink-200">{{ $log->user?->name ?? 'Sistem' }}</span>
                                <span class="text-xs text-ink-500">({{ $log->actorLabel() }})</span>
                            </td>
                            <td class="px-3 py-2 font-mono text-sm text-ink-300">{{ $log->action }}</td>
                            <td class="hidden px-3 py-2 text-ink-400 md:table-cell">{{ $log->description ?: '—' }}</td>
                            <td class="px-3 py-2 text-ink-500">{{ $log->ip_address ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-8 text-center text-sm text-ink-400">Belum ada aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.admin>
