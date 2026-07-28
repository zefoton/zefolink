<x-layouts.dashboard title="Custom Domain">
    <div class="mx-auto max-w-3xl space-y-6">

        @if (session('status'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-300">
                {{ session('status') }}
            </div>
        @endif

        <div>
            <h1 class="text-xl font-bold">Custom Domain</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Sajikan shortlink dari domainmu sendiri, mis. <code class="font-mono">links.brand.com/promo</code>.
            </p>
        </div>

        @unless ($allowed)
            {{-- Upsell for free/pro users --}}
            <div class="card border-2 border-dashed border-brand-300 text-center dark:border-brand-700">
                <div class="mb-3 text-4xl">🌐</div>
                <h2 class="text-lg font-semibold">Fitur paket Business</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                    Custom domain tersedia di paket <strong>Business</strong>. Upgrade untuk memakai domainmu sendiri,
                    plus API access dan dukungan prioritas.
                </p>
                <a href="{{ route('pricing') }}" class="btn-primary mt-4">Lihat Paket</a>
            </div>
        @else
            {{-- Add domain form --}}
            <div class="card">
                <h2 class="mb-3 font-semibold">Tambah domain</h2>
                <form method="POST" action="{{ route('domains.store') }}" class="space-y-3">
                    @csrf
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <select name="scheme" class="input sm:w-32">
                            <option value="https">https://</option>
                            <option value="http">http://</option>
                        </select>
                        <input type="text" name="host" value="{{ old('host') }}" required
                               placeholder="links.brand.com" class="input flex-1 font-mono">
                        <button type="submit" class="btn-primary whitespace-nowrap">
                            <x-icon name="plus" /> Tambah
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('host')" />
                    <p class="text-xs text-gray-400">
                        Arahkan domain ke server ini (A/CNAME record), lalu verifikasi kepemilikan lewat DNS TXT.
                    </p>
                </form>
            </div>

            {{-- Domain list --}}
            <div class="space-y-3">
                @forelse ($domains as $domain)
                    <div class="card">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-mono font-medium">{{ $domain->baseUrl() }}</p>
                                @if ($domain->is_verified)
                                    <span class="badge bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">✓ Terverifikasi</span>
                                @else
                                    <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">Menunggu verifikasi</span>
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                @unless ($domain->is_verified)
                                    <form method="POST" action="{{ route('domains.verify', $domain) }}">
                                        @csrf
                                        <button class="btn-secondary text-sm">Verifikasi</button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                                      onsubmit="return confirm('Hapus domain ini? Shortlink terkait akan kembali ke domain utama.')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-red-600 dark:hover:bg-gray-700" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        @unless ($domain->is_verified)
                            <div class="mt-3 rounded-lg bg-gray-50 p-3 text-xs dark:bg-gray-900/40">
                                <p class="font-semibold text-gray-600 dark:text-gray-300">Cara verifikasi:</p>
                                <ol class="mt-1 list-decimal space-y-1 pl-4 text-gray-500 dark:text-gray-400">
                                    <li>Buat DNS record <code class="font-mono">A</code> / <code class="font-mono">CNAME</code> untuk <code class="font-mono">{{ $domain->host }}</code> ke server ini.</li>
                                    <li>Tambahkan DNS <code class="font-mono">TXT</code> record dengan nilai:
                                        <code class="mt-1 block break-all rounded bg-white px-2 py-1 font-mono text-brand-600 dark:bg-gray-800">{{ $domain->expectedTxt() }}</code>
                                    </li>
                                    <li>Klik <strong>Verifikasi</strong> setelah DNS menyebar.</li>
                                </ol>
                            </div>
                        @endunless
                    </div>
                @empty
                    <div class="card text-center text-sm text-gray-400">
                        Belum ada domain. Tambahkan yang pertama di atas.
                    </div>
                @endforelse
            </div>
        @endunless
    </div>
</x-layouts.dashboard>
