<x-layouts.admin title="Kelola Domain">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-lg bg-red-900/40 p-3 text-sm text-red-300 border border-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Domain verification (CNAME target shown to users) --}}
        <div class="organic-card">
            <h2 class="mb-1 font-semibold text-gray-100"><x-icon name="shield-check" class="inline h-4 w-4" /> Domain Verifikasi</h2>
            <p class="mb-4 text-xs text-gray-400">
                Target <strong class="text-gray-300">CNAME</strong> yang ditampilkan kepada user saat mereka
                <em>request domain kustom</em> (bagian CNAME di panduan verifikasi) dan yang dipakai untuk
                pengecekan DNS. Kosongkan untuk memakai fallback
                <code class="text-morph-300">{{ \App\Support\SiteSettings::cnameTarget() }}</code> (host dari base URL
                atau <code class="text-morph-300">SHORTLINK_CNAME_TARGET</code>).
            </p>
            <form method="POST" action="{{ route('admin.domains.cname-target') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                @csrf
                @method('PUT')
                <input type="text" name="cname_target"
                       value="{{ old('cname_target', $configuredCnameTarget ?: \App\Support\SiteSettings::cnameTarget()) }}"
                       placeholder="origin.bezn.me" class="input flex-1 font-mono">
                <button type="submit" class="btn-primary whitespace-nowrap">Simpan Target</button>
            </form>
            <p class="mt-2 text-xs leading-relaxed text-gray-500">
                Isi hostname polos tanpa <code class="text-gray-400">http://</code>/<code class="text-gray-400">https://</code>.
                Bila domain utama di belakang Cloudflare, arahkan ke alias DNS-only yang menunjuk ke IP origin
                (mis. <code class="text-gray-400">origin.bezn.me</code>) agar custom domain tidak terkena
                Error 1014 (CNAME Cross-User Banned).
            </p>
            <x-input-error :messages="$errors->get('cname_target')" class="mt-1" />
        </div>

        {{-- Add system domain --}}
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-gray-100">Tambah Domain Sistem</h2>
            <p class="mb-4 text-xs text-gray-400">
                Halaman ini khusus <strong class="text-gray-300">domain sistem</strong> (milik platform / admin,
                tersedia untuk semua user). Domain milik user dikelola lewat menu
                <a href="{{ route('admin.domain-requests') }}" class="text-morph-300 underline decoration-morph-300/30 underline-offset-4">Domain User</a>.
                Centang <strong class="text-gray-300">Utama</strong> untuk menjadikannya domain default
                pembuatan shortlink. <span class="text-amber-300">Domain baru selalu dimulai belum terverifikasi</span> —
                verifikasi DNS dulu sebelum dipakai.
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
                    <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                        <input type="checkbox" name="is_primary" value="1" @checked(old('is_primary')) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                        Utama
                    </label>
                    <button type="submit" class="btn-primary whitespace-nowrap">Tambah</button>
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
                <div class="organic-card" x-data="{ editing: false }">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="font-mono font-medium text-morph-300 flex flex-wrap items-center gap-2">
                                {{ $domain->baseUrl() }}
                                @if ($domain->is_primary)
                                    <span class="badge bg-morph-600 text-white text-[10px]">UTAMA</span>
                                @endif
                                <span class="badge bg-gray-700 text-gray-300 text-[10px]">SISTEM</span>
                            </p>
                            <div class="mt-1 flex flex-wrap items-center gap-2">
                                @if ($domain->is_verified)
                                    <span class="badge bg-green-900/40 text-green-300 border border-green-700"><x-icon name="check" class="h-3.5 w-3.5 inline mr-1" /> Terverifikasi</span>
                                @else
                                    <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700">Menunggu verifikasi</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="button" @click="editing = !editing" class="btn-secondary text-sm">
                                <x-icon name="edit" class="h-4 w-4 inline" /> <span x-text="editing ? 'Batal' : 'Ubah'"></span>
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

                    {{-- Inline edit (Update) --}}
                    <form method="POST" action="{{ route('admin.domains.update', $domain) }}" x-show="editing" x-cloak
                          class="mt-4 rounded-input border border-ink-700 bg-ink-900 p-4 space-y-3">
                        @csrf
                        @method('PUT')
                        <p class="text-xs font-medium text-gray-300">Ubah Domain — {{ $domain->host }}</p>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <select name="scheme" class="input sm:w-32">
                                <option value="https" @selected($domain->scheme === 'https')>https://</option>
                                <option value="http" @selected($domain->scheme === 'http')>http://</option>
                            </select>
                            <input type="text" name="host" value="{{ old('host', $domain->host) }}" required
                                   placeholder="beznlink.xyz" class="input flex-1 font-mono">
                            <label class="flex items-center gap-2 text-sm text-gray-300 whitespace-nowrap">
                                <input type="checkbox" name="is_primary" value="1" @checked($domain->is_primary) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                                Utama
                            </label>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="editing = false" class="btn-secondary text-sm">Batal</button>
                            <button type="submit" class="btn-primary text-sm">Simpan</button>
                        </div>
                    </form>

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
                    Belum ada domain sistem. Tambahkan domain sistem di atas.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $domains->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
