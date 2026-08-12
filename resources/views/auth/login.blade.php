<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email atau Username -->
        <div>
            <x-input-label for="login" :value="__('Email atau Username')" />
            <x-text-input id="login" class="block mt-1 w-full" type="text" name="login" :value="old('login')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('login')" class="mt-2" />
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
            <p class="text-xs text-ink-400">
                Lupa password? Baca
                <a href="{{ route('docs') }}#bantuan" class="font-medium text-ice-300 transition-colors duration-fast hover:text-ice-200 underline underline-offset-4">panduan bantuan</a>.
            </p>

            <x-primary-button>
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-ink-700 pt-6">
        <p class="text-center text-sm text-ink-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">Daftar Sekarang</a>
        </p>
    </div>
</x-guest-layout>
