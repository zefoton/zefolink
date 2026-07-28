<x-layouts.dashboard title="Preferensi">
    <div class="mx-auto max-w-2xl">
        <div class="card">
            <h2 class="mb-4 font-semibold">Tampilan</h2>
            <form method="POST" action="{{ route('settings.preferences.update') }}" class="space-y-4"
                  x-data="{ theme: '{{ $user->theme_preference }}' }">
                @csrf @method('PUT')
                <div>
                    <label class="label">Tema Default</label>
                    <div class="grid grid-cols-3 gap-3">
                        @foreach (['light' => '☀️ Light', 'dark' => '🌙 Dark', 'auto' => '💻 Auto'] as $val => $lbl)
                            <label class="cursor-pointer rounded-xl border-2 p-4 text-center text-sm font-medium transition"
                                   :class="theme === '{{ $val }}' ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-900/30 dark:text-brand-200' : 'border-gray-200 dark:border-gray-700'">
                                <input type="radio" name="theme_preference" value="{{ $val }}" x-model="theme"
                                       @change="$store.theme.pref = '{{ $val }}'; localStorage.setItem('bezn-theme', '{{ $val }}')" class="sr-only">
                                {{ $lbl }}
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-2 text-xs text-gray-400">Perubahan tema langsung diterapkan di browser ini. Klik simpan untuk menyimpan sebagai default akun.</p>
                </div>
                <div class="flex justify-end"><button class="btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>
