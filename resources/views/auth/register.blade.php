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
                <span class="inline-flex items-center rounded-l-md border border-r-0 border-gray-300 bg-gray-50 px-3 font-mono text-sm text-gray-500 dark:border-gray-600 dark:bg-gray-700">{{ \App\Support\SiteSettings::baseHost() }}/@</span>
                <x-text-input id="username" x-model="username" @input="check()" class="block w-full rounded-l-none font-mono" type="text" name="username" required autocomplete="off" placeholder="username" />
            </div>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Dipakai untuk halaman biolink kamu. Huruf, angka, titik, underscore.</p>
            <div x-show="status === 'checking'" class="mt-2 text-xs text-gray-500 dark:text-gray-400">Memeriksa ketersediaan…</div>
            <div x-show="status === 'available'" class="mt-2 flex items-center gap-1 text-xs text-emerald-600 dark:text-emerald-400">
                <x-icon name="check" class="h-4 w-4" /><span x-text="message"></span>
            </div>
            <div x-show="status === 'unavailable'" class="mt-2 flex items-center gap-1 text-xs text-rose-600 dark:text-rose-400">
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

        <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
            Dengan mendaftar, kamu menyetujui
            <a href="{{ route('terms') }}" target="_blank" class="underline hover:text-brand-600">Ketentuan Layanan</a> dan
            <a href="{{ route('privacy') }}" target="_blank" class="underline hover:text-brand-600">Kebijakan Privasi</a> kami.
        </p>

        <div class="flex items-center justify-end mt-4">
            <a class="btn-secondary mr-3 inline-flex items-center gap-2 text-sm font-semibold" href="{{ route('login') }}">
                Masuk
            </a>

            <x-primary-button>
                Daftar
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
