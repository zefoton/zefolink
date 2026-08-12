@use('App\Support\BiolinkTheme')

<x-layouts.dashboard title="Profil Biolink">
    @php
        $currentTheme = $biolink?->theme ?? 'classic';
    @endphp

    <div class="mx-auto max-w-2xl space-y-6">
        @if ($biolink)
            <div class="organic-card flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-sm text-ink-400">Biolink kamu aktif di:</p>
                    <a href="{{ $biolink->publicUrl() }}" target="_blank"
                       class="break-all font-mono font-semibold text-ice-300 transition-colors duration-fast hover:text-ice-200">
                        {{ $biolink->publicUrl() }}
                    </a>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('biolink.preview') }}" class="btn-secondary">
                        <x-icon name="eye" class="h-4 w-4" /> Preview
                    </a>
                    <a href="{{ route('biolink.links') }}" class="btn-primary">
                        <x-icon name="list" class="h-4 w-4" /> Kelola Link
                    </a>
                </div>
            </div>
        @endif

        <div x-data="{ tab: 'tampilan' }">
            {{-- Same-page tab bar: Tampilan ↔ Domain (no page navigation) --}}
            <div class="flex gap-1 rounded-card border border-ink-700 bg-ink-900 p-1">
                <button type="button"
                        @click="tab = 'tampilan'"
                        :class="tab === 'tampilan' ? 'bg-ice-300 text-ink-950' : 'text-ink-300 hover:text-ink-100'"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition-colors duration-fast">
                    <x-icon name="palette" class="h-4 w-4" /> Tampilan
                </button>
                <button type="button"
                        @click="tab = 'domain'"
                        :class="tab === 'domain' ? 'bg-ice-300 text-ink-950' : 'text-ink-300 hover:text-ink-100'"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold transition-colors duration-fast">
                    <x-icon name="globe" class="h-4 w-4" /> Domain
                </button>
            </div>

            {{-- ===================== TAB: TAMPILAN ===================== --}}
            <div x-show="tab === 'tampilan'" x-cloak class="mt-6 space-y-6">
                <form method="POST" action="{{ route('biolink.update') }}" class="space-y-6" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    {{-- Profil --}}
                    <div class="organic-card">
                        <h2 class="mb-4 font-semibold text-ink-100">Profil</h2>
                        <div class="space-y-4">
                            <div>
                                <label class="label">Username</label>
                                <div class="flex items-stretch">
                                    <span class="inline-flex items-center rounded-l-input bg-ink-700 px-3 font-mono text-sm text-ink-300">
                                        {{ \App\Support\SiteSettings::baseHost() }}/@
                                    </span>
                                    <input type="text" value="{{ auth()->user()->username }}" readonly disabled
                                           class="input rounded-l-none font-mono opacity-70">
                                </div>
                                <p class="mt-1 text-xs text-ink-400">
                                    Mengikuti username akun kamu — satu username untuk login dan halaman biolink.
                                </p>
                            </div>

                            <div>
                                <label class="label">Foto Profil (PNG, max 3MB)</label>
                                <input type="file" name="profile_image" accept="image/png" class="input">
                                <p class="mt-1 text-xs text-ink-400">Format PNG saja. Maksimal ukuran 3MB. Foto lama akan otomatis diganti.</p>
                                <x-input-error :messages="$errors->get('profile_image')" class="mt-1" />
                                @if ($biolink && $biolink->profile_image)
                                    <div class="mt-2">
                                        <p class="mb-1 text-xs text-ink-400">Foto saat ini:</p>
                                        <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="Profile"
                                             class="h-16 w-16 rounded-full border border-ink-600 object-cover">
                                    </div>
                                @endif
                            </div>

                            <div>
                                <label class="label">Nama Tampilan</label>
                                <input type="text" name="display_name"
                                       value="{{ old('display_name', $biolink->display_name ?? auth()->user()->name) }}"
                                       class="input">
                            </div>

                            <div>
                                <label class="label">Bio</label>
                                <textarea name="bio" rows="3" maxlength="500"
                                          placeholder="Ceritakan tentang dirimu…"
                                          class="input">{{ old('bio', $biolink->bio ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Desain (template) --}}
                    <div class="organic-card">
                        <h2 class="mb-1 font-semibold text-ink-100">Desain Halaman</h2>
                        <p class="mb-4 text-xs text-ink-400">
                            Pilih salah satu dari 5 desain. Semua warna tetap bisa kamu atur lewat pemilih warna —
                            tanpa menulis CSS sama sekali.
                        </p>
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">
                            @foreach (BiolinkTheme::THEMES as $themeVal)
                                <label class="cursor-pointer">
                                    <input type="radio" name="theme" value="{{ $themeVal }}"
                                           @checked(old('theme', $currentTheme) === $themeVal)
                                           class="peer sr-only">
                                    <div class="flex h-full flex-col gap-2 rounded-card border border-ink-700 bg-ink-900 p-3 transition-colors duration-fast peer-checked:border-ice-300 peer-checked:ring-2 peer-checked:ring-ice-300/40">
                                        <span class="flex h-10 w-full overflow-hidden rounded-md border border-ink-700">
                                            @php [$sw1, $sw2] = BiolinkTheme::PREVIEWS[$themeVal] ?? ['#6366f1', '#ffffff']; @endphp
                                            <span class="flex-1" style="background: {{ $sw1 }}"></span>
                                            <span class="flex-1" style="background: {{ $sw2 }}"></span>
                                        </span>
                                        <span class="text-xs font-medium text-ink-100">{{ BiolinkTheme::label($themeVal) }}</span>
                                        <span class="text-[11px] leading-snug text-ink-400">{{ BiolinkTheme::DESCRIPTIONS[$themeVal] ?? '' }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    {{-- Color pickers --}}
                    <div class="organic-card">
                        <h2 class="mb-1 font-semibold text-ink-100">Warna</h2>
                        <p class="mb-3 text-xs text-ink-400">
                            Sesuaikan tiap elemen lewat pemilih warna. Setiap tema akan memakai warna-warna ini
                            sebagai dasar, jadi kamu bebas mencampur.
                        </p>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            {{-- Warna Latar --}}
                            <div x-data="{ v: '{{ old('background_color', $bgColor) }}' }">
                                <label class="label text-xs">Warna Latar</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="background_color" x-model="v"
                                           class="h-10 w-12 shrink-0 cursor-pointer rounded-lg border-ink-600 bg-ink-900 p-0">
                                    <input type="text" x-model="v" placeholder="#000000"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           class="input font-mono text-sm">
                                </div>
                            </div>

                            {{-- Warna Aksen --}}
                            <div x-data="{ v: '{{ old('secondary_color', $secondary) }}' }">
                                <label class="label text-xs">Warna Aksen (kedua)</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="secondary_color" x-model="v"
                                           class="h-10 w-12 shrink-0 cursor-pointer rounded-lg border-ink-600 bg-ink-900 p-0">
                                    <input type="text" x-model="v" placeholder="#6366f1"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           class="input font-mono text-sm">
                                </div>
                            </div>

                            {{-- Warna Tombol --}}
                            <div x-data="{ v: '{{ old('button_color', $btnColor) }}' }">
                                <label class="label text-xs">Warna Tombol</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="button_color" x-model="v"
                                           class="h-10 w-12 shrink-0 cursor-pointer rounded-lg border-ink-600 bg-ink-900 p-0">
                                    <input type="text" x-model="v" placeholder="#111827"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           class="input font-mono text-sm">
                                </div>
                            </div>

                            {{-- Warna Teks Tombol --}}
                            <div x-data="{ v: '{{ old('button_text_color', $btnText) }}' }">
                                <label class="label text-xs">Warna Teks Tombol</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="button_text_color" x-model="v"
                                           class="h-10 w-12 shrink-0 cursor-pointer rounded-lg border-ink-600 bg-ink-900 p-0">
                                    <input type="text" x-model="v" placeholder="#ffffff"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           class="input font-mono text-sm">
                                </div>
                                <p class="mt-1 text-[11px] leading-snug text-ink-400">
                                    Style Outline memakai warna tombol sebagai border, teks menyesuaikan.
                                </p>
                            </div>

                            {{-- Warna Teks / Font --}}
                            <div class="sm:col-span-2" x-data="{ v: '{{ old('text_color', $textColor) }}' }">
                                <label class="label text-xs">Warna Teks / Font</label>
                                <div class="flex items-center gap-2">
                                    <input type="color" name="text_color" x-model="v"
                                           class="h-10 w-12 shrink-0 cursor-pointer rounded-lg border-ink-600 bg-ink-900 p-0">
                                    <input type="text" x-model="v" placeholder="#1f2937"
                                           pattern="^#[0-9A-Fa-f]{6}$"
                                           class="input font-mono text-sm">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Style selectors --}}
                    <div class="organic-card">
                        <h2 class="mb-1 font-semibold text-ink-100">Gaya &amp; Tata Letak</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="label">Style Tombol</label>
                                <select name="button_style" class="input">
                                    @foreach (['solid' => 'Solid', 'outline' => 'Outline', 'gradient' => 'Gradient', 'rounded' => 'Rounded'] as $val => $lbl)
                                        <option value="{{ $val }}"
                                            @selected(old('button_style', $biolink->button_style ?? 'solid') === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Posisi Tombol</label>
                                <select name="buttons_align" class="input">
                                    @foreach (['center' => 'Rata Tengah', 'left' => 'Rata Kiri'] as $val => $lbl)
                                        <option value="{{ $val }}"
                                            @selected(old('buttons_align', $biolink->buttons_align ?? 'center') === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="label">Tema Halaman</label>
                                <select name="theme_mode" class="input">
                                    <option value="light" @selected(old('theme_mode', $biolink->theme_mode ?? 'light') === 'light')>Light (cerah)</option>
                                    <option value="dark" @selected(old('theme_mode', $biolink->theme_mode ?? 'light') === 'dark')>Dark (gelap)</option>
                                </select>
                            </div>
                            <div>
                                <label class="label">Font</label>
                                <select name="font_family" class="input">
                                    @foreach (['sans' => 'Sans (Inter)', 'serif' => 'Serif (Playfair)', 'mono' => 'Mono (JetBrains)', 'poppins' => 'Poppins', 'jakarta' => 'Plus Jakarta Sans'] as $val => $lbl)
                                        <option value="{{ $val }}"
                                            @selected(old('font_family', $biolink->font_family ?? 'sans') === $val)>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="btn-primary">{{ $biolink ? 'Simpan Desain' : 'Buat Biolink' }}</button>
                    </div>
                </form>
            </div>

            {{-- ===================== TAB: DOMAIN ===================== --}}
            <div x-show="tab === 'domain'" x-cloak class="mt-6 space-y-6">
                @include('dashboard.domains._my_content')
            </div>
        </div>
    </div>
</x-layouts.dashboard>
