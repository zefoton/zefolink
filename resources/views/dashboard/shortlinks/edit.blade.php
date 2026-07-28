<x-layouts.dashboard title="Edit Shortlink">
    <div class="mx-auto grid max-w-4xl grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-2">
            <form method="POST" action="{{ route('shortlinks.update', $shortlink) }}" class="space-y-5">
                @csrf @method('PUT')

                <div>
                    <label class="label">Short URL</label>
                    <div class="flex items-center gap-2">
                        <code class="rounded-lg bg-gray-100 px-3 py-2 font-mono text-sm text-brand-600 dark:bg-gray-700">{{ $shortlink->shortUrl() }}</code>
                    </div>
                </div>

                <div>
                    <label class="label">URL Tujuan <span class="text-xs text-gray-400">(tidak bisa diubah)</span></label>
                    <input type="text" value="{{ $shortlink->original_url }}" disabled class="input font-mono opacity-60">
                </div>

                @if ($domains->isNotEmpty())
                    <div>
                        <label class="label">Domain</label>
                        <select name="domain_id" class="input">
                            <option value="">{{ preg_replace('#^https?://#', '', config('shortlink.base_url')) }} (default)</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}" @selected(old('domain_id', $shortlink->domain_id) == $domain->id)>{{ $domain->host }}</option>
                            @endforeach
                        </select>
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
                        <label class="flex items-center gap-2 text-sm text-gray-500">
                            <input type="checkbox" name="remove_password" value="1" class="rounded border-gray-300 text-brand-600"> Hapus proteksi password
                        </label>
                    @endif
                </div>

                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="is_active" value="1" @checked($shortlink->is_active) class="rounded border-gray-300 text-brand-600">
                    Link aktif
                </label>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('shortlinks.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <div class="card text-center">
            <h3 class="mb-3 font-semibold">QR Code</h3>
            @if ($shortlink->qr_code)
                <img src="{{ $shortlink->qr_code }}" alt="QR" class="mx-auto h-44 w-44 rounded-lg bg-white p-2">
            @endif
            <a href="{{ $shortlink->qr_code }}" download="{{ $shortlink->short_code }}-qr.svg" class="btn-secondary mt-4 w-full">Download QR</a>
            <div class="mt-4 rounded-lg bg-gray-50 p-3 text-left text-sm dark:bg-gray-700">
                <p class="text-gray-500">Total Clicks</p>
                <p class="text-2xl font-bold">{{ number_format($shortlink->click_count) }}</p>
                <a href="{{ route('shortlinks.analytics', $shortlink) }}" class="mt-1 inline-block text-sm text-brand-600 hover:underline">Lihat analytics →</a>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
