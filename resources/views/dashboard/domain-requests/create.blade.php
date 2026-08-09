<x-layouts.dashboard title="Ajukan Domain Kustom">
    <div class="mx-auto max-w-2xl space-y-6">
        <div>
            <h1 class="text-xl font-medium tracking-tightest text-ink-50">Ajukan Domain Kustom</h1>
            <p class="mt-1 text-sm text-ink-400">
                Gunakan domain milikmu untuk shortlink dan biolink. Setelah disetujui, kamu cukup menambahkan
                dua record DNS lalu verifikasi sendiri.
            </p>
        </div>

        @if ($hasOwnDomain)
            <div class="rounded-card border border-amber-700/60 bg-amber-500/5 p-5 text-sm text-amber-200">
                <div class="flex items-start gap-3">
                    <x-icon name="globe" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" />
                    <div>
                        <p class="font-medium">Kamu sudah memiliki 1 custom domain</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-100/70">
                            Setiap user hanya diperbolehkan memiliki 1 domain. Untuk mengganti domain
                            (misalnya pindah ke domain lain), hubungi admin lewat halaman
                            <a href="{{ route('contact') }}" class="font-medium text-amber-300 underline decoration-amber-300/30 underline-offset-4">kontak</a>.
                        </p>
                    </div>
                </div>
            </div>
        @elseif ($hasPendingRequest)
            <div class="rounded-card border border-amber-700/60 bg-amber-500/5 p-5 text-sm text-amber-200">
                <div class="flex items-start gap-3">
                    <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" />
                    <div>
                        <p class="font-medium">Request kamu masih diproses admin</p>
                        <p class="mt-1 text-xs leading-relaxed text-amber-100/70">
                            Kamu masih memiliki request yang sedang ditinjau. Cek statusnya di
                            <a href="{{ route('domain-requests.index') }}" class="font-medium text-amber-300 underline decoration-amber-300/30 underline-offset-4">halaman Req Domain</a>.
                        </p>
                    </div>
                </div>
            </div>
        @else
        <div class="organic-card">
            <form method="POST" action="{{ route('domain-requests.store') }}"
                  x-data="{
                      target: '{{ old('target_type', 'redirect') }}',
                      tos: {{ old('tos_agreed') ? 'true' : 'false' }},
                      privacy: {{ old('privacy_agreed') ? 'true' : 'false' }},
                      donation: {{ old('donation_confirmed') ? 'true' : 'false' }},
                  }" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Nama lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name', auth()->user()->name) }}" required maxlength="255" class="input">
                        <x-input-error :messages="$errors->get('full_name')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255" class="input">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">No. telepon <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required maxlength="50" placeholder="+62 812-3456-7890" class="input">
                        <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">Donasi atas nama <span class="text-red-500">*</span></label>
                        <input type="text" name="donor_name" value="{{ old('donor_name') }}" required maxlength="255" placeholder="Nama sesuai bukti donasi" class="input">
                        <x-input-error :messages="$errors->get('donor_name')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="label">Domain yang ingin digunakan <span class="text-red-500">*</span></label>
                    <input type="text" name="requested_host" value="{{ old('requested_host') }}" required
                           placeholder="links.brand.com" class="input font-mono">
                    <p class="mt-1 text-xs text-ink-500">Tanpa http:// atau slash. Contoh: links.brand.com</p>
                    <x-input-error :messages="$errors->get('requested_host')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Tujuan penggunaan <span class="text-ink-500">(opsional)</span></label>
                    <textarea name="purpose" rows="3" maxlength="1000" placeholder="Mis. link kampanye produk, profil media sosial, dsb."
                              class="input">{{ old('purpose') }}</textarea>
                    <x-input-error :messages="$errors->get('purpose')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Instansi / organisasi <span class="text-ink-500">(jika ada)</span></label>
                    <input type="text" name="institution" value="{{ old('institution') }}" maxlength="255" class="input">
                    <x-input-error :messages="$errors->get('institution')" class="mt-1" />
                </div>

                <div class="rounded-card border border-ink-700 bg-ink-900 p-4">
                    <label class="label">Tujuan domain <span class="text-red-500">*</span></label>
                    <div class="mt-2 space-y-2">
                        <label class="flex items-start gap-3 rounded-input border border-ink-700 bg-ink-800 p-3 text-sm cursor-pointer transition-colors duration-fast hover:border-ice-300/40">
                            <input type="radio" name="target_type" value="biolink" x-model="target"
                                   class="mt-0.5 rounded-full border-ink-600 text-ice-300" @checked(old('target_type') === 'biolink')>
                            <span>
                                <span class="font-medium text-ink-100">Ke biolink saya</span>
                                <span class="block text-xs text-ink-400">Domain langsung menampilkan halaman biolink kamu — tanpa perlu /@username.</span>
                            </span>
                        </label>
                        <label class="flex items-start gap-3 rounded-input border border-ink-700 bg-ink-800 p-3 text-sm cursor-pointer transition-colors duration-fast hover:border-ice-300/40">
                            <input type="radio" name="target_type" value="redirect" x-model="target"
                                   class="mt-0.5 rounded-full border-ink-600 text-ice-300" @checked(old('target_type', 'redirect') === 'redirect')>
                            <span>
                                <span class="font-medium text-ink-100">Redirect ke domain utama</span>
                                <span class="block text-xs text-ink-400">Saat domain kamu diakses, langsung diarahkan ke <code class="code">{{ $mainDomain }}</code>.</span>
                            </span>
                        </label>
                    </div>
                    <p x-show="target === 'redirect'" x-cloak
                       class="mt-3 rounded-input bg-ice-300/10 px-3 py-2 text-xs text-ice-200">
                        Domain ini akan mengarahkan pengunjung ke domain utama <code class="code">{{ $mainDomain }}</code>.
                    </p>
                    <x-input-error :messages="$errors->get('target_type')" class="mt-1" />
                </div>

                <div class="rounded-card border border-amber-700/60 bg-amber-500/5 p-4 text-sm">
                    <div class="flex items-start gap-3">
                        <x-icon name="heart" class="mt-0.5 h-5 w-5 shrink-0 text-amber-300" />
                        <div>
                            <p class="font-medium text-amber-200">Request dibuka setelah donasi</p>
                            <p class="mt-1 text-xs leading-relaxed text-amber-100/70">
                                Custom domain dikelola untuk mendukung proyek ini. Silakan donasi melalui halaman
                                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
                                   class="font-medium text-amber-300 underline decoration-amber-300/30 underline-offset-4">donasi</a>,
                                lalu centang konfirmasi di bawah.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2 rounded-card border border-ink-700 bg-ink-900 p-4">
                    <label class="flex items-start gap-3 text-sm cursor-pointer">
                        <input type="checkbox" name="tos_agreed" value="1" x-model="tos" class="mt-0.5 rounded border-ink-600 text-ice-300">
                        <span class="text-ink-300">
                            Saya menyetujui <a href="{{ route('terms') }}" target="_blank" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">ketentuan penggunaan</a>. <span class="text-red-400">(wajib)</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-3 text-sm cursor-pointer">
                        <input type="checkbox" name="privacy_agreed" value="1" x-model="privacy" class="mt-0.5 rounded border-ink-600 text-ice-300">
                        <span class="text-ink-300">
                            Saya menyetujui <a href="{{ route('privacy') }}" target="_blank" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">kebijakan privasi</a>. <span class="text-red-400">(wajib)</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-3 text-sm cursor-pointer">
                        <input type="checkbox" name="donation_confirmed" value="1" x-model="donation" class="mt-0.5 rounded border-ink-600 text-ice-300">
                        <span class="text-ink-300">
                            Saya sudah melakukan donasi (sesuai nama pada form di atas). <span class="text-red-400">(wajib)</span>
                        </span>
                    </label>
                    <label class="flex items-start gap-3 text-sm cursor-pointer">
                        <input type="checkbox" name="accept_notifications" value="1" @checked(old('accept_notifications')) class="mt-0.5 rounded border-ink-600 text-ice-300">
                        <span class="text-ink-300">
                            Saya bersedia menerima notifikasi fitur baru dan penawaran lainnya. <span class="text-ink-500">(opsional)</span>
                        </span>
                    </label>
                    <x-input-error :messages="$errors->get('tos_agreed')" class="mt-1" />
                    <x-input-error :messages="$errors->get('privacy_agreed')" class="mt-1" />
                    <x-input-error :messages="$errors->get('donation_confirmed')" class="mt-1" />
                </div>

                <div class="flex items-center justify-between gap-3">
                    <p class="text-xs text-ink-500" x-show="!(tos && privacy && donation)" x-cloak>
                        Centang semua persetujuan wajib untuk mengirim request.
                    </p>
                    <button type="submit" class="btn-primary ml-auto"
                            :disabled="!(tos && privacy && donation)"
                            :class="(tos && privacy && donation) ? '' : 'opacity-50 cursor-not-allowed'">
                        <x-icon name="send" class="h-4 w-4" /> Kirim Request
                    </button>
                </div>
            </form>
        </div>
        @endif
    </div>
</x-layouts.dashboard>
