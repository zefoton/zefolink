<x-layouts.dashboard title="Edit Shortlink">
    <div class="mx-auto grid max-w-4xl grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card lg:col-span-2">
            <form method="POST" action="{{ route('shortlinks.update', $shortlink) }}" class="space-y-5">
                @csrf @method('PUT')

                <div>
                    <label class="label">Short URL</label>
                    <div class="flex items-center gap-2">
                        <code class="rounded-lg bg-gray-700 px-3 py-2 font-mono text-sm text-morph-400">{{ $shortlink->shortUrl() }}</code>
                    </div>
                </div>

                <div>
                    <label class="label">URL Tujuan</label>
                    <input type="url" name="original_url" value="{{ old('original_url', $shortlink->original_url) }}" required class="input font-mono">
                </div>

                @if ($domains->isNotEmpty())
                    <div>
                        <label class="label">Domain</label>
                        <select name="domain_id" class="input">
                            <option value="">{{ \App\Support\SiteSettings::baseHost() }} (default)</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}" @selected(old('domain_id', $shortlink->domain_id) == $domain->id)>
                                    {{ $domain->host }}@if (! $domain->isSystem()) · domain kamu @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">Pilih domain yang disediakan, atau biarkan default.</p>
                    </div>
                @endif

                <div>
                    <label class="label">Nama / Deskripsi</label>
                    <input type="text" name="custom_name" value="{{ old('custom_name', $shortlink->custom_name) }}" class="input">
                </div>

                <div>
                    <label class="label">Deskripsi panjang</label>
                    <textarea name="description" rows="2" class="input">{{ old('description', $shortlink->description) }}</textarea>
                </div>

                <div>
                    <label class="label">Kadaluarsa</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at', optional($shortlink->expires_at)->format('Y-m-d\TH:i')) }}" class="input">
                </div>

                <div class="space-y-2">
                    <label class="label">Password</label>
                    <input type="text" name="password" placeholder="{{ $shortlink->isProtected() ? '•••• (isi untuk mengganti)' : 'Kosongkan jika publik' }}" class="input">
                    @if ($shortlink->isProtected())
                        <label class="flex items-center gap-2 text-sm text-gray-400">
                            <input type="checkbox" name="remove_password" value="1" class="rounded border-gray-600 text-morph-500 bg-gray-700"> Hapus proteksi password
                        </label>
                    @endif
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="checkbox" name="is_active" value="1" @checked($shortlink->is_active) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                    Link aktif
                </label>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('shortlinks.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-morph">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="organic-card text-center">
            <h3 class="mb-3 font-semibold text-nature-800 dark:text-bio-100">QR Code</h3>
            @if ($shortlink->qr_code)
                <img src="{{ $shortlink->qr_code }}" alt="QR" class="mx-auto h-44 w-44 rounded-lg bg-white p-2">
            @endif
            <a href="{{ $shortlink->qr_code }}" download="{{ $shortlink->short_code }}-qr.svg" class="btn-secondary mt-4 w-full">Download QR</a>
            <div class="mt-4 rounded-xl bg-gray-700/50 p-3 text-left text-sm">
                <p class="text-gray-400">Total Clicks</p>
                <p class="text-2xl font-bold text-gray-100">{{ number_format($shortlink->click_count) }}</p>
                <a href="{{ route('shortlinks.analytics', $shortlink) }}" class="mt-1 inline-block text-sm text-morph-400 hover:text-morph-300 transition-colors">Lihat analytics →</a>
            </div>
        </div>
    </div>
</x-layouts.dashboard>