<x-layouts.dashboard title="Profil Biolink">
    <div class="mx-auto max-w-2xl">
        @if ($biolink)
            <div class="organic-card mb-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-ink-400">Biolink kamu aktif di:</p>
                    <a href="{{ $biolink->publicUrl() }}" target="_blank" class="font-mono font-semibold text-ice-300 transition-colors duration-fast hover:text-ice-200">{{ $biolink->publicUrl() }}</a>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('biolink.preview') }}" class="btn-secondary"><x-icon name="eye" /> Preview</a>
                    <a href="{{ route('biolink.links') }}" class="btn-primary"><x-icon name="list" /> Kelola Link</a>
                </div>
            </div>
        @endif

{{-- Domain sendiri (custom domain, donation-gated) --}}
        <div class="organic-card">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-semibold text-ink-100">Domain Sendiri</h2>
                @if ($domain && $domain->is_verified)
                    <span class="badge bg-emerald-900/20 border border-emerald-700/60 px-3 py-1.5 text-emerald-300">
                        <x-icon name="check" class="h-3.5 w-3.5" /> Terverifikasi
                    </span>
                @elseif ($domain)
                    <span class="badge bg-blue-900/20 border border-blue-700/60 px-3 py-1.5 text-blue-300">
                        <x-icon name="clock" class="h-3.5 w-3.5" /> Menunggu Verifikasi DNS
                    </span>
                @elseif ($hasPendingRequest)
                    <span class="badge bg-amber-900/20 border border-amber-700/60 px-3 py-1.5 text-amber-300">
                        <x-icon name="clock" class="h-3.5 w-3.5" /> Diproses Admin
                    </span>
                @endif
            </div>

            <p class="mt-2 text-sm leading-relaxed text-ink-400">
                Default biolink kamu:
                <code class="code">{{ $biolink?->publicUrl() ?? \App\Support\SiteSettings::baseUrl().'/@'.auth()->user()->username }}</code>. Dengan domain sendiri, biolink
                tampil tanpa <code class="code">/@username</code> — langsung di root domain milikmu.
            </p>

            @if ($domain && $domain->is_verified)
                <div class="mt-4 flex items-center gap-3 rounded-input bg-ink-900 p-3">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-emerald-500/15 text-emerald-300">
                        <x-icon name="globe" class="h-3.5 w-3.5" />
                    </span>
                    <div class="min-w-0">
                        <p class="truncate font-mono text-sm text-ice-300">{{ $domain->baseUrl() }}</p>
                        <p class="text-xs text-ink-400">
                            {{ $domain->targetsBiolink() ? 'Biolink kamu tampil langsung di root domain.' : 'Domain siap dipakai untuk shortlink.' }}
                        </p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('shortlinks.create') }}" class="btn-secondary">
                        <x-icon name="link" class="h-4 w-4" /> Buat Shortlink
                    </a>
                    @if ($latestRequest)
                        <a href="{{ route('domain-requests.show', $latestRequest) }}" class="btn-ghost">
                            <x-icon name="globe" class="h-4 w-4" /> Detail Domain
                        </a>
                    @endif
                </div>
            @elseif ($domain)
                <div class="mt-4 rounded-input border border-blue-700/60 bg-blue-500/10 p-4 text-sm text-blue-200">
                    <p class="flex items-start gap-2">
                        <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0" />
                        <span>
                            Domain <code class="font-mono">{{ $domain->host }}</code> sudah disetujui.
                            Tambahkan dua record DNS lalu verifikasi supaya domain aktif.
                        </span>
                    </p>
                </div>
                @if ($latestRequest)
                    <a href="{{ route('domain-requests.show', $latestRequest) }}" class="btn-primary mt-4">
                        <x-icon name="globe" class="h-4 w-4" /> Verifikasi DNS Sekarang
                    </a>
                @endif
            @elseif ($hasPendingRequest)
                <div class="mt-4 rounded-input border border-amber-700/60 bg-amber-500/10 p-4 text-sm text-amber-200">
                    <p class="flex items-start gap-2">
                        <x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0" />
                        <span>
                            Request domain kamu sedang ditinjau admin. Begitu disetujui, langkah
                            verifikasi DNS akan tersedia di menu Req Domain.
                        </span>
                    </p>
                </div>
                <a href="{{ route('domain-requests.index') }}" class="btn-secondary mt-4">
                    <x-icon name="globe" class="h-4 w-4" /> Cek Status Request
                </a>
            @else
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-900 p-4">
                    <p class="max-w-md text-sm leading-relaxed text-ink-400">
                        Custom domain adalah bentuk dukungan ke BeznLink. Ajukan request, donasi,
                        lalu verifikasi DNS — domain langsung aktif untuk shortlink &amp; biolink.
                    </p>
                    <a href="{{ route('domain-requests.create') }}" class="btn-primary shrink-0">
                        <x-icon name="globe" class="h-4 w-4" /> Ajukan Domain
                    </a>
                </div>
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
                   class="mt-3 inline-flex items-center gap-1.5 text-xs font-medium text-iris-200 transition-colors duration-fast hover:text-iris-100">
                    <x-icon name="heart" class="h-3.5 w-3.5" /> Donasi &amp; dukung pengembangan
                </a>
            @endif
        </div>

        <div class="organic-card">
            <form method="POST" action="{{ route('biolink.update') }}" class="space-y-5" enctype="multipart/form-data">
                @csrf @method('PUT')

                <div>
                    <label class="label">Username</label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-input bg-ink-700 px-3 font-mono text-sm text-ink-300">{{ \App\Support\SiteSettings::baseHost() }}/@</span>
                        <input type="text" value="{{ auth()->user()->username }}" readonly disabled class="input rounded-l-none font-mono opacity-70">
                    </div>
                    <p class="mt-1 text-xs text-ink-400">Mengikuti username akun kamu — satu username untuk login dan halaman biolink.</p>
                </div>

                <div>
                    <label class="label">Foto Profil (PNG, max 3MB)</label>
                    <input type="file" name="profile_image" accept="image/png" class="input">
                    <p class="mt-1 text-xs text-ink-400">Format PNG saja. Maksimal ukuran 3MB. Foto lama akan otomatis diganti.</p>
                    <x-input-error :messages="$errors->get('profile_image')" class="mt-1" />
                    @if ($biolink && $biolink->profile_image)
                        <div class="mt-2">
                            <p class="mb-1 text-xs text-ink-400">Foto saat ini:</p>
                            <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="Profile" class="h-16 w-16 rounded-full border border-ink-600 object-cover">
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
                        <input type="color" name="background_color" value="{{ old('background_color', $biolink->background_color ?? '#ffffff') }}" class="h-10 w-full rounded-lg border-ink-600 bg-ink-900">
                    </div>
                    <div>
                        <label class="label">Gradient (CSS, opsional)</label>
                        <input type="text" name="background_gradient" value="{{ old('background_gradient', $biolink->background_gradient ?? '') }}" placeholder="linear-gradient(135deg,#6366f1,#ec4899)" class="input font-mono text-xs">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Style Tombol</label>
                        <select name="button_style" class="input">
                            @foreach (['solid' => 'Solid', 'outline' => 'Outline', 'gradient' => 'Gradient', 'rounded' => 'Rounded'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('button_style', $biolink->button_style ?? 'solid') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label">Posisi Tombol</label>
                        <select name="buttons_align" class="input">
                            @foreach (['center' => 'Rata Tengah', 'left' => 'Rata Kiri'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('buttons_align', $biolink->buttons_align ?? 'center') === $val)>{{ $lbl }}</option>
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
                    <button type="submit" class="btn-primary">{{ $biolink ? 'Simpan' : 'Buat Biolink' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.dashboard>