<x-layouts.admin :title="$shortlink ? 'Edit Shortlink' : 'Buat Shortlink'">
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('admin.shortlinks') }}" class="mb-4 inline-flex items-center gap-1 text-sm text-morph-400 hover:text-morph-300 transition-colors">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali
        </a>

        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-gray-100">
                {{ $shortlink ? 'Edit Shortlink /'.$shortlink->short_code : 'Buat Shortlink' }}
            </h2>

            <form method="POST" action="{{ $shortlink ? route('admin.shortlinks.update', $shortlink) : route('admin.shortlinks.store') }}" class="space-y-4">
                @csrf
                @if ($shortlink) @method('PUT') @endif

                <div>
                    <label class="label">Pemilik (opsional)</label>
                    <select name="user_id" class="input">
                        <option value="">— Tanpa pemilik (anonim) —</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(old('user_id', $shortlink?->user_id) == $user->id)>
                                {{ $user->name }} — {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('user_id')" class="mt-1" />
                </div>

                <div>
                    <label class="label">URL Tujuan <span class="text-red-500">*</span></label>
                    <input type="url" name="original_url" value="{{ old('original_url', $shortlink?->original_url) }}" required class="input font-mono">
                    <x-input-error :messages="$errors->get('original_url')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Custom Code {{ $shortlink ? '' : '(opsional)' }}</label>
                        <input type="text" name="short_code" value="{{ old('short_code', $shortlink?->short_code) }}" placeholder="{{ $shortlink ? '' : 'otomatis bila kosong' }}" class="input font-mono">
                        <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">Nama (opsional)</label>
                        <input type="text" name="custom_name" value="{{ old('custom_name', $shortlink?->custom_name) }}" class="input">
                        <x-input-error :messages="$errors->get('custom_name')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <label class="label">Deskripsi (opsional)</label>
                    <textarea name="description" rows="2" class="input">{{ old('description', $shortlink?->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Kadaluarsa (opsional)</label>
                        <input type="datetime-local" name="expires_at" value="{{ old('expires_at', $shortlink?->expires_at?->format('Y-m-d\TH:i')) }}" class="input">
                        <x-input-error :messages="$errors->get('expires_at')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">Password (opsional)</label>
                        <input type="password" name="password" placeholder="{{ $shortlink?->password ? '•••••• (biarkan kosong untuk tetap)' : '' }}" class="input">
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-300">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $shortlink?->is_active ?? true)) class="rounded border-gray-600 text-morph-500 bg-gray-700">
                    Aktif (bisa diakses)
                </label>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
