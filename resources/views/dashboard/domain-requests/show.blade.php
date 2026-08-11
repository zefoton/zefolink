<x-layouts.dashboard :title="'Req Domain — '.$request->requested_host">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('domain-requests.index') }}" class="text-sm text-ice-300 transition-colors duration-fast hover:text-ice-200">&larr; Kembali</a>
                <h1 class="mt-1 text-xl font-medium tracking-tightest text-ink-50">{{ $request->requested_host }}</h1>
            </div>
            <span class="badge {{ $request->isVerified() ? 'bg-emerald-900/20 border border-emerald-700/60 text-emerald-300' : ($request->isAccepted() ? 'bg-blue-900/20 border border-blue-700/60 text-blue-300' : ($request->isDeclined() ? 'bg-red-900/20 border border-red-700/60 text-red-300' : 'bg-amber-900/20 border border-amber-700/60 text-amber-300')) }}">
                {{ $request->statusLabel() }}
            </span>
        </div>

        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-ink-100">Detail Request</h2>
            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-ink-500">Nama lengkap</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->full_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">Email</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">No. telepon</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->phone }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">Donasi atas nama</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->donor_name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">Instansi / organisasi</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->institution ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">Tujuan domain</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->targetLabel() }}</dd>
                </div>
                @if ($request->purpose)
                    <div class="sm:col-span-2">
                        <dt class="text-xs text-ink-500">Tujuan penggunaan</dt>
                        <dd class="mt-0.5 whitespace-pre-wrap text-ink-200">{{ $request->purpose }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="text-xs text-ink-500">Diajukan</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->created_at->translatedFormat('d F Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-ink-500">Direview</dt>
                    <dd class="mt-0.5 text-ink-200">{{ $request->reviewed_at?->translatedFormat('d F Y H:i') ?: '—' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Pesan dari admin (email dikirim manual lewat mailto, text tersimpan di sini) --}}
        @if (! $request->isPending() && $request->mail_subject)
            <div class="organic-card">
                <h2 class="mb-3 font-semibold text-ink-100">Pesan dari admin</h2>
                <div class="rounded-card border border-ink-700 bg-ink-900 p-4 text-sm">
                    <p class="font-semibold text-ink-100">{{ $request->mail_subject }}</p>
                    <p class="mt-2 whitespace-pre-wrap text-ink-300">{{ $request->mail_body }}</p>
                </div>
            </div>
        @endif

        {{-- Pending --}}
        @if ($request->isPending())
            <div class="rounded-card border border-amber-700/60 bg-amber-500/5 p-5 text-sm text-amber-200">
                <div class="flex items-start gap-3">
                    <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" />
                    <div>
                        <p class="font-medium">Menunggu review admin</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-100/70">
                            Request kamu sedang ditinjau. Setelah disetujui, halaman ini akan menampilkan
                            langkah verifikasi DNS yang perlu kamu lakukan serta pesan dari admin.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Accepted — DNS guide + verify --}}
        @if ($request->isAccepted() && $request->domain)
            @if ($errors->has('host'))
                <div class="rounded-card border border-red-700/60 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                    {{ $errors->first('host') }}
                </div>
            @endif

            @include('dashboard.domain-requests._dns-guide', ['domain' => $request->domain, 'mainDomain' => $mainDomain])

            <div class="rounded-card border border-ink-700 bg-ink-900 p-4">
                @php
                    $cnameOk = $dnsStatus['cname'] ?? false;
                    $txtOk = $dnsStatus['txt'] ?? false;
                    $bothOk = $cnameOk && $txtOk;
                @endphp

                <h2 class="flex items-center gap-2 font-semibold text-ink-100">
                    <x-icon name="globe" class="h-4 w-4 text-ice-300" /> Status DNS
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-ink-500">
                    Pemeriksaan langsung ke DNS global dan routing domain — verifikasi berhasil saat domain
                    benar-benar sampai ke server BeznLink dan TXT terdeteksi valid. Propagasi DNS bisa butuh
                    beberapa menit sampai 24 jam.
                </p>

                <div class="mt-3 space-y-2 text-sm">
                    <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                        <span class="text-ink-300">CNAME / Routing → <code class="code">{{ $request->domain->cnameTarget() }}</code></span>
                        <span class="badge {{ $cnameOk ? 'bg-emerald-900/20 border border-emerald-700/60 text-emerald-300' : 'bg-amber-900/20 border border-amber-700/60 text-amber-300' }}">
                            {{ $cnameOk ? 'Terdeteksi' : 'Belum terdeteksi' }}
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                        <span class="text-ink-300">TXT (bukti kepemilikan)</span>
                        <span class="badge {{ $txtOk ? 'bg-emerald-900/20 border border-emerald-700/60 text-emerald-300' : 'bg-amber-900/20 border border-amber-700/60 text-amber-300' }}">
                            {{ $txtOk ? 'Terdeteksi' : 'Belum terdeteksi' }}
                        </span>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <a href="{{ route('domain-requests.show', $request) }}" class="btn-secondary text-sm">
                        <x-icon name="rotate-cw" class="h-4 w-4" /> Cek Ulang Status
                    </a>
                    @if ($bothOk)
                        <form method="POST" action="{{ route('domain-requests.verify', $request) }}" class="ml-auto">
                            @csrf
                            <button type="submit" class="btn-primary">
                                <x-icon name="check" class="h-4 w-4" /> Verifikasi Sekarang
                            </button>
                        </form>
                    @endif
                </div>

                <p class="mt-4 text-xs leading-relaxed text-ink-500">
                    Domain sudah bisa dibuka normal tapi tetap belum terdeteksi? Pastikan TXT disalin utuh, lalu
                    hubungi kami lewat halaman <a href="{{ route('contact') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">kontak</a>.
                </p>
            </div>
        @endif

        {{-- Verified — ready to use --}}
        @if ($request->isVerified())
            <div class="rounded-card border border-emerald-700/60 bg-emerald-900/20 p-5 text-sm text-emerald-200">
                <div class="flex items-start gap-3">
                    <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-300" />
                    <div>
                        <p class="font-medium">Domain siap digunakan</p>
                        <p class="mt-1 text-xs leading-relaxed text-emerald-100/70">
                            {{ $request->requested_host }} sudah terverifikasi.
                            @if ($request->targetsBiolink())
                                Buka <code class="code">{{ $request->requested_host }}</code> untuk melihat biolink kamu langsung di root domain.
                            @else
                                Saat diakses, domain ini akan mengarahkan ke domain utama.
                            @endif
                            Kamu juga bisa memilih domain ini dari form pembuatan shortlink.
                        </p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('shortlinks.create') }}" class="btn-primary">
                        <x-icon name="link" class="h-4 w-4" /> Buat Shortlink
                    </a>
                    @if ($request->targetsBiolink())
                        <a href="{{ route('biolink.edit') }}" class="btn-secondary">
                            <x-icon name="user" class="h-4 w-4" /> Atur Biolink
                        </a>
                    @endif
                </div>
            </div>
        @endif

        {{-- Declined --}}
        @if ($request->isDeclined())
            <div class="rounded-card border border-red-700/60 bg-red-500/10 p-5 text-sm text-red-200">
                <div class="flex items-start gap-3">
                    <x-icon name="x" class="mt-0.5 h-5 w-5 shrink-0 text-red-300" />
                    <div>
                        <p class="font-medium">Request ditolak</p>
                        <p class="mt-1 text-xs leading-relaxed text-red-100/70">
                            Admin menolak request ini. Baca pesan dari admin di atas.
                            Jika ada pertanyaan, hubungi kami lewat halaman <a href="{{ route('contact') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">kontak</a>.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-layouts.dashboard>
