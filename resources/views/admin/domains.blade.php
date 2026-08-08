<x-layouts.admin title="Kelola Domain">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Add system/custom domain --}}
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-gray-100">Tambah Domain</h2>
            <p class="mb-4 text-xs text-gray-400">
                Kosongkan <strong class="text-gray-300">Pemilik</strong> untuk menambahkan sebagai
                <strong class="text-gray-300">domain sistem</strong> (tersedia untuk semua user).
                Centang <strong class="text-gray-300">Utama</strong> untuk menjadikannya domain default
                pembuatan shortlink.
            </p>
            <form method="POST" action="{{ route('admin.domains.store') }}" class="space-y-3">
                @csrf
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <select name="scheme" class="input sm:w-32">
                        <option value="https">https://</option>
                        <option value="http">http://</option>
                    </select>
                    <input type="text" name="host" value="{{ old('host') }}" required
                           placeholder="beznlink.xyz" class="input flex-1 font-mono">
                    <select name="user_id" class="input sm:w-56">
                        <option value="">Semua User (Sistem)</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                        <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary')) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                        Utama
                    </label>
                    <button type="submit" class="btn-morph whitespace-nowrap">Tambah</button>
                </div>
                <x-input-error :messages="$errors->get('host')" />
            </form>
        </div>

        {{-- Search --}}
        <div class="organic-card">
            <form method="GET" action="{{ route('admin.domains') }}" class="flex items-center gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari domain…"
                       class="input flex-1">
                <button type="submit" class="btn-secondary">Cari</button>
            </form>
        </div>

        {{-- Domain list --}}
        <div class="space-y-3">
            @forelse ($domains as $domain)
                <div class="organic-card">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono font-medium text-morph-300 flex flex-wrap items-center gap-2">
                                {{ $domain->baseUrl() }}
                                @if ($domain->is_primary)
                                    <span class="badge bg-morph-600 text-white text-[10px]">UTAMA</span>
                                @endif
                                @if ($domain->isSystem())
                                    <span class="badge bg-gray-700 text-gray-300 text-[10px]">SISTEM</span>
                                @endif
                            </p>
                            <p class="mt-0.5 text-xs text-gray-400">
                                Pemilik: {{ $domain->user->name ?? 'Semua User (Sistem)' }} ({{ $domain->user->email ?? '—' }})
                            </p>
                            @if ($domain->is_verified)
                                <span class="badge bg-green-900/40 text-green-300 border border-green-700 mt-1"><x-icon name="check" class="h-3.5 w-3.5 inline mr-1" /> Terverifikasi</span>
                            @else
                                <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700 mt-1">Menunggu verifikasi</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if (! $domain->is_verified)
                                <form method="POST" action="{{ route('admin.domains.verify', $domain) }}">
                                    @csrf
                                    <button class="btn-nature text-sm">Verifikasi</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.domains.toggle-verify', $domain) }}">
                                @csrf
                                <button class="btn-secondary text-sm">
                                    {{ $domain->is_verified ? 'Tandai Belum Verifikasi' : 'Tandai Terverifikasi' }}
                                </button>
                            </form>
                            @if (! $domain->is_primary)
                                <form method="POST" action="{{ route('admin.domains.set-primary', $domain) }}">
                                    @csrf
                                    <button class="btn-secondary text-sm">Jadikan Utama</button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('admin.domains.destroy', $domain) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus"
                                        @click="confirmDialog({ title: 'Hapus domain?', message: 'Domain {{ $domain->host }} akan dihapus. Shortlink terkait akan kembali ke domain utama.', danger: true, callback: () => $el.closest('form').submit() })">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>

                    @unless ($domain->is_verified)
                        <div class="mt-3 rounded-lg bg-gray-900/60 p-3 text-xs border border-gray-700">
                            <p class="font-semibold text-gray-200">Cara verifikasi:</p>
                            <ol class="mt-1 list-decimal space-y-1 pl-4 text-gray-400">
                                <li>Buat DNS record <code class="font-mono text-morph-300">A</code> / <code class="font-mono text-morph-300">CNAME</code> untuk <code class="font-mono text-morph-300">{{ $domain->host }}</code> ke server ini.</li>
                                <li>Tambahkan DNS <code class="font-mono text-morph-300">TXT</code> record dengan nilai:
                                    <code class="mt-1 block break-all rounded bg-gray-700 px-2 py-1 font-mono text-morph-300">{{ $domain->expectedTxt() }}</code>
                                </li>
                                <li>Klik <strong class="text-gray-200">Verifikasi</strong> setelah DNS menyebar, atau tandai manual.</li>
                            </ol>
                        </div>
                    @endunless
                </div>
            @empty
                <div class="organic-card text-center text-sm text-gray-400">
                    Belum ada domain. Tambahkan domain sistem di atas.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $domains->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
