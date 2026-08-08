<x-layouts.dashboard title="Buat Shortlink">
    <div class="mx-auto max-w-2xl">
        <div class="organic-card"
             x-data="codeChecker(@js(route('shortlinks.check')), false, @js(old('short_code')))">
            <form method="POST" action="{{ route('shortlinks.store') }}" class="space-y-5"
                  @submit="if (! canSubmit()) $event.preventDefault()">
                @csrf

                <div>
                    <label class="label">URL Tujuan <span class="text-red-500">*</span></label>
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required placeholder="https://contoh.com/halaman-yang-sangat-panjang" class="input font-mono">
                    <x-input-error :messages="$errors->get('original_url')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Custom Code <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-600 bg-gray-700 px-3 font-mono text-sm text-gray-300">{{ \App\Support\SiteSettings::baseHost() }}/</span>
                        <input type="text" name="short_code" x-model="code" @input.debounce.400ms="check()"
                               placeholder="datajanuari" class="input rounded-l-none font-mono">
                    </div>
                    <div class="mt-1 text-xs">
                        <span x-show="status === 'idle'" class="text-gray-400">Kosongkan untuk kode acak. Min 3 karakter, huruf/angka/-/_.</span>
                        <span x-show="status === 'checking'" x-cloak class="text-gray-400">Mengecek…</span>
                        <span x-show="status === 'available'" x-cloak class="font-medium text-green-400"><x-icon name="check" class="h-4 w-4 inline" /> Tersedia!</span>
                        <span x-show="status === 'unavailable'" x-cloak class="text-red-400" x-text="message"></span>
                        <div x-show="suggestions.length" x-cloak class="mt-1 text-gray-400">
                            Saran:
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="code = s; check()" class="ml-1 rounded bg-gray-700 px-1.5 font-mono text-morph-400 transition-colors hover:bg-gray-600" x-text="s"></button>
                            </template>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                @if ($domains->isNotEmpty())
                    <div>
                        <label class="label">Domain</label>
                        <select name="domain_id" class="input">
                            <option value="">{{ \App\Support\SiteSettings::baseHost() }} (default)</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}" @selected(old('domain_id') == $domain->id)>
                                    {{ $domain->host }}@if (! $domain->isSystem()) · domain kamu @endif
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">Pilih domain yang disediakan, atau biarkan default.</p>
                    </div>
                @endif

                <div>
                    <label class="label">Nama / Deskripsi <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                    <input type="text" name="custom_name" value="{{ old('custom_name') }}" placeholder="Kampanye Januari" class="input">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Kadaluarsa <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                        <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" class="input">
                    </div>
                    <div>
                        <label class="label">Password <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                        <input type="text" name="password" value="{{ old('password') }}" placeholder="Kosongkan jika publik" class="input">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('shortlinks.index') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-morph"><x-icon name="link" /> Buat Shortlink</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>