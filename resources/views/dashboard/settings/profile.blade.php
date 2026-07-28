<x-layouts.dashboard title="Pengaturan Profil">
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="card">
            <h2 class="mb-4 font-semibold">Informasi Profil</h2>
            <form method="POST" action="{{ route('settings.profile.update') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="label">Nama</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="input">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <label class="label">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>
                <div>
                    <label class="label">Timezone</label>
                    <select name="timezone" class="input">
                        @foreach (['Asia/Jakarta', 'Asia/Makassar', 'Asia/Jayapura', 'UTC', 'Asia/Singapore'] as $tz)
                            <option value="{{ $tz }}" @selected($user->timezone === $tz)>{{ $tz }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex justify-end"><button class="btn-primary">Simpan</button></div>
            </form>
        </div>

        <div class="card">
            <h2 class="mb-4 font-semibold">Ganti Password</h2>
            <form method="POST" action="{{ route('settings.password.update') }}" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="label">Password Saat Ini</label>
                    <input type="password" name="current_password" class="input">
                    <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                </div>
                <div>
                    <label class="label">Password Baru</label>
                    <input type="password" name="password" class="input">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
                <div>
                    <label class="label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="input">
                </div>
                <div class="flex justify-end"><button class="btn-primary">Update Password</button></div>
            </form>
        </div>

        <div class="card">
            <h2 class="mb-2 font-semibold">Plan</h2>
            <p class="text-sm text-gray-500">Plan kamu saat ini: <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300 uppercase">{{ $user->plan }}</span></p>
            <a href="{{ route('pricing') }}" class="mt-3 inline-block text-sm text-brand-600 hover:underline">Lihat paket lainnya →</a>
        </div>
    </div>
</x-layouts.dashboard>
