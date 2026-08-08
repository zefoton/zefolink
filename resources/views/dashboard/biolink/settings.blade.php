<x-layouts.dashboard title="Profil Biolink">
    <div class="mx-auto max-w-2xl">
        @if ($biolink)
            <div class="organic-card mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-400">Biolink kamu aktif di:</p>
                    <a href="{{ $biolink->publicUrl() }}" target="_blank" class="font-mono font-semibold text-morph-400 hover:text-morph-300 transition-colors">{{ $biolink->publicUrl() }}</a>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('biolink.preview') }}" class="btn-secondary"><x-icon name="eye" /> Preview</a>
                    <a href="{{ route('biolink.links') }}" class="btn-morph"><x-icon name="list" /> Kelola Link</a>
                </div>
            </div>
        @endif

        <div class="organic-card">
            <form method="POST" action="{{ route('biolink.update') }}" class="space-y-5" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div>
                    <label class="label">Username</label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-gray-600 bg-gray-700 px-3 font-mono text-sm text-gray-300">{{ \App\Support\SiteSettings::baseHost() }}/@</span>
                        <input type="text" value="{{ auth()->user()->username }}" readonly disabled class="input rounded-l-none font-mono opacity-70">
                    </div>
                    <p class="mt-1 text-xs text-gray-400">Mengikuti username akun kamu — satu username untuk login dan halaman biolink.</p>
                </div>

                <div>
                    <label class="label">Foto Profil (PNG, max 3MB)</label>
                    <input type="file" name="profile_image" accept="image/png" class="input">
                    <p class="mt-1 text-xs text-gray-400">Format PNG saja. Maksimal ukuran 3MB. Foto lama akan otomatis diganti.</p>
                    <x-input-error :messages="$errors->get('profile_image')" class="mt-1" />
                    @if ($biolink && $biolink->profile_image)
                        <div class="mt-2">
                            <p class="text-xs text-gray-400 mb-1">Foto saat ini:</p>
                            <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="Profile" class="h-16 w-16 rounded-full object-cover border border-gray-600">
                        </div>
                    @endif
                </div>

                <div>
                    <label class="label">Nama Tampilan</label>
                    <input type="text" name="display_name" value="{{ old('display_name', $biolink->display_name ?? auth()->user()->name) }}" class="input">
                </div>

                <div>
                    <label class="label">Bio</label>
                    <textarea name="bio" rows="3" maxlength="500" placeholder="Ceritakan tentang dirimu…" class="input">{{ old('bio', $biolink->bio ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Warna Background</label>
                        <input type="color" name="background_color" value="{{ old('background_color', $biolink->background_color ?? '#ffffff') }}" class="h-10 w-full rounded-lg border-gray-300 dark:border-gray-600">
                    </div>
                    <div>
                        <label class="label">Gradient (CSS, opsional)</label>
                        <input type="text" name="background_gradient" value="{{ old('background_gradient', $biolink->background_gradient ?? '') }}" placeholder="linear-gradient(135deg,#6366f1,#ec4899)" class="input font-mono text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div>
                        <label class="label">Style Tombol</label>
                        <select name="button_style" class="input">
                            @foreach (['solid' => 'Solid', 'outline' => 'Outline', 'gradient' => 'Gradient', 'rounded' => 'Rounded'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('button_style', $biolink->button_style ?? 'solid') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Tema Halaman</label>
                        <select name="theme_mode" class="input">
                            <option value="light" @selected(old('theme_mode', $biolink->theme_mode ?? 'light') === 'light')>Light</option>
                            <option value="dark" @selected(old('theme_mode', $biolink->theme_mode ?? 'light') === 'dark')>Dark</option>
                        </select>
                    </div>
                    <div>
                        <label class="label">Font</label>
                        <select name="font_family" class="input">
                            @foreach (['sans' => 'Sans (Inter)', 'serif' => 'Serif (Playfair)', 'mono' => 'Mono (JetBrains)', 'poppins' => 'Poppins', 'jakarta' => 'Plus Jakarta Sans'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('font_family', $biolink->font_family ?? 'sans') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="btn-morph">{{ $biolink ? 'Simpan' : 'Buat Biolink' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>