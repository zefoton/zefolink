@php
    $selectedHost = $biolink?->custom_domain;
    $domainRequest = $myDomain
        ? $requests->firstWhere('domain_id', $myDomain->id)
        : null;
@endphp

@if (session('status'))
    <div class="rounded-xl border border-blue-700/60 bg-blue-900/20 px-4 py-3 text-sm text-blue-300">
        {{ session('status') }}
    </div>
@endif

<div class="space-y-6">
    {{-- Domains that can serve the biolink --}}
    <div class="organic-card">
        <h2 class="mb-3 flex items-center gap-2 font-semibold text-ink-100">
            <x-icon name="globe" class="h-5 w-5 text-ice-300" />
            Domain untuk Akses Biolink
        </h2>
        <p class="mb-3 text-sm leading-relaxed text-ink-400">
            Biolink kamu tampil di domain utama
            (<code class="code">/@{{ auth()->user()->username }}</code>)
            atau di domain lain yang terverifikasi. Pilih salah satu di bawah — semua di halaman ini.
        </p>

        <div class="mt-4 space-y-3">
            {{-- Default base domain --}}
            <div class="flex flex-wrap items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-900 p-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-chip bg-ink-700 text-ice-300">
                        <x-icon name="globe" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">{{ \App\Support\SiteSettings::baseUrl() }}/@{{ auth()->user()->username }}</p>
                        <p class="text-xs text-ink-400">Domain utama (default)</p>
                    </div>
                </div>
                @if (! $selectedHost)
                    <span class="badge bg-ice-300/15 text-ice-300 px-3 py-1.5">Sedang dipakai</span>
                @else
                    <form method="POST" action="{{ route('user-domains.select-biolink-domain') }}" class="inline">
                        @csrf
                        <input type="hidden" name="host" value="">
                        <button type="submit" class="btn-secondary text-sm">Pakai Domain Utama</button>
                    </form>
                @endif
            </div>

            @forelse ($biolinkDomains as $d)
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-900 p-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-chip bg-ink-700 text-ice-300">
                            @if ($d->is_primary)
                                <x-icon name="star" class="h-4 w-4" />
                            @else
                                <x-icon name="link" class="h-4 w-4" />
                            @endif
                        </span>
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-ice-300">{{ $d->baseUrl() }}</p>
                            <p class="mt-0.5 flex flex-wrap gap-1 text-xs text-ink-400">
                                @if ($d->is_primary)
                                    <span class="badge bg-ice-300 text-ink-950 text-[10px]">UTAMA</span>
                                @endif
                                @if ($d->isSystem())
                                    <span class="badge bg-ink-700 text-ink-200 text-[10px]">SISTEM</span>
                                @else
                                    <span class="badge bg-ink-700 text-ink-200 text-[10px]">MILIKMU</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    @if ($selectedHost === $d->host)
                        <span class="badge bg-ice-300/15 text-ice-300 px-3 py-1.5">Sedang dipakai</span>
                    @else
                        <form method="POST" action="{{ route('user-domains.select-biolink-domain') }}" class="inline">
                            @csrf
                            <input type="hidden" name="host" value="{{ $d->host }}">
                            <button type="submit" class="btn-secondary text-sm">Pilih</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="text-sm text-ink-400">Belum ada domain terverifikasi lain — domain utama tetap dipakai.</p>
            @endforelse
        </div>
    </div>

    {{-- Custom domain management --}}
    <div class="organic-card">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="flex items-center gap-2 font-semibold text-ink-100">
                <x-icon name="globe" class="h-5 w-5" />
                Domain Sendiri
            </h2>
            @if ($myDomain && $myDomain->is_verified)
                <span class="badge bg-blue-900/20 border border-blue-700/60 px-3 py-1.5 text-blue-300">
                    <x-icon name="check" class="h-3.5 w-3.5" /> Terverifikasi
                </span>
            @elseif ($myDomain)
                <span class="badge bg-blue-900/20 border border-blue-700/60 px-3 py-1.5 text-blue-300">
                    <x-icon name="clock" class="h-3.5 w-3.5" /> Menunggu Verifikasi DNS
                </span>
            @elseif ($pendingRequest)
                <span class="badge bg-amber-900/20 border border-amber-700/60 px-3 py-1.5 text-amber-300">
                    <x-icon name="clock" class="h-3.5 w-3.5" /> Diproses Admin
                </span>
            @endif
        </div>

        @if ($myDomain)
            {{-- Target type switcher + delete --}}
            <div class="mt-4 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-900 p-3">
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">{{ $myDomain->baseUrl() }}</p>
                        <p class="mt-0.5 text-xs text-ink-400">
                            @if ($myDomain->targetsBiolink())
                                Biolink kamu tampil langsung di root domain.
                            @else
                                Root domain dialihkan ke situs utama {{ \App\Support\SiteSettings::baseHost() }}.
                            @endif
                        </p>
                    </div>

                    {{-- Target type toggle (only for verified domains) --}}
                    @if ($myDomain->is_verified)
                        <form method="POST" action="{{ route('user-domains.update-target', $myDomain) }}" class="flex items-center gap-2">
                            @csrf @method('PUT')
                            <label class="text-xs text-ink-400">Arahkan ke:</label>
                            <select name="target_type" class="input text-sm">
                                <option value="biolink" @selected($myDomain->target_type === 'biolink')>Biolink</option>
                                <option value="redirect" @selected($myDomain->target_type === 'redirect')>Web utama</option>
                            </select>
                            <button type="submit" class="btn-secondary text-sm">Simpan</button>
                        </form>
                    @endif
                </div>

                <div class="flex flex-wrap gap-2">
                    @if (! $myDomain->is_verified && $domainRequest)
                        <a href="{{ route('domain-requests.show', $domainRequest) }}" class="btn-primary text-sm">
                            <x-icon name="globe" class="h-4 w-4" /> Verifikasi DNS Sekarang
                        </a>
                    @elseif ($myDomain->is_verified && $domainRequest)
                        <a href="{{ route('domain-requests.show', $domainRequest) }}" class="btn-secondary text-sm">
                            <x-icon name="globe" class="h-4 w-4" /> Detail Domain
                        </a>
                    @endif

                    <form method="POST" action="{{ route('user-domains.destroy', $myDomain) }}" class="inline">
                        @csrf @method('DELETE')
                        <button type="button"
                                class="rounded-lg px-3 py-1.5 text-sm font-medium text-red-300 transition-colors duration-fast hover:bg-red-900/20 hover:text-red-200"
                                @click="confirmDialog({
                                    title: 'Hapus domain?',
                                    message: 'Domain {{ $myDomain->host }} akan dihapus permanen. Shortlink yang memakai domain ini akan kembali ke domain utama, dan biolink akan kembali ke /@'.auth()->user()->username.'.',
                                    danger: true,
                                    callback: () => $el.closest('form').submit()
                                })">
                            <x-icon name="trash" class="h-4 w-4" /> Hapus Domain
                        </button>
                    </form>
                </div>
            </div>
        @else
            {{-- No custom domain yet --}}
            <p class="mt-3 text-sm leading-relaxed text-ink-400">
                Kamu belum memiliki custom domain. Ajukan permintaan domain melalui halaman
                <a href="{{ route('domain-requests.index') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">Req Domain</a>
                — prosesnya donation-gated dan dilengkapi panduan DNS.
            </p>
            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('domain-requests.index') }}" class="btn-primary text-sm">
                    <x-icon name="globe" class="h-4 w-4" /> Kelola Custom Domain
                </a>
                <a href="{{ route('domain-requests.create') }}" class="btn-secondary text-sm">
                    <x-icon name="plus" class="h-4 w-4" /> Ajukan Domain
                </a>
            </div>
            <p class="mt-3 text-xs leading-relaxed text-ink-500">
                Custom domain adalah bentuk dukungan ke BeznLink. Ajukan request, lakukan donasi, lalu
                verifikasi DNS — setelah terverifikasi, domain langsung bisa dipakai untuk shortlink &amp; biolink.
            </p>
            <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
               class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-iris-200 transition-colors duration-fast hover:text-iris-100">
                <x-icon name="heart" class="h-3.5 w-3.5" /> Donasi &amp; dukung pengembangan
            </a>
        @endif

        @if ($pendingRequest)
            <div class="mt-4 rounded-input bg-amber-900/20 px-3 py-2 text-sm text-amber-300">
                Request sedang diproses admin. Cek progres di
                <a href="{{ route('domain-requests.index') }}" class="font-medium underline decoration-amber-300/30">halaman request domain</a>.
            </div>
        @endif
    </div>
</div>
