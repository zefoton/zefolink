<x-layouts.admin title="Pengaturan">
    <div class="mx-auto max-w-2xl space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="card p-6">
            <h2 class="mb-1 font-semibold text-ink-100">Pengaturan Aplikasi</h2>
            <p class="mb-5 text-xs text-ink-400">
                Nilai konfigurasi aplikasi yang aktif digunakan di seluruh sistem shortlink dan biolink.
            </p>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Nama Aplikasi <span class="text-danger">*</span></label>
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
                    <label class="label">Base URL <span class="text-danger">*</span></label>
                    <input type="url" name="base_url" value="{{ old('base_url', $configuredBaseUrl ?: $baseUrl) }}" required class="input font-mono">
                    <p class="mt-1.5 text-xs text-ink-400">
                        URL dasar yang digunakan untuk membuat dan membagikan shortlink (saat ini aktif: <code class="font-mono text-ink-200">{{ $baseUrl }}</code>).
                        Bisa diisi alamat IP (contoh: <code class="font-mono text-ink-300">http://127.0.0.1:9090</code>) atau domain kustom Anda (contoh: <code class="font-mono text-ink-300">https://mysrc.me</code>).
                    </p>
                    <x-input-error :messages="$errors->get('base_url')" class="mt-1" />
                </div>

                <div class="rounded-lg border border-border bg-surface-alt/60 p-4 text-xs text-ink-400">
                    <p>
                        <strong class="text-ink-200">Link anonim:</strong> berlaku tetap
                        {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan ({{ \App\Support\SiteSettings::anonymousTtlDays() }} hari)
                        sejak dibuat.
                    </p>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Pengaturan</button>
                </div>
            </form>
        </div>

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
                <div class="flex items-center gap-2">
                    <x-icon name="mail" class="h-4 w-4 text-ink-200" />
                    <h2 class="font-semibold text-ink-100">Kredensial Mail Server</h2>
                </div>
                <div class="flex items-center gap-1.5 flex-wrap">
                    <span class="text-xs text-ink-400 mr-1">Preset:</span>
                    <button type="button" @click="setPreset('brevo')" class="px-2 py-1 text-xs font-mono rounded border border-border bg-surface-alt/70 text-ink-200 hover:text-white hover:border-ink-500 transition-colors">Brevo</button>
                    <button type="button" @click="setPreset('mailgun')" class="px-2 py-1 text-xs font-mono rounded border border-border bg-surface-alt/70 text-ink-200 hover:text-white hover:border-ink-500 transition-colors">Mailgun</button>
                    <button type="button" @click="setPreset('custom')" class="px-2 py-1 text-xs font-mono rounded border border-border bg-surface-alt/70 text-ink-200 hover:text-white hover:border-ink-500 transition-colors">Custom SMTP</button>
                    <button type="button" @click="setPreset('log')" class="px-2 py-1 text-xs font-mono rounded border border-border bg-surface-alt/70 text-ink-200 hover:text-white hover:border-ink-500 transition-colors">Log (Lokal)</button>
                </div>
            </div>
            <p class="mb-5 text-xs text-ink-400">
                Atur server SMTP untuk pengiriman kode OTP pendaftaran, pemulihan kata sandi, dan notifikasi sistem.
            </p>

            <form method="POST" action="{{ route('admin.settings.mail') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="label">Driver Pengiriman <span class="text-danger">*</span></label>
                    <select name="mail_mailer" x-model="mailer" class="input">
                        <option value="smtp">SMTP (Brevo, Mailgun, atau SMTP Server Mandiri)</option>
                        <option value="log">Log (Simpan email ke file log lokal - untuk pengujian)</option>
                    </select>
                    <x-input-error :messages="$errors->get('mail_mailer')" class="mt-1" />
                </div>

                <div x-show="mailer === 'smtp'" x-cloak class="space-y-4 pt-1">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="label">SMTP Host <span class="text-danger">*</span></label>
                            <input type="text" name="mail_host" x-model="host" placeholder="smtp-relay.brevo.com" class="input font-mono">
                            <x-input-error :messages="$errors->get('mail_host')" class="mt-1" />
                        </div>

                        <div>
                            <label class="label">SMTP Port <span class="text-danger">*</span></label>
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
                                    <span class="text-emerald-400 font-normal text-[11px] ml-1">(tersimpan)</span>
                                @endif
                            </label>
                            <input type="password" name="mail_password" placeholder="{{ $hasMailPassword ? 'Biarkan kosong jika tidak diubah' : 'Password SMTP' }}" class="input font-mono" autocomplete="new-password">
                            <x-input-error :messages="$errors->get('mail_password')" class="mt-1" />
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-1 border-t border-border">
                    <div>
                        <label class="label">Alamat Email Pengirim (From Address) <span class="text-danger">*</span></label>
                        <input type="email" name="mail_from_address" value="{{ old('mail_from_address', $mailFromAddress) }}" required placeholder="no-reply@mysrc.me" class="input font-mono">
                        <x-input-error :messages="$errors->get('mail_from_address')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">Nama Pengirim (From Name) <span class="text-danger">*</span></label>
                        <input type="text" name="mail_from_name" value="{{ old('mail_from_name', $mailFromName) }}" required placeholder="mysrc.me" class="input">
                        <x-input-error :messages="$errors->get('mail_from_name')" class="mt-1" />
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan Kredensial Mail</button>
                </div>
            </form>
        </div>

        <div class="card p-6">
            <div class="flex items-center gap-2 mb-1">
                <x-icon name="send" class="h-4 w-4 text-ink-200" />
                <h2 class="font-semibold text-ink-100">Uji Coba Mail Server</h2>
            </div>
            <p class="mb-4 text-xs text-ink-400">
                Kirim email uji coba untuk memverifikasi kredensial mail server di atas bekerja dengan baik. Driver aktif saat ini: <code class="font-mono text-ink-200">{{ config('mail.default') }}</code>.
            </p>

            <form method="POST" action="{{ route('admin.settings.test-email') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label">Kirim email tes ke alamat <span class="text-danger">*</span></label>
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="email" name="test_email" value="{{ old('test_email', auth()->user()->email) }}" required class="input font-mono flex-1" placeholder="nama@domain.com">
                        <button type="submit" class="btn-secondary whitespace-nowrap inline-flex items-center justify-center gap-1.5">
                            <x-icon name="send" class="h-4 w-4" />
                            Kirim Email Tes
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('test_email')" class="mt-1.5" />
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
