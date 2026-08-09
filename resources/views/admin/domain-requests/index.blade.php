@php use App\Models\DomainRequest; @endphp
<x-layouts.admin title="Domain User">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Domain milik user --}}
        <div>
            <h2 class="mb-1 font-semibold text-gray-100">Domain User</h2>
            <p class="mb-3 text-xs text-gray-400">
                Domain milik perorangan (hasil request yang disetujui). Edit di sini — halaman
                <a href="{{ route('admin.domains') }}" class="text-morph-300 underline decoration-morph-300/30 underline-offset-4">Domain</a>
                hanya untuk domain sistem.
            </p>
            <div class="space-y-3">
                @forelse ($userDomains as $domain)
                    <div class="organic-card" x-data="{ editing: false }">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="font-mono font-medium text-morph-300 flex flex-wrap items-center gap-2">
                                    {{ $domain->baseUrl() }}
                                    @if ($domain->is_verified)
                                        <span class="badge bg-green-900/40 text-green-300 border border-green-700 text-[10px]">TERVERIFIKASI</span>
                                    @else
                                        <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700 text-[10px]">BELUM VERIFIKASI</span>
                                    @endif
                                    <span class="badge bg-morph-900/40 text-morph-300 border border-morph-700 text-[10px]">
                                        {{ $domain->targetsBiolink() ? 'Biolink' : 'Redirect utama' }}
                                    </span>
                                </p>
                                <p class="mt-0.5 text-xs text-gray-400">
                                    Pemilik: <strong class="text-gray-300">{{ $domain->user?->name ?? 'User terhapus' }}</strong>
                                    ({{ $domain->user?->username ?? '—' }} · {{ $domain->user?->email ?? '—' }})
                                </p>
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
                                <form method="POST" action="{{ route('admin.domains.destroy', $domain) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus"
                                            @click="confirmDialog({ title: 'Hapus domain user?', message: 'Domain {{ $domain->host }} akan dihapus. Shortlink terkait akan kembali ke domain utama.', danger: true, callback: () => $el.closest('form').submit() })">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- Inline edit --}}
                        <div x-show="editing" x-cloak class="mt-4 rounded-card border border-morph-700/60 bg-ink-900 p-4">
                            <h3 class="mb-3 text-sm font-semibold text-gray-200">Edit Domain User</h3>
                            <form method="POST" action="{{ route('admin.domains.update', $domain) }}" class="space-y-3">
                                @csrf
                                @method('PUT')
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <select name="scheme" class="input sm:w-32">
                                        <option value="https" @selected($domain->scheme === 'https')>https://</option>
                                        <option value="http" @selected($domain->scheme === 'http')>http://</option>
                                    </select>
                                    <input type="text" name="host" value="{{ old('host', $domain->host) }}" required
                                           placeholder="links.brand.com" class="input flex-1 font-mono">
                                    <select name="user_id" class="input sm:w-52">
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
                        Belum ada domain user. Domain dibuat setelah request disetujui.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Request masuk --}}
        <div>
            <h2 class="mb-1 font-semibold text-gray-100">Request Masuk</h2>
            <p class="mb-3 text-xs text-gray-400">
                Permintaan custom domain dari user. Setujui untuk membuat domain, atau tolak.
            </p>

            {{-- Status filter --}}
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.domain-requests', ['status' => '']) }}"
                   class="badge {{ $status === '' ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                    Semua ({{ array_sum($counts) }})
                </a>
                @foreach (DomainRequest::STATUSES as $value)
                    <a href="{{ route('admin.domain-requests', ['status' => $value]) }}"
                       class="badge {{ $status === $value ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                        {{ $value }} ({{ $counts[$value] }})
                    </a>
                @endforeach
            </div>

            {{-- Request list --}}
            <div class="space-y-3">
                @forelse ($requests as $domainRequest)
                    <div class="organic-card">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="badge bg-gray-800 text-gray-300 border border-gray-600 font-mono">{{ $domainRequest->requested_host }}</span>
                                    <span class="badge {{ $domainRequest->targetsBiolink() ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : 'bg-gray-700 text-gray-300' }}">
                                        {{ $domainRequest->targetLabel() }}
                                    </span>
                                    <span class="badge {{ $domainRequest->status === 'verified' ? 'bg-green-900/40 text-green-300 border border-green-700' : ($domainRequest->status === 'accepted' ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : ($domainRequest->status === 'declined' ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-amber-900/40 text-amber-300 border border-amber-700')) }}">
                                        {{ $domainRequest->statusLabel() }}
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-gray-400">
                                    {{ $domainRequest->full_name }} ({{ $domainRequest->user?->username ?? '—' }})
                                    · {{ $domainRequest->email }} · {{ $domainRequest->phone }}
                                    · Diajukan {{ $domainRequest->created_at->diffForHumans() }}
                                </p>
                                @if ($domainRequest->purpose)
                                    <p class="mt-2 truncate text-sm text-gray-300">Tujuan: {{ $domainRequest->purpose }}</p>
                                @endif
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <a href="{{ route('admin.domain-requests.show', $domainRequest) }}" class="btn-secondary text-sm">Review</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="organic-card text-center text-sm text-gray-400">
                        Belum ada request custom domain.
                    </div>
                @endforelse

                <div class="pt-2">
                    {{ $requests->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
