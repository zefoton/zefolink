<x-guest-layout>
    <div class="mb-5 text-center">
        <h1 class="text-lg font-semibold text-ink-50">Lupa Kata Sandi</h1>
        <p class="mt-1 text-xs text-ink-400">
            Masukkan alamat email akun Anda. Kami akan mengirimkan kode verifikasi 6 digit (OTP) untuk mengatur ulang kata sandi.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Alamat Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-turnstile />
            <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Kirim Kode OTP') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-ink-800 pt-6 text-center">
        <a href="{{ route('login') }}" class="text-xs text-ink-400 hover:text-ink-100 transition-colors">
            &larr; Kembali ke halaman login
        </a>
    </div>
</x-guest-layout>
