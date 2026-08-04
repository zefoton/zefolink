<x-layouts.admin title="Pengaturan">
    <div class="mx-auto max-w-2xl space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        <div class="organic-card">
            <h2 class="mb-1 font-semibold text-gray-100">Pengaturan Aplikasi</h2>
            <p class="mb-4 text-xs text-gray-400">
                Seluruh nilai ini dipakai di seluruh aplikasi dan dapat diubah kapan saja dari panel ini.
            </p>

            <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Nama Aplikasi <span class="text-red-500">*</span></label>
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
                    <label class="label">Base URL <span class="text-red-500">*</span></label>
                    <input type="url" name="base_url" value="{{ old('base_url', $configuredBaseUrl) }}" required class="input font-mono">
                    <p class="mt-1 text-xs text-gray-400">
                        Domain dasar yang digunakan untuk membuat shortlink, misalnya <code class="text-morph-300">{{ \App\Support\SiteSettings::baseUrl() }}</code>.
                        Jika ada <strong class="text-gray-300">domain sistem utama</strong> terverifikasi, ia lebih diutamakan
                        daripada nilai ini (kelola di <a href="{{ route('admin.domains') }}" class="text-morph-300 underline">Kelola Domain</a>).
                    </p>
                    @if ($baseUrl !== $configuredBaseUrl)
                        <p class="mt-1 text-xs text-morph-300">
                            Base URL yang berlaku saat ini: <code class="font-mono">{{ $baseUrl }}</code> (dari domain sistem utama).
                        </p>
                    @endif
                    <x-input-error :messages="$errors->get('base_url')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Masa berlaku link anonim (hari) <span class="text-red-500">*</span></label>
                    <input type="number" name="anonymous_ttl_days" value="{{ old('anonymous_ttl_days', $anonymousTtlDays) }}" required min="1" max="3650" class="input sm:w-48">
                    <p class="mt-1 text-xs text-gray-400">
                        Link yang dibuat tanpa login otomatis kadaluarsa setelah jumlah hari ini. Default 90 (3 bulan).
                    </p>
                    <x-input-error :messages="$errors->get('anonymous_ttl_days')" class="mt-1" />
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-morph">Simpan Pengaturan</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>
