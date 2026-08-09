<x-layouts.admin :title="'Domain User — '.$request->requested_host">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        <div>
            <a href="{{ route('admin.domain-requests') }}" class="text-sm text-morph-300 hover:text-morph-200">&larr; Kembali</a>
            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="font-mono text-lg font-semibold text-gray-100">{{ $request->requested_host }}</h1>
                <span class="badge {{ $request->status === 'verified' ? 'bg-green-900/40 text-green-300 border border-green-700' : ($request->status === 'accepted' ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : ($request->status === 'declined' ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-amber-900/40 text-amber-300 border border-amber-700')) }}">
                    {{ $request->statusLabel() }}
                </span>
            </div>
        </div>

        {{-- Detail --}}
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-gray-100">Detail Request</h2>
            <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-gray-500">Nama lengkap</dt><dd class="mt-0.5 text-gray-200">{{ $request->full_name }}</dd></div>
                <div><dt class="text-xs text-gray-500">Email</dt><dd class="mt-0.5 text-gray-200">{{ $request->email }}</dd></div>
                <div><dt class="text-xs text-gray-500">No. telepon</dt><dd class="mt-0.5 text-gray-200">{{ $request->phone }}</dd></div>
                <div><dt class="text-xs text-gray-500">Donasi atas nama</dt><dd class="mt-0.5 text-gray-200">{{ $request->donor_name }}</dd></div>
                <div><dt class="text-xs text-gray-500">Instansi / organisasi</dt><dd class="mt-0.5 text-gray-200">{{ $request->institution ?: '—' }}</dd></div>
                <div><dt class="text-xs text-gray-500">Tujuan domain</dt><dd class="mt-0.5 text-gray-200">{{ $request->targetLabel() }}</dd></div>
                <div><dt class="text-xs text-gray-500">Notifikasi produk</dt><dd class="mt-0.5 text-gray-200">{{ $request->accept_notifications ? 'Ya' : 'Tidak' }}</dd></div>
                <div><dt class="text-xs text-gray-500">Persetujuan wajib</dt><dd class="mt-0.5 text-gray-200">{{ $request->tos_agreed && $request->privacy_agreed && $request->donation_confirmed ? 'Lengkap' : 'Tidak lengkap' }}</dd></div>
                @if ($request->purpose)
                    <div class="sm:col-span-2"><dt class="text-xs text-gray-500">Tujuan penggunaan</dt><dd class="mt-0.5 whitespace-pre-wrap text-gray-200">{{ $request->purpose }}</dd></div>
                @endif
                <div><dt class="text-xs text-gray-500">Diajukan</dt><dd class="mt-0.5 text-gray-200">{{ $request->created_at->translatedFormat('d F Y H:i') }}</dd></div>
                <div><dt class="text-xs text-gray-500">Akun</dt><dd class="mt-0.5 text-gray-200">{{ $request->user?->email ?? '—' }} (plan: {{ $request->user?->plan ?? '—' }})</dd></div>
            </dl>
        </div>

        {{-- Pending: accept / decline + pesan (dikirim manual via mailto) --}}
        @if ($request->isPending())
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                <div class="organic-card border-green-800/60">
                    <h2 class="mb-1 font-semibold text-green-300">Setujui Request</h2>
                    <p class="mb-4 text-xs text-gray-400">
                        Membuat domain <code class="font-mono text-morph-300">{{ $request->requested_host }}</code>
                        untuk user (belum terverifikasi). User akan melihat panduan DNS di halamannya.
                        Email <strong class="text-gray-300">tidak</strong> dikirim otomatis — tulis pesan lalu kirim
                        lewat tombol <strong class="text-gray-300">Kirim via Email</strong> setelah ini.
                    </p>
                    <form method="POST" action="{{ route('admin.domain-requests.accept', $request) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="label">Subjek email <span class="text-red-500">*</span></label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="255"
                                   placeholder="Domain {{ $request->requested_host }} disetujui" class="input">
                            <x-input-error :messages="$errors->get('subject')" class="mt-1" />
                        </div>
                        <div>
                            <label class="label">Isi email <span class="text-red-500">*</span></label>
                            <textarea name="body" rows="6" required maxlength="5000" class="input"
                                      placeholder="Halo {{ $request->full_name }},&#10;Permintaan custom domain kamu disetujui. Silakan buka halaman Req Domain di dashboard untuk mengikuti panduan verifikasi DNS (CNAME + TXT) lalu verifikasi domain kamu.&#10;&#10;Terima kasih sudah mendukung proyek ini.">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-1" />
                        </div>
                        <button type="submit" class="btn-primary w-full">
                            <x-icon name="check" class="h-4 w-4" /> Setujui
                        </button>
                    </form>
                </div>

                <div class="organic-card border-red-800/60">
                    <h2 class="mb-1 font-semibold text-red-300">Tolak Request</h2>
                    <p class="mb-4 text-xs text-gray-400">
                        Menandai request sebagai ditolak tanpa membuat domain.
                        Email <strong class="text-gray-300">tidak</strong> dikirim otomatis — tulis pesan lalu kirim
                        lewat tombol <strong class="text-gray-300">Kirim via Email</strong> setelah ini.
                    </p>
                    <form method="POST" action="{{ route('admin.domain-requests.decline', $request) }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="label">Subjek email <span class="text-red-500">*</span></label>
                            <input type="text" name="subject" value="{{ old('subject') }}" required maxlength="255"
                                   placeholder="Update request custom domain" class="input">
                            <x-input-error :messages="$errors->get('subject')" class="mt-1" />
                        </div>
                        <div>
                            <label class="label">Isi email <span class="text-red-500">*</span></label>
                            <textarea name="body" rows="6" required maxlength="5000" class="input"
                                      placeholder="Halo {{ $request->full_name }},&#10;Mohon maaf, permintaan custom domain kamu belum dapat disetujui. [tuliskan alasan]&#10;&#10;Terima kasih sudah menghubungi kami.">{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-1" />
                        </div>
                        <button type="submit" class="btn-secondary w-full text-red-300 hover:text-red-200">
                            <x-icon name="x" class="h-4 w-4" /> Tolak
                        </button>
                    </form>
                </div>
            </div>
        @endif

        {{-- Reviewed: pesan yang tersimpan + kirim manual via mailto --}}
        @if (! $request->isPending() && $request->mail_subject)
            @php
                $mailto = 'mailto:'.$request->email
                    .'?subject='.rawurlencode($request->mail_subject)
                    .'&body='.rawurlencode($request->mail_body ?? '');
            @endphp
            <div class="organic-card">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-gray-100">Pesan untuk {{ $request->full_name }}</h2>
                        <p class="text-xs text-gray-400">
                            Email tidak dikirim otomatis. Tekan tombol untuk membuka aplikasi email kamu dengan
                            pesan di bawah sudah terisi (mailto) — kirim ke {{ $request->email }}.
                        </p>
                    </div>
                    <a href="{{ $mailto }}" class="btn-primary text-sm">
                        <x-icon name="mail" class="h-4 w-4" /> Kirim via Email
                    </a>
                </div>
                <div class="mt-3 rounded-card border border-ink-700 bg-ink-900 p-4">
                    <p class="text-sm font-semibold text-gray-100">{{ $request->mail_subject }}</p>
                    <p class="mt-2 whitespace-pre-wrap text-sm text-gray-300">{{ $request->mail_body }}</p>
                </div>
            </div>
        @endif

        {{-- Accepted: domain status + DNS guide preview --}}
        @if ($request->isAccepted())
            @if ($request->domain)
                <div class="organic-card">
                    <h2 class="mb-3 font-semibold text-gray-100">Domain</h2>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-mono text-morph-300">{{ $request->domain->baseUrl() }}</span>
                        @if ($request->domain->is_verified)
                            <span class="badge bg-green-900/40 text-green-300 border border-green-700"><x-icon name="check" class="inline h-3.5 w-3.5" /> Terverifikasi</span>
                        @else
                            <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700">Menunggu verifikasi user</span>
                        @endif
                    </div>
                    <div class="mt-3 flex flex-wrap gap-2">
                        <a href="{{ route('admin.domains') }}" class="btn-secondary text-sm">Kelola Domain</a>
                    </div>
                </div>

                <div>
                    <h2 class="mb-3 font-semibold text-gray-100">Panduan DNS yang dilihat user</h2>
                    @include('dashboard.domain-requests._dns-guide', ['domain' => $request->domain, 'mainDomain' => $mainDomain])
                </div>
            @else
                <div class="organic-card text-sm text-gray-400">Domain belum dibuat untuk request ini.</div>
            @endif
        @endif

        {{-- Verified --}}
        @if ($request->isVerified())
            <div class="rounded-lg bg-green-900/40 p-4 text-sm text-green-300 border border-green-700">
                <x-icon name="check" class="inline h-4 w-4" /> User sudah memverifikasi DNS domain
                <strong class="font-mono">{{ $request->domain?->host }}</strong>. Domain aktif digunakan.
            </div>
        @endif

        {{-- Declined --}}
        @if ($request->isDeclined())
            <div class="rounded-lg bg-red-900/40 p-4 text-sm text-red-300 border border-red-700">
                Request ini ditolak pada {{ $request->reviewed_at?->translatedFormat('d F Y H:i') }}.
                Pesan tersimpan di atas — kirim lewat tombol <strong>Kirim via Email</strong> bila belum terkirim.
            </div>
        @endif

        {{-- Hapus request --}}
        <div class="rounded-lg border border-red-800/60 bg-red-950/20 p-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-red-300">Hapus request</h2>
                    <p class="text-xs text-gray-400">Menghapus request ini dari daftar. Tidak menghapus domain yang sudah dibuat.</p>
                </div>
                <form method="POST" action="{{ route('admin.domain-requests.destroy', $request) }}"
                      onsubmit="return confirm('Hapus request {{ $request->requested_host }} ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-secondary text-red-300 hover:text-red-200">
                        <x-icon name="trash" class="h-4 w-4" /> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
