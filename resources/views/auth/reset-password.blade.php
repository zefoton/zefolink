<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-semibold text-ink-50">Atur Ulang Kata Sandi</h1>
        <p class="mt-1 text-xs text-ink-400">
            Masukkan kode OTP 6 digit yang telah dikirim ke email Anda beserta kata sandi baru.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full bg-ink-950 font-mono text-xs" type="email" name="email" :value="old('email', $email)" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- OTP Code -->
        <div class="mt-4">
            <x-input-label for="otp" :value="__('Kode Verifikasi OTP (6 Digit)')" />
            <x-text-input id="otp" class="block mt-1 w-full text-center font-mono text-xl tracking-[6px] text-ice-300 font-bold"
                          type="text"
                          name="otp"
                          maxlength="6"
                          inputmode="numeric"
                          placeholder="••••••"
                          :value="old('otp')"
                          required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Kata Sandi Baru (Min. 8 karakter)')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi Baru')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Simpan Kata Sandi Baru') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Resend OTP -->
    <div class="mt-6 border-t border-ink-800 pt-4 flex flex-col items-center gap-2 text-xs text-ink-400">
        <form method="POST" action="{{ route('password.resend') }}">
            @csrf
            <input type="hidden" name="email" value="{{ old('email', $email) }}">
            <span>Tidak menerima kode?</span>
            <button type="submit" class="font-medium text-ice-300 underline underline-offset-4 hover:text-white ml-1">
                Kirim Ulang Kode OTP
            </button>
        </form>

        <a href="{{ route('login') }}" class="text-ink-500 hover:text-ink-200 mt-2 transition-colors">
            &larr; Batalkan dan kembali ke login
        </a>
    </div>
</x-guest-layout>
