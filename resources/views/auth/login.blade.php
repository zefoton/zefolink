<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-turnstile />
        </div>

        <!-- Submit row -->
        <div class="mt-4 flex items-center justify-between gap-3">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Lupa password? Hubungi admin melalui
                <a href="{{ route('contact') }}" class="font-medium text-morph-500 hover:text-morph-400 transition-colors underline underline-offset-4">halaman kontak</a>.
            </p>

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">Belum punya akun?</p>
        <a href="{{ route('register') }}" class="btn-morph mt-3 flex w-full items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold ring-2 ring-morph-400 shadow-morph-lg">
            Daftar Gratis
        </a>
    </div>
</x-guest-layout>
