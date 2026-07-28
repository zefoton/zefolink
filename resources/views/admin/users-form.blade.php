<x-layouts.admin title="{{ $user ? 'Edit Pengguna' : 'Tambah Pengguna' }}">
    <div class="mx-auto max-w-2xl">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-gray-100">{{ $user ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h2>
            <form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" class="space-y-4">
                @csrf
                @if ($user)
                    @method('PUT')
                @endif

                <div>
                    <label class="label">Nama <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user?->name) }}" required class="input">
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user?->email) }}" required class="input">
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div>
                    <label class="label">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user?->username) }}" class="input">
                    <x-input-error :messages="$errors->get('username')" class="mt-1" />
                </div>

                <div>
                    <label class="label">{{ $user ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password <span class=\"text-red-500\">*</span>' }}</label>
                    <input type="password" name="password" value="{{ old('password') }}" {{ $user ? '' : 'required' }} class="input">
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Role <span class="text-red-500">*</span></label>
                        <select name="role" class="input">
                            @foreach (['user' => 'User', 'admin' => 'Admin'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('role', $user?->role ?? 'user') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1" />
                    </div>
                    <div>
                        <label class="label">Plan <span class="text-red-500">*</span></label>
                        <select name="plan" class="input">
                            @foreach (['free' => 'Free', 'pro' => 'Pro', 'business' => 'Business'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('plan', $user?->plan ?? 'free') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('plan')" class="mt-1" />
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('admin.users') }}" class="btn-secondary">Batal</a>
                    <button type="submit" class="btn-morph">{{ $user ? 'Simpan Perubahan' : 'Tambah Pengguna' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.admin>