@use('App\Support\BiolinkTheme')

<x-layouts.dashboard title="Profil Biolink">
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

            <div x-show="tab === 'tampilan'" x-cloak class="mt-6 space-y-6">
                <form method="POST" action="{{ route('biolink.update') }}" class="space-y-6" enctype="multipart/form-data">
                    @csrf @method('PUT')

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

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="btn-primary">{{ $biolink ? 'Simpan Profil' : 'Buat Biolink' }}</button>
                    </div>
                </form>
            </div>

            <div x-show="tab === 'domain'" x-cloak class="mt-6 space-y-6">
                @include('dashboard.domains._my_content')
            </div>
        </div>
    </div>
</x-layouts.dashboard>
