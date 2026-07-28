<x-layouts.dashboard title="Buat Shortlink">
    <div class="mx-auto max-w-2xl">
        <div class="card"
             x-data="{
                custom: '',
                status: 'idle',
                suggestions: [],
                async check() {
                    if (this.custom.length < 3) { this.status = this.custom.length ? 'invalid' : 'idle'; return; }
                    this.status = 'checking';
                    try {
                        const { data } = await axios.get('{{ route('shortlinks.check') }}', { params: { code: this.custom } });
                        this.status = data.available ? 'available' : (data.reason === 'reserved' ? 'reserved' : (data.reason === 'invalid' ? 'invalid' : 'taken'));
                        this.suggestions = data.suggestions || [];
                    } catch (e) { this.status = 'idle'; }
                }
             }">
            <form method="POST" action="{{ route('shortlinks.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="label">URL Tujuan <span class="text-red-500">*</span></label>
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required placeholder="https://contoh.com/halaman-yang-sangat-panjang" class="input font-mono">
                    <x-input-error :messages="$errors->get('original_url')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Custom Code <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 font-mono text-sm text-gray-500 dark:border-gray-600 dark:bg-gray-700">bezn.me/</span>
                        <input type="text" name="short_code" x-model="custom" @input.debounce.400ms="check()" value="{{ old('short_code') }}"
                               placeholder="datajanuari" class="input rounded-l-none font-mono">
                    </div>
                    <div class="mt-1 text-xs">
                        <span x-show="status === 'idle'" class="text-gray-400">Kosongkan untuk kode acak. Min 3 karakter, huruf/angka/-/_.</span>
                        <span x-show="status === 'checking'" x-cloak class="text-gray-400">Mengecek…</span>
                        <span x-show="status === 'available'" x-cloak class="text-green-500 font-medium"><x-icon name="check" class="h-4 w-4 inline" /> Tersedia!</span>
                        <span x-show="status === 'reserved'" x-cloak class="text-amber-500">Kode ini dipesan sistem.</span>
                        <span x-show="status === 'invalid'" x-cloak class="text-amber-500">Format tidak valid.</span>
                        <div x-show="status === 'taken'" x-cloak class="text-red-500">
                            Sudah dipakai. Saran:
                            <template x-for="s in suggestions" :key="s">
                                <button type="button" @click="custom = s; check()" class="ml-1 rounded bg-gray-100 px-1.5 font-mono text-brand-600 dark:bg-gray-700" x-text="s"></button>
                            </template>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                @if ($domains->isNotEmpty())
                    <div>
                        <label class="label">Domain</label>
                        <select name="domain_id" class="input">
                            <option value="">{{ preg_replace('#^https?://#', '', config('shortlink.base_url')) }} (default)</option>
                            @foreach ($domains as $domain)
                                <option value="{{ $domain->id }}" @selected(old('domain_id') == $domain->id)>{{ $domain->host }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-gray-400">Pilih custom domain kamu, atau pakai domain default.</p>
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
                    <button type="submit" class="btn-primary"><x-icon name="link" /> Buat Shortlink</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
