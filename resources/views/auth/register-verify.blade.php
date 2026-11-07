<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-semibold text-ink-50">Verifikasi Alamat Email</h1>
        <p class="mt-1 text-xs text-ink-400">
            Kode verifikasi 6 digit (OTP) telah dikirim ke <span class="font-mono text-ink-200">{{ $email }}</span>.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('register.verify.store') }}">
        @csrf
        <input type="hidden" name="email" value="{{ $email }}">

        <!-- OTP Code -->
        <div>
            <x-input-label for="otp" :value="__('Masukkan 6 Digit Kode OTP')" />
            <x-text-input id="otp" class="block mt-1 w-full text-center font-mono text-2xl tracking-[8px] text-ice-300 font-bold py-2.5"
                          type="text"
                          name="otp"
                          maxlength="6"
                          inputmode="numeric"
                          placeholder="••••••"
                          :value="old('otp')"
                          required autofocus />
            <x-input-error :messages="$errors->get('otp')" class="mt-2 text-center" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Verifikasi & Aktifkan Akun') }}
            </x-primary-button>
        </div>
    </form>

    <!-- Resend OTP -->
    <div class="mt-6 border-t border-ink-800 pt-4 flex flex-col items-center gap-2 text-xs text-ink-400">
        <form method="POST" action="{{ route('register.resend') }}">
            @csrf
            <input type="hidden" name="email" value="{{ $email }}">
            <span>Belum menerima kode?</span>
            <button type="submit" class="font-medium text-ice-300 underline underline-offset-4 hover:text-white ml-1">
                Kirim Ulang OTP
            </button>
        </form>

        <a href="{{ route('register') }}" class="text-ink-500 hover:text-ink-200 mt-2 transition-colors">
            &larr; Ganti alamat email pendaftaran
        </a>
    </div>
</x-guest-layout>
