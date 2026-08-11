<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Full Name -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Username -->
        <div class="mt-4" x-data="usernameChecker(@js(route('username.check')), {{ $errors->has('username') ? 'true' : 'false' }}, @js(old('username')))">
            <x-input-label for="username" value="Username" />
            <div class="mt-1 flex items-stretch">
                <span class="inline-flex items-center rounded-l-input bg-ink-700 px-3 font-mono text-sm text-ink-300">{{ \App\Support\SiteSettings::baseHost() }}/@</span>
                <x-text-input id="username" x-model="username" @input="check()" class="block w-full rounded-l-none font-mono" type="text" name="username" required autocomplete="off" placeholder="username" />
            </div>
            <p class="mt-1 text-xs text-ink-400">Dipakai untuk halaman biolink kamu. Huruf, angka, titik, underscore.</p>
            <div x-show="status === 'checking'" class="mt-2 text-xs text-ink-400">Memeriksa ketersediaan…</div>
            <div x-show="status === 'available'" class="mt-2 flex items-center gap-1 text-xs text-emerald-400">
                <x-icon name="check" class="h-4 w-4" /><span x-text="message"></span>
            </div>
            <div x-show="status === 'unavailable'" class="mt-2 flex items-center gap-1 text-xs text-rose-400">
                <x-icon name="x" class="h-4 w-4" /><span x-text="message"></span>
            </div>
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-turnstile />
        </div>

        <p class="mt-4 text-xs text-ink-400">
            Dengan mendaftar, kamu menyetujui
            <a href="{{ route('terms') }}" target="_blank" class="text-ice-300 underline hover:text-ice-200">Ketentuan Layanan</a> dan
            <a href="{{ route('privacy') }}" target="_blank" class="text-ice-300 underline hover:text-ice-200">Kebijakan Privasi</a> kami.
        </p>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                Daftar
            </x-primary-button>
        </div>
    </form>

    <div class="mt-6 border-t border-ink-700 pt-6">
        <p class="text-center text-sm text-ink-400">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">Masuk</a>
        </p>
    </div>
</x-guest-layout>
