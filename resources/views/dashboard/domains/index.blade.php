<x-layouts.dashboard title="Kelola Domain">
    <div class="mx-auto max-w-3xl space-y-6">

        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($isAdmin)
            {{-- Admin: Full Domain Management --}}
            <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-100">Kelola Domain</h1>
                    <p class="mt-1 text-sm text-gray-400">
                        Tambah dan kelola domain sistem (tersedia untuk semua user) maupun custom domain pengguna.
                    </p>
                </div>
            </div>

            {{-- System Domains Section --}}
            <div class="organic-card">
                <h2 class="mb-3 font-semibold text-gray-100 flex items-center gap-2">
                    <svg class="h-5 w-5 text-morph-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="2" x2="22" y1="12" y2="12"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                    </svg>
                    Domain Sistem (Utama)
                </h2>
                <p class="mb-3 text-xs text-gray-400">
                    Domain ini tersedia untuk semua user. Tandai salah satu sebagai <strong class="text-gray-200">utama</strong> untuk digunakan sebagai default shortlink domain.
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
                        <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                            <input type="checkbox" name="is_primary" value="1" {{ old('is_primary') ? 'checked' : '' }} class="rounded border-gray-600 text-morph-500 bg-gray-700">
                            Utama
                        </label>
                        <button type="submit" class="btn-morph whitespace-nowrap">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/>
                            </svg>
                            Tambah
                        </button>
                    </div>
                    <p class="text-xs text-gray-400">
                        Biarkan <strong class="text-gray-300">Pemilik</strong> kosong untuk menambahkan sebagai domain sistem.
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
                                <p class="font-mono font-medium text-morph-300 flex items-center gap-2">
                                    {{ $domain->baseUrl() }}
                                    @if ($domain->is_primary)
                                        <span class="badge bg-morph-600 text-white text-[10px]">UTAMA</span>
                                    @endif
                                    @if ($domain->isSystem())
                                        <span class="badge bg-gray-700 text-gray-300 text-[10px]">SISTEM</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    Pemilik: {{ $domain->user->name ?? 'Semua User (Sistem)' }} ({{ $domain->user->email ?? '—' }})
                                </p>
                                @if ($domain->is_verified)
                                    <span class="badge bg-green-900/40 text-green-300 border border-green-700"><x-icon name="check" class="h-3.5 w-3.5 inline mr-1" /> Terverifikasi</span>
                                @else
                                    <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700">Menunggu verifikasi</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                @if (! $domain->is_verified && ! $domain->isSystem())
                                    <form method="POST" action="{{ route('domains.verify', $domain) }}">
                                        @csrf
                                        <button class="btn-nature text-sm">Verifikasi</button>
                                    </form>
                                @endif
                                @if (! $domain->is_primary)
                                    <form method="POST" action="{{ route('domains.set-primary', $domain) }}">
                                        @csrf
                                        <button class="btn-secondary text-sm">Jadikan Utama</button>
                                    </form>
                                @endif
                                <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                                      onsubmit="return confirm('Hapus domain ini? Shortlink terkait akan kembali ke domain utama.')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-1.5 text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        @unless ($domain->is_verified || $domain->isSystem())
                            <div class="mt-3 rounded-lg bg-gray-900/60 p-3 text-xs border border-gray-700">
                                <p class="font-semibold text-gray-200">Cara verifikasi:</p>
                                <ol class="mt-1 list-decimal space-y-1 pl-4 text-gray-400">
                                    <li>Buat DNS record <code class="font-mono text-morph-300">A</code> / <code class="font-mono text-morph-300">CNAME</code> untuk <code class="font-mono text-morph-300">{{ $domain->host }}</code> ke server ini.</li>
                                    <li>Tambahkan DNS <code class="font-mono text-morph-300">TXT</code> record dengan nilai:
                                        <code class="mt-1 block break-all rounded bg-gray-700 px-2 py-1 font-mono text-morph-300">{{ $domain->expectedTxt() }}</code>
                                    </li>
                                    <li>Klik <strong class="text-gray-200">Verifikasi</strong> setelah DNS menyebar.</li>
                                </ol>
                            </div>
                        @endunless
                    </div>
                @empty
                    <div class="organic-card text-center text-sm text-gray-400">
                        Belum ada domain. Tambahkan domain sistem di atas.
                    </div>
                @endforelse
            </div>
        @else
            {{-- Non-admin: Coming Soon --}}
            <div class="organic-card border-2 border-dashed border-gray-600 text-center">
                <div class="mb-3 flex h-16 w-16 items-center justify-center rounded-full bg-gray-700 mx-auto">
                    <x-icon name="globe" class="h-8 w-8 text-gray-400" />
                </div>
                <h2 class="text-lg font-semibold text-gray-100">Custom Domain — Coming Soon</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-gray-400">
                    Fitur custom domain akan hadir untuk pengguna berbayar. Saat ini kamu sudah menggunakan domain sistem yang disediakan admin.
                </p>
                <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700 mt-3">Coming Soon</span>
            </div>
        @endif
    </div>
</x-layouts.dashboard>