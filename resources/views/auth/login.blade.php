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
            <div class="flex items-center justify-between">
                <x-input-label for="password" :value="__('Password')" />
                <a href="{{ route('password.request') }}" class="text-xs text-ink-400 hover:text-ice-300 transition-colors">
                    Lupa password?
                </a>
            </div>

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
        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                {{ __('Masuk') }}
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-ink-800 pt-6 space-y-2">
        <p class="text-center text-xs text-ink-400">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors hover:text-white">Daftar Sekarang</a>
        </p>
        <p class="text-center text-xs text-ink-500">
            Butuh bantuan? Baca <a href="{{ route('docs') }}#bantuan" class="text-ink-400 underline underline-offset-4 hover:text-ink-200">panduan bantuan</a>.
        </p>
    </div>
</x-guest-layout>
