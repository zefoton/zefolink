<x-layouts.dashboard title="Pengaturan Profil">
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Informasi Profil</h2>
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
                <div class="flex justify-end"><button class="btn-morph">Simpan</button></div>
            </form>
        </div>

        <div class="organic-card">
            <h2 class="mb-1 font-semibold text-nature-800 dark:text-bio-100">Aktivitas Akun</h2>
            <p class="mb-4 text-xs text-gray-400">Kalau ada yang tidak kamu kenali, segera ganti password.</p>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-gray-400">Username</dt>
                    <dd class="font-mono text-gray-300">&#64;{{ $user->username }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Login sebelumnya</dt>
                    <dd class="text-gray-200">
                        {{ $user->previous_login_at ? $user->previous_login_at->format('d M Y, H:i') : 'Ini login pertamamu' }}
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Login saat ini</dt>
                    <dd class="text-gray-200">{{ $user->last_login_at?->format('d M Y, H:i') ?? '—' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Total login</dt>
                    <dd class="text-gray-200">{{ number_format($user->login_count) }}&times;</dd>
                </div>
                @if ($user->last_login_ip)
                    <div class="flex justify-between">
                        <dt class="text-gray-400">IP terakhir</dt>
                        <dd class="font-mono text-xs text-gray-300">{{ $user->last_login_ip }}</dd>
                    </div>
                @endif
                <div class="flex justify-between">
                    <dt class="text-gray-400">Bergabung</dt>
                    <dd class="text-gray-200">{{ $user->created_at->format('d M Y') }}</dd>
                </div>
            </dl>
        </div>

        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Ganti Password</h2>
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
                <div class="flex justify-end"><button class="btn-morph">Update Password</button></div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>