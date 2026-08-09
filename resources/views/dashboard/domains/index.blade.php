<x-layouts.dashboard title="Kelola Domain">
    <div class="mx-auto max-w-3xl space-y-6">

        @if (session('status'))
            <div class="rounded-xl border border-emerald-700/60 bg-emerald-900/20 px-4 py-3 text-sm text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        {{-- Admin: Full Domain Management --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-xl font-medium tracking-tightest text-ink-50">Kelola Domain</h1>
                    <p class="mt-1 text-sm text-ink-400">
                        Tambah dan kelola domain sistem (tersedia untuk semua user) maupun custom domain pengguna.
                    </p>
                </div>
            </div>

            {{-- System Domains Section --}}
            <div class="organic-card">
                <h2 class="mb-3 flex items-center gap-2 font-semibold text-ink-100">
                    <svg class="h-5 w-5 text-ice-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                    </svg>
                    Domain Sistem (Utama)
                </h2>
                <p class="mb-3 text-xs text-ink-400">
                    Domain ini tersedia untuk semua user. Tandai salah satu sebagai <strong class="text-ink-200">utama</strong> untuk digunakan sebagai default shortlink domain.
                </p>

                <form method="POST" action="{{ route('domains.store') }}" class="space-y-3">
                    @csrf
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <select name="scheme" class="input sm:w-32">
                            <option value="https">https://</option>
                            <option value="http">http://</option>
                        </select>
                        <input type="text" name="host" value="{{ old('host') }}" required
                               placeholder="beznlink.xyz" class="input flex-1 font-mono">
                        <label class="flex items-center gap-2 whitespace-nowrap text-sm text-ink-300">
                            <input type="checkbox" name="is_primary" value="1" {{ old('is_primary') ? 'checked' : '' }} class="rounded bg-ink-900 text-ice-300">
                            Utama
                        </label>
                        <button type="submit" class="btn-primary whitespace-nowrap">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/>
                            </svg>
                            Tambah
                        </button>
                    </div>
                    <p class="text-xs text-ink-400">
                        Biarkan <strong class="text-ink-200">Pemilik</strong> kosong untuk menambahkan sebagai domain sistem.
                    </p>
                    <x-input-error :messages="$errors->get('host')" />
                </form>
            </div>

            {{-- All Domains List --}}
            <div class="space-y-3">
                @forelse ($domains as $domain)
                    <div class="organic-card">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="flex items-center gap-2 font-mono font-medium text-ice-300">
                                    {{ $domain->baseUrl() }}
                                    @if ($domain->is_primary)
                                        <span class="badge bg-ice-300 text-ink-950 text-[10px]">UTAMA</span>
                                    @endif
                                    @if ($domain->isSystem())
                                        <span class="badge bg-ink-700 text-ink-200 text-[10px]">SISTEM</span>
                                    @endif
                                </p>
                                <p class="mt-0.5 text-xs text-ink-400">
                                    Pemilik: {{ $domain->user->name ?? 'Semua User (Sistem)' }} ({{ $domain->user->email ?? '—' }})
                                </p>
                                @if ($domain->is_verified)
                                    <span class="badge bg-emerald-900/20 text-emerald-300 border border-emerald-700/60"><x-icon name="check" class="inline mr-1 h-3.5 w-3.5" /> Terverifikasi</span>
                                @else
                                    <span class="badge bg-amber-900/20 text-amber-300 border border-amber-700/60">Menunggu verifikasi</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                @if (! $domain->is_verified && ! $domain->isSystem())
                                    <form method="POST" action="{{ route('domains.verify', $domain) }}">
                                        @csrf
                                        <button class="btn-secondary text-sm">Verifikasi</button>
                                    </form>
                                @endif
                                @if (! $domain->is_primary)
                                    <form method="POST" action="{{ route('domains.set-primary', $domain) }}">
                                        @csrf
                                        <button class="btn-secondary text-sm">Jadikan Utama</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('domains.destroy', $domain) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="rounded-lg p-1.5 text-ink-400 transition-colors duration-fast hover:bg-red-900/20 hover:text-red-400" title="Hapus"
                                            @click="confirmDialog({ title: 'Hapus domain?', message: 'Domain {{ $domain->domain }} akan dihapus. Shortlink terkait akan kembali ke domain utama.', danger: true, callback: () => $el.closest('form').submit() })">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        @unless ($domain->is_verified || $domain->isSystem())
                            <div class="mt-4">
                                @include('dashboard.domain-requests._dns-guide', [
                                    'domain' => $domain,
                                    'mainDomain' => \App\Support\SiteSettings::baseUrl(),
                                ])
                            </div>
                        @endunless
                    </div>
                @empty
                    <div class="organic-card text-center text-sm text-ink-400">
                        Belum ada domain. Tambahkan domain sistem di atas.
                    </div>
                @endforelse
            </div>
    </div>
</x-layouts.dashboard>