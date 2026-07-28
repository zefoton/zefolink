<x-layouts.dashboard title="Custom Domain">
    <div class="mx-auto max-w-3xl space-y-6">

        @if (session('status'))
            <div class="rounded-lg bg-green-50 p-3 text-sm text-green-700 dark:bg-green-900/20 dark:text-green-300">
                {{ session('status') }}
            </div>
        @endif

        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-xl font-bold">Custom Domain</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Sajikan shortlink dari domainmu sendiri, mis. <code class="font-mono">links.brand.com/promo</code>.
                </p>
            </div>
            @if ($isAdmin)
                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700 dark:bg-red-900/30 dark:text-red-300">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    Admin — bisa mengatur semua domain
                </span>
            @endif
        </div>

        @if ($isAdmin)
            {{-- Admin add domain form (with user selector) --}}
            <div class="organic-card">
                <h2 class="mb-3 font-semibold flex items-center gap-2">
                    <svg class="h-5 w-5 text-morph-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/><line x1="12" x2="12" y1="8" y2="16"/><line x1="8" x2="16" y1="12" y2="12"/>
                    </svg>
                    Tambah domain (admin)
                </h2>
                <form method="POST" action="{{ route('domains.store') }}" class="space-y-3">
                    @csrf
                    <div class="flex flex-col gap-3 sm:flex-row">
                        <select name="user_id" class="input sm:w-48" required>
                            <option value="">Pilih pemilik...</option>
                            @foreach (\App\Models\User::orderBy('name')->get() as $u)
                                <option value="{{ $u->id }}" {{ old('user_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }} ({{ $u->email }}) — {{ ucfirst($u->plan) }}
                                </option>
                            @endforeach
                        </select>
                        <select name="scheme" class="input sm:w-32">
                            <option value="https">https://</option>
                            <option value="http">http://</option>
                        </select>
                        <input type="text" name="host" value="{{ old('host') }}" required
                               placeholder="links.brand.com" class="input flex-1 font-mono">
                        <button type="submit" class="btn-morph whitespace-nowrap">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/>
                            </svg>
                            Tambah
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('user_id')" />
                    <x-input-error :messages="$errors->get('host')" />
                    <p class="text-xs text-gray-400">
                        Sebagai admin, kamu bisa menambahkan domain untuk pengguna manapun sesuai paket mereka.
                    </p>
                </form>
            </div>

            {{-- All domains list --}}
            <div class="space-y-3">
                @forelse ($domains as $domain)
                    <div class="organic-card">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="font-mono font-medium">{{ $domain->baseUrl() }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    Pemilik: {{ $domain->user->name ?? '—' }} ({{ $domain->user->email ?? '—' }})
                                </p>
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
                                        <button class="btn-nature text-sm">Verifikasi</button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                                      onsubmit="return confirm('Hapus domain ini? Shortlink terkait akan kembali ke domain utama.')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        @unless ($domain->is_verified)
                            <div class="mt-3 rounded-lg bg-nature-50/60 p-3 text-xs dark:bg-gray-900/40">
                                <p class="font-semibold text-nature-700 dark:text-bio-200">Cara verifikasi:</p>
                                <ol class="mt-1 list-decimal space-y-1 pl-4 text-nature-600 dark:text-bio-300">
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
                    <div class="organic-card text-center text-sm text-nature-500/70 dark:text-bio-300">
                        Belum ada domain. Tambahkan yang pertama di atas.
                    </div>
                @endforelse
            </div>
        @elseif ($allowed)
            {{-- Add domain form --}}
            <div class="organic-card">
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
                        <button type="submit" class="btn-nature whitespace-nowrap">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/>
                            </svg>
                            Tambah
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
                    <div class="organic-card">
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
                                        <button class="btn-nature text-sm">Verifikasi</button>
                                    </form>
                                @endunless
                                <form method="POST" action="{{ route('domains.destroy', $domain) }}"
                                      onsubmit="return confirm('Hapus domain ini? Shortlink terkait akan kembali ke domain utama.')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-1.5 text-gray-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20" title="Hapus">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        @unless ($domain->is_verified)
                            <div class="mt-3 rounded-lg bg-nature-50/60 p-3 text-xs dark:bg-gray-900/40">
                                <p class="font-semibold text-nature-700 dark:text-bio-200">Cara verifikasi:</p>
                                <ol class="mt-1 list-decimal space-y-1 pl-4 text-nature-600 dark:text-bio-300">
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
                    <div class="organic-card text-center text-sm text-nature-500/70 dark:text-bio-300">
                        Belum ada domain. Tambahkan yang pertama di atas.
                    </div>
                @endforelse
            </div>
        @else
            {{-- Upsell for free/pro users --}}
            <div class="organic-card border-2 border-dashed border-bio-300 text-center">
                <div class="mb-3 text-4xl animate-float">🌐</div>
                <h2 class="text-lg font-semibold text-gradient-nature">Fitur paket Business</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-nature-600 dark:text-bio-300">
                    Custom domain tersedia di paket <strong>Business</strong>. Upgrade untuk memakai domainmu sendiri,
                    plus API access dan dukungan prioritas.
                </p>
                <a href="{{ route('pricing') }}" class="btn-nature mt-4">Lihat Paket</a>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
