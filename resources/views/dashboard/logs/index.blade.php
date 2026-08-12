@use('App\Models\LoginLog')

<x-layouts.dashboard title="Log Aktivitas">
    <div x-data="{ tab: 'login' }" class="mx-auto max-w-3xl space-y-6">
        <div class="organic-card">
            <h1 class="text-xl font-semibold text-ink-50">Log Aktivitas Saya</h1>
            <p class="mt-1 text-sm text-ink-400">
                Riwayat login dan aktivitas akun kamu. Semua IP sudah dianonimkan.
            </p>
            <p class="mt-1 text-xs text-ink-500">
                <x-icon name="clock" class="mb-0.5 inline h-3.5 w-3.5" />
                Log disimpan otomatis selama 14 hari (2 minggu) lalu dihapus.
            </p>
        </div>

        {{-- Tab bar --}}
        <div class="flex gap-1 rounded-card border border-ink-700 bg-ink-900 p-1">
            <button type="button"
                    @click="tab = 'login'"
                    :class="tab === 'login' ? 'bg-ice-300 text-ink-950' : 'text-ink-300 hover:text-ink-100'"
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors duration-fast">
                <x-icon name="key" class="h-4 w-4" /> Login ({{ $loginLogs->count() }})
            </button>
            <button type="button"
                    @click="tab = 'activity'"
                    :class="tab === 'activity' ? 'bg-ice-300 text-ink-950' : 'text-ink-300 hover:text-ink-100'"
                    class="flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors duration-fast">
                <x-icon name="list" class="h-4 w-4" /> Aktivitas ({{ $activityLogs->count() }})
            </button>
        </div>

        {{-- Tab: Login logs --}}
        <div x-show="tab === 'login'" x-cloak class="organic-card">
            <h2 class="mb-4 font-semibold text-ink-100">Riwayat Login</h2>

            @forelse ($loginLogs as $log)
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-input bg-ink-900 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            @if ($log->status === LoginLog::STATUS_SUCCESS)
                                <span class="badge bg-emerald-900/20 border border-emerald-700/60 text-emerald-300">Berhasil</span>
                            @else
                                <span class="badge bg-red-900/20 border border-red-700/60 text-red-300">Gagal</span>
                            @endif
                            <span class="text-xs text-ink-500">{{ $log->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if ($log->ip_address)
                            <p class="mt-0.5 text-xs text-ink-400">{{ $log->ip_address }}</p>
                        @endif
                        @if ($log->user_agent)
                            <p class="mt-0.5 truncate text-[10px] text-ink-500" title="{{ $log->user_agent }}">
                                {{ \Illuminate\Support\Str::limit($log->user_agent, 80) }}
                            </p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-ink-400">Belum ada log login.</p>
            @endforelse
        </div>

        {{-- Tab: Activity logs --}}
        <div x-show="tab === 'activity'" x-cloak class="organic-card">
            <h2 class="mb-4 font-semibold text-ink-100">Aktivitas Akun</h2>

            @forelse ($activityLogs as $log)
                <div class="flex flex-wrap items-center justify-between gap-2 rounded-input bg-ink-900 px-4 py-3">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-xs text-ice-300">{{ $log->action }}</span>
                            <span class="text-xs text-ink-500">{{ $log->created_at->format('d M Y H:i') }}</span>
                        </div>
                        @if ($log->description)
                            <p class="mt-0.5 text-sm text-ink-300">{{ $log->description }}</p>
                        @endif
                        @if ($log->ip_address)
                            <p class="mt-0.5 text-xs text-ink-500">{{ $log->ip_address }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-ink-400">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</x-layouts.dashboard>
