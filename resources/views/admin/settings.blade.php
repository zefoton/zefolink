<x-layouts.admin title="Pengaturan">
    <div class="mx-auto max-w-2xl space-y-6">
        @if (session('status'))
            <div class="rounded-[14px] border border-[#00B67A]/40 bg-[#00B67A]/10 p-3.5 text-sm text-[#34D399]">
                {{ session('status') }}
            </div>
        @endif

        {{-- General Application Settings --}}
        <div class="card p-6">
            <p class="zf-eyebrow mb-2">Konfigurasi Umum</p>
            <h2 class="mb-1 font-display text-lg font-bold text-white">Pengaturan Aplikasi</h2>
            <p class="mb-5 text-xs text-[var(--zf-muted)]">
                Nilai konfigurasi aplikasi yang aktif digunakan di seluruh sistem shortlink dan biolink mysrc - Zefolink.
            </p>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Nama Aplikasi <span class="text-[#EF4444]">*</span></label>
                        <input type="text" name="app_name" value="{{ old('app_name', $appName) }}" required maxlength="120" class="input">
                        <x-input-error :messages="$errors->get('app_name')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">Tagline / Deskripsi</label>
                        <input type="text" name="app_tagline" value="{{ old('app_tagline', $appTagline) }}" maxlength="255" class="input">
                        <x-input-error :messages="$errors->get('app_tagline')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="label">Base URL <span class="text-[#EF4444]">*</span></label>
                    <input type="url" name="base_url" value="{{ old('base_url', $configuredBaseUrl ?: $baseUrl) }}" required class="input font-mono">
                    <p class="mt-1.5 text-xs text-[var(--zf-dim)]">
                        URL dasar untuk membuat dan membagikan shortlink (aktif saat ini: <code class="code">{{ $baseUrl }}</code>).
                        Contoh: <code class="code">http://127.0.0.1:9090</code> atau <code class="code">https://mysrc.me</code>.
                    </p>
                    <x-input-error :messages="$errors->get('base_url')" class="mt-1" />
                </div>

                <div>
                    <label class="label">URL Repository GitHub</label>
                    <input type="url" name="github_url" value="{{ old('github_url', $githubUrl) }}" placeholder="https://github.com/zefoton/zefolink" class="input font-mono">
                    <p class="mt-1.5 text-xs text-[var(--zf-dim)]">
                        Ditampilkan sebagai tautan GitHub di navbar utama dan halaman landing open-source. Kosongkan jika ingin menyembunyikan sementara.
                    </p>
                    <x-input-error :messages="$errors->get('github_url')" class="mt-1" />
                </div>

                <div class="rounded-[14px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-4 text-xs text-[var(--zf-muted)]">
                    <p>
                        <strong class="text-white">Link anonim:</strong> berlaku tetap
                        {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan ({{ \App\Support\SiteSettings::anonymousTtlDays() }} hari)
                        sejak dibuat.
                    </p>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Pengaturan</button>
                </div>
            </form>
        </div>

        {{-- Email OTP Registration Toggle --}}
        <div class="card p-6" x-data="{ otpEnabled: {{ old('email_otp_enabled', $emailOtpEnabled) ? 'true' : 'false' }} }">
            <div class="flex items-start justify-between gap-4 mb-1">
                <div>
                    <p class="zf-eyebrow mb-2">Registrasi Akun</p>
                    <h2 class="font-display text-lg font-bold text-white">Verifikasi Email OTP</h2>
                </div>
                <span class="badge" :class="otpEnabled ? 'badge-success' : 'badge-warning'">
                    <span class="h-1.5 w-1.5 rounded-full" :class="otpEnabled ? 'bg-[#00B67A]' : 'bg-[#F6B94E]'"></span>
                    <span x-text="otpEnabled ? 'Aktif' : 'Nonaktif'"></span>
                </span>
            </div>
            <p class="mb-5 text-xs text-[var(--zf-muted)]">
                Atur apakah pengguna baru wajib memasukkan kode OTP 6 digit dari email saat mendaftar. Secara default <strong>nonaktif</strong> sehingga pengguna bisa langsung masuk ke dashboard setelah daftar.
            </p>

            <form method="POST" action="{{ route('admin.settings.registration') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <label class="flex items-center justify-between gap-4 rounded-[14px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-4 cursor-pointer">
                    <div>
                        <span class="block text-sm font-semibold text-white">Wajibkan Verifikasi OTP Email saat Daftar</span>
                        <span class="block text-xs text-[var(--zf-dim)] mt-0.5">
                            Saat nonaktif, akun langsung dibuat terverifikasi dan otomatis login. Saat aktif, pastikan SMTP Mail Server di bawah sudah benar.
                        </span>
                    </div>
                    <input type="hidden" name="email_otp_enabled" value="0">
                    <button type="button" role="switch" :aria-checked="otpEnabled" @click="otpEnabled = !otpEnabled"
                            class="relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B5BFF]"
                            :class="otpEnabled ? 'bg-[#3B5BFF]' : 'bg-[#2E3136]'">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"
                              :class="otpEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <input type="checkbox" name="email_otp_enabled" value="1" x-model="otpEnabled" class="sr-only">
                </label>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Pengaturan Registrasi</button>
                </div>
            </form>
        </div>

        {{-- Cloudflare Turnstile Settings --}}
        <div class="card p-6" x-data="{ enabled: {{ old('turnstile_enabled', $turnstileEnabled) ? 'true' : 'false' }} }">
            <div class="flex items-start justify-between gap-4 mb-1">
                <div>
                    <p class="zf-eyebrow mb-2">Keamanan & Anti-Bot</p>
                    <h2 class="font-display text-lg font-bold text-white">Cloudflare Turnstile</h2>
                </div>
                <span class="badge" :class="enabled ? 'badge-success' : 'badge-warning'">
                    <span class="h-1.5 w-1.5 rounded-full" :class="enabled ? 'bg-[#00B67A]' : 'bg-[#F6B94E]'"></span>
                    <span x-text="enabled ? 'Aktif' : 'Nonaktif'"></span>
                </span>
            </div>
            <p class="mb-5 text-xs text-[var(--zf-muted)]">
                Proteksi formulir publik (login, daftar, pemendek anonim, dan laporan) dari bot. Secara default dinonaktifkan agar mudah digunakan saat self-hosting atau pengembangan.
            </p>

            <form method="POST" action="{{ route('admin.settings.turnstile') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <label class="flex items-center justify-between gap-4 rounded-[14px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-4 cursor-pointer">
                    <div>
                        <span class="block text-sm font-semibold text-white">Aktifkan Cloudflare Turnstile</span>
                        <span class="block text-xs text-[var(--zf-dim)] mt-0.5">
                            Saat aktif, semua formulir publik wajib lolos verifikasi Turnstile (fail-closed).
                        </span>
                    </div>
                    <input type="hidden" name="turnstile_enabled" value="0">
                    <button type="button" role="switch" :aria-checked="enabled" @click="enabled = !enabled"
                            class="relative inline-flex h-6 w-11 shrink-0 rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-[#3B5BFF]"
                            :class="enabled ? 'bg-[#3B5BFF]' : 'bg-[#2E3136]'">
                        <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"
                              :class="enabled ? 'translate-x-5' : 'translate-x-0'"></span>
                    </button>
                    <input type="checkbox" name="turnstile_enabled" value="1" x-model="enabled" class="sr-only">
                </label>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2" :class="enabled ? '' : 'opacity-65'">
                    <div>
                        <label class="label">Site Key (Public)</label>
                        <input type="text" name="turnstile_site_key" value="{{ old('turnstile_site_key', $turnstileSiteKey) }}"
                               placeholder="0x4AAAAAAA..." class="input font-mono" autocomplete="off">
                        <x-input-error :messages="$errors->get('turnstile_site_key')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">
                            Secret Key (Private)
                            @if ($hasTurnstileSecret)
                                <span class="text-[#00B67A] font-normal text-[11px] ml-1">(tersimpan)</span>
                            @endif
                        </label>
                        <input type="password" name="turnstile_secret"
                               placeholder="{{ $hasTurnstileSecret ? 'Biarkan kosong jika tidak diubah' : '0x4AAAAAAA...' }}"
                               class="input font-mono" autocomplete="new-password">
                        <x-input-error :messages="$errors->get('turnstile_secret')" class="mt-1" />
                    </div>
                </div>

                <p class="text-xs text-[var(--zf-dim)]">
                    Dapatkan Site Key dan Secret Key dari dashboard Cloudflare &rarr; Turnstile &rarr; Add Site. Pastikan domain aktif (<code class="code">{{ \App\Support\SiteSettings::baseHost() }}</code>) sudah didaftarkan di widget Turnstile Anda.
                </p>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Pengaturan Turnstile</button>
                </div>
            </form>
        </div>

        {{-- Mail Server Settings --}}
        <div class="card p-6"
             x-data="{
                mailer: '{{ old('mail_mailer', $mailMailer) }}',
                host: '{{ old('mail_host', $mailHost) }}',
                port: '{{ old('mail_port', $mailPort) }}',
                encryption: '{{ old('mail_encryption', $mailEncryption) }}',
                username: '{{ old('mail_username', $mailUsername) }}',
                setPreset(name) {
                    if (name === 'brevo') {
                        this.mailer = 'smtp';
                        this.host = 'smtp-relay.brevo.com';
                        this.port = 587;
                        this.encryption = 'tls';
                    } else if (name === 'mailgun') {
                        this.mailer = 'smtp';
                        this.host = 'smtp.mailgun.org';
                        this.port = 587;
                        this.encryption = 'tls';
                    } else if (name === 'custom') {
                        this.mailer = 'smtp';
                        if (!this.port) this.port = 587;
                        if (!this.encryption) this.encryption = 'tls';
                    } else if (name === 'log') {
                        this.mailer = 'log';
                    }
                }
             }">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-1">
                <div>
                    <p class="zf-eyebrow mb-2">Email & OTP</p>
                    <h2 class="font-display text-lg font-bold text-white">Kredensial Mail Server</h2>
                </div>
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-xs text-[var(--zf-dim)] mr-1">Preset:</span>
                    <button type="button" @click="setPreset('brevo')" class="px-2.5 py-1 text-xs font-mono rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] text-[var(--zf-muted)] hover:text-white hover:border-[#3B5BFF] transition-colors">Brevo</button>
                    <button type="button" @click="setPreset('mailgun')" class="px-2.5 py-1 text-xs font-mono rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] text-[var(--zf-muted)] hover:text-white hover:border-[#3B5BFF] transition-colors">Mailgun</button>
                    <button type="button" @click="setPreset('custom')" class="px-2.5 py-1 text-xs font-mono rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] text-[var(--zf-muted)] hover:text-white hover:border-[#3B5BFF] transition-colors">Custom SMTP</button>
                    <button type="button" @click="setPreset('log')" class="px-2.5 py-1 text-xs font-mono rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] text-[var(--zf-muted)] hover:text-white hover:border-[#3B5BFF] transition-colors">Log</button>
                </div>
            </div>
            <p class="mb-5 text-xs text-[var(--zf-muted)]">
                Atur server SMTP untuk pengiriman kode OTP pendaftaran, pemulihan kata sandi, dan notifikasi sistem.
            </p>

            <form method="POST" action="{{ route('admin.settings.mail') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="label">Driver Pengiriman <span class="text-[#EF4444]">*</span></label>
                    <select name="mail_mailer" x-model="mailer" class="input">
                        <option value="smtp">SMTP (Brevo, Mailgun, atau SMTP Server Mandiri)</option>
                        <option value="log">Log (Simpan email ke file log lokal - untuk pengujian)</option>
                    </select>
                    <x-input-error :messages="$errors->get('mail_mailer')" class="mt-1" />
                </div>

                <div x-show="mailer === 'smtp'" x-cloak class="space-y-4 pt-1">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="label">SMTP Host <span class="text-[#EF4444]">*</span></label>
                            <input type="text" name="mail_host" x-model="host" placeholder="smtp-relay.brevo.com" class="input font-mono">
                            <x-input-error :messages="$errors->get('mail_host')" class="mt-1" />
                        </div>

                        <div>
                            <label class="label">SMTP Port <span class="text-[#EF4444]">*</span></label>
                            <input type="number" name="mail_port" x-model="port" placeholder="587" class="input font-mono">
                            <x-input-error :messages="$errors->get('mail_port')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="label">Enkripsi</label>
                            <select name="mail_encryption" x-model="encryption" class="input font-mono">
                                <option value="tls">TLS (Direkomendasikan - Port 587)</option>
                                <option value="ssl">SSL (Port 465)</option>
                                <option value="none">Tanpa Enkripsi (None)</option>
                            </select>
                            <x-input-error :messages="$errors->get('mail_encryption')" class="mt-1" />
                        </div>

                        <div>
                            <label class="label">Username / API Key</label>
                            <input type="text" name="mail_username" x-model="username" placeholder="Username / Login SMTP" class="input font-mono" autocomplete="off">
                            <x-input-error :messages="$errors->get('mail_username')" class="mt-1" />
                        </div>

                        <div>
                            <label class="label">
                                Password / Secret
                                @if ($hasMailPassword)
                                    <span class="text-[#00B67A] font-normal text-[11px] ml-1">(tersimpan)</span>
                                @endif
                            </label>
                            <input type="password" name="mail_password" placeholder="{{ $hasMailPassword ? 'Biarkan kosong jika tidak diubah' : 'Password SMTP' }}" class="input font-mono" autocomplete="new-password">
                            <x-input-error :messages="$errors->get('mail_password')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-3 border-t border-[var(--zf-divider)]">
                    <div>
                        <label class="label">Alamat Email Pengirim (From Address) <span class="text-[#EF4444]">*</span></label>
                        <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $mailFromAddress) }}" required placeholder="no-reply@mysrc.me" class="input font-mono">
                        <x-input-error :messages="$errors->get('mail_from_address')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">Nama Pengirim (From Name) <span class="text-[#EF4444]">*</span></label>
                        <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $mailFromName) }}" required placeholder="mysrc - Zefolink" class="input">
                        <x-input-error :messages="$errors->get('mail_from_name')" class="mt-1" />
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Kredensial Mail</button>
                </div>
            </form>
        </div>

        {{-- Test Mail Server --}}
        <div class="card p-6">
            <h2 class="font-display text-lg font-bold text-white mb-1">Uji Coba Mail Server</h2>
            <p class="mb-4 text-xs text-[var(--zf-muted)]">
                Kirim email uji coba untuk memverifikasi kredensial mail server di atas. Driver aktif: <code class="code">{{ config('mail.default') }}</code>.
            </p>

            <form method="POST" action="{{ route('admin.settings.test-email') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label">Kirim email tes ke alamat <span class="text-[#EF4444]">*</span></label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="email" name="test_email" value="{{ old('test_email', auth()->user()->email) }}" required class="input font-mono flex-1" placeholder="nama@domain.com">
                        <button type="submit" class="btn-secondary whitespace-nowrap">
                            Kirim Email Tes
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('test_email')" class="mt-1.5" />
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
