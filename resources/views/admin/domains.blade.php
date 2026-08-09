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
                pembuatan shortlink. <span class="text-amber-300">Domain baru selalu dimulai belum terverifikasi</span> —
                verifikasi DNS dulu sebelum dipakai. <span class="text-amber-300">Tiap user maksimal 1 domain.</span>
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
                    <select name="user_id" class="input sm:w-52">
                        <option value="">Semua User (Sistem)</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    <select name="target_type" class="input sm:w-48">
                        <option value="redirect" @selected(old('target_type', 'redirect') === 'redirect')>Tujuan: Redirect utama</option>
                        <option value="biolink" @selected(old('target_type') === 'biolink')>Tujuan: Biolink user</option>
                    </select>
                    <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                        <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary')) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                        Utama
                    </label>
                    <button type="submit" class="btn-primary whitespace-nowrap">Tambah</button>
                </div>
                <p class="text-xs text-gray-500">
                    Tujuan hanya berlaku untuk domain milik user: <strong class="text-gray-400">Biolink user</strong>
                    menampilkan biolink di root domain, <strong class="text-gray-400">Redirect utama</strong> mengarahkan
                    ke domain utama. Domain sistem selalu redirect ke domain utama.
                </p>
                <x-input-error :messages="$errors->get('host')" />
                <x-input-error :messages="$errors->get('user_id')" />
                <x-input-error :messages="$errors->get('target_type')" />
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
                <div class="organic-card" x-data="{ editing: false }">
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
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                @if ($domain->is_verified)
                                    <span class="badge bg-green-900/40 text-green-300 border border-green-700"><x-icon name="check" class="h-3.5 w-3.5 inline mr-1" /> Terverifikasi</span>
                                @else
                                    <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700">Menunggu verifikasi</span>
                                @endif
                                @unless ($domain->isSystem())
                                    <span class="badge bg-morph-900/40 text-morph-300 border border-morph-700">
                                        Tujuan: {{ $domain->targetsBiolink() ? 'Biolink user' : 'Redirect utama' }}
                                    </span>
                                @endunless
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-morph-600/20 hover:text-morph-300 transition-colors"
                                    title="Edit" @click="editing = !editing">
                                <x-icon name="edit" class="h-4 w-4" />
                            </button>
                            @if (! $domain->is_verified)
                                <form method="POST" action="{{ route('admin.domains.verify', $domain) }}">
                                    @csrf
                                    <button class="btn-secondary text-sm">Verifikasi</button>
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

                    {{-- Inline edit --}}
                    <div x-show="editing" x-cloak class="mt-4 rounded-card border border-morph-700/60 bg-ink-900 p-4">
                        <h3 class="mb-3 text-sm font-semibold text-gray-200">Edit Domain</h3>
                        <form method="POST" action="{{ route('admin.domains.update', $domain) }}" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <select name="scheme" class="input sm:w-32">
                                    <option value="https" @selected($domain->scheme === 'https')>https://</option>
                                    <option value="http" @selected($domain->scheme === 'http')>http://</option>
                                </select>
                                <input type="text" name="host" value="{{ old('host', $domain->host) }}" required
                                       placeholder="beznlink.xyz" class="input flex-1 font-mono">
                                <select name="user_id" class="input sm:w-52">
                                    <option value="">Semua User (Sistem)</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}" @selected(old('user_id', $domain->user_id) == $user->id)>
                                            {{ $user->name }} — {{ $user->email }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="target_type" class="input sm:w-48">
                                    <option value="redirect" @selected(old('target_type', $domain->target_type) === 'redirect')>Tujuan: Redirect utama</option>
                                    <option value="biolink" @selected(old('target_type', $domain->target_type) === 'biolink')>Tujuan: Biolink user</option>
                                </select>
                                <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                                    <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary', $domain->is_primary)) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                                    Utama
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('host')" />
                            <x-input-error :messages="$errors->get('user_id')" />
                            <x-input-error :messages="$errors->get('target_type')" />
                            <div class="flex items-center gap-2">
                                <button type="submit" class="btn-primary text-sm">Simpan</button>
                                <button type="button" class="btn-secondary text-sm" @click="editing = false">Batal</button>
                            </div>
                        </form>
                    </div>

                    @unless ($domain->is_verified)
                        <div class="mt-4">
                            @include('dashboard.domain-requests._dns-guide', [
                                'domain' => $domain,
                                'mainDomain' => \App\Support\SiteSettings::baseUrl(),
                            ])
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
