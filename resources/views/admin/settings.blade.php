<x-layouts.admin title="Pengaturan">
    <div class="mx-auto max-w-2xl">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-gray-100">Base Domain</h2>
            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="label">Base URL <span class="text-red-500">*</span></label>
                    <input type="url" name="base_url" value="{{ old('base_url', $baseUrl) }}" required class="input font-mono">
                    <p class="mt-1 text-xs text-gray-400">
                        Domain dasar yang digunakan untuk membuat shortlink, misalnya <code class="text-morph-300">https://bezn.me</code> atau <code class="text-morph-300">http://139.59.240.224:8000</code>.
                        Jika ada custom domain terverifikasi, ia akan menggantikan setting ini per-link.
                    </p>
                    <x-input-error :messages="$errors->get('base_url')" class="mt-1" />
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-morph">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>