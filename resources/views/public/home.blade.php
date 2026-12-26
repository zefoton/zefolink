@extends('public._layout', [
    'title' => 'mysrc - Zefolink - Shortlink & Biolink Open-Source',
    'description' => 'Platform shortlink dan biolink open-source dari Zefoton Technologies. Perpendek URL, kelola halaman bio, pantau analitik klik, dan self-host penuh di server Anda.',
])

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'SoftwareApplication',
    'name' => 'mysrc - Zefolink',
    'url' => rtrim(\App\Support\SiteSettings::baseUrl(), '/').'/',
    'applicationCategory' => 'DeveloperApplication',
    'operatingSystem' => 'Web',
    'inLanguage' => 'id-ID',
    'publisher' => ['@id' => 'https://zefoton.com/#organization'],
    'featureList' => [
        'Pemendek URL open-source dengan kode kustom',
        'Proteksi kata sandi per tautan',
        'Tanggal kadaluarsa per tautan',
        'QR code otomatis untuk setiap tautan',
        'Analitik klik: perangkat, browser, OS, dan referrer',
        'Halaman biolink di /@username dengan tema kustom',
        'Self-hosted dengan Docker dan PostgreSQL',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@endpush

@section('content')
@php
    $githubUrl = \App\Support\SiteSettings::githubUrl();
    $baseHost = \App\Support\SiteSettings::baseHost();
    $donateUrl = 'https://zefoton.com/donate-id';
@endphp

{{-- Floating Desktop Section Dots --}}
<nav id="zf-section-dots" aria-label="Navigasi bagian" class="hidden lg:flex fixed right-5 top-1/2 -translate-y-1/2 z-40 flex-col items-center gap-2.5">
    <a href="#hero" data-dot-target="hero" aria-label="Beranda" class="block h-6 w-2.5 rounded-full bg-[#3B5BFF] transition-all duration-300"></a>
    <a href="#fitur" data-dot-target="fitur" aria-label="Fitur" class="block h-2 w-2 rounded-full bg-[#3C3E42] hover:bg-[#6E737D] transition-all duration-300"></a>
    <a href="#opensource" data-dot-target="opensource" aria-label="Open Source" class="block h-2 w-2 rounded-full bg-[#3C3E42] hover:bg-[#6E737D] transition-all duration-300"></a>
    <a href="#biolink" data-dot-target="biolink" aria-label="Biolink" class="block h-2 w-2 rounded-full bg-[#3C3E42] hover:bg-[#6E737D] transition-all duration-300"></a>
    <a href="#donasi" data-dot-target="donasi" aria-label="Donasi" class="block h-2 w-2 rounded-full bg-[#3C3E42] hover:bg-[#6E737D] transition-all duration-300"></a>
    <a href="#faq" data-dot-target="faq" aria-label="FAQ" class="block h-2 w-2 rounded-full bg-[#3C3E42] hover:bg-[#6E737D] transition-all duration-300"></a>
</nav>

{{-- SECTION 1: Hero --}}
<section id="hero" data-fullpage-section class="relative overflow-hidden lg:min-h-[calc(100vh-4rem)] flex flex-col justify-center">
    {{-- Atmospheric Glow & Subtle Architectural Grid (below content) --}}
    <div class="pointer-events-none absolute inset-0 zf-hero-glow"></div>
    <div class="pointer-events-none absolute inset-0 zf-grid-bg"></div>
    <div data-orbit class="pointer-events-none absolute left-1/2 top-1/3 h-[520px] w-[520px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-white/[0.04]"></div>
    <div data-orbit-reverse class="pointer-events-none absolute left-1/2 top-1/3 h-[700px] w-[700px] -translate-x-1/2 -translate-y-1/2 rounded-full border border-dashed border-[#3B5BFF]/10"></div>

    <div class="relative z-10 mx-auto w-full max-w-[1200px] px-6 py-14 sm:py-20 text-center">
        <div data-hero-stagger class="inline-flex items-center gap-2 rounded-full border border-[#3B5BFF]/30 bg-[#181A1F]/80 px-3.5 py-1 backdrop-blur-md">
            <span class="h-1.5 w-1.5 rounded-full bg-[#00B67A]"></span>
            <span class="font-mono text-[10px] font-medium uppercase tracking-[0.12em] text-[#9EB2FF]">Open-Source by Zefoton Technologies</span>
        </div>

        <h1 data-hero-stagger class="mx-auto mt-5 max-w-2xl font-display text-[28px] font-bold leading-[1.12] tracking-[-0.03em] text-white sm:text-[40px] md:text-[46px]">
            Shortlink &amp; Biolink Open-Source.
        </h1>

        <p data-hero-stagger class="mx-auto mt-3 max-w-lg text-[15px] leading-[1.6] text-[var(--zf-muted)]">
            Perpendek tautan, buat halaman bio, dan pantau klik secara gratis atau self-host di server Anda.
        </p>

        {{-- Inline Shortener Box (with always-visible custom slug input) --}}
        <div data-hero-stagger class="mx-auto mt-8 max-w-2xl text-left">
            <form method="POST" action="{{ route('shorten.store') }}"
                  x-data="codeChecker(@js(route('shorten.check')), true, @js(old('short_code')))"
                  @submit="if (! canSubmit()) $event.preventDefault()"
                  class="zf-glass rounded-[24px] p-5 sm:p-6 shadow-[0_24px_80px_-20px_rgba(0,0,0,0.65)]">
                @csrf
                {{-- Honeypot anti-spam --}}
                <input type="text" name="website_url" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input type="url" name="original_url" value="{{ old('original_url') }}" required
                           placeholder="Tempel tautan panjang di sini..."
                           class="input flex-1 font-mono text-[13px]">
                    <button type="submit" class="btn-primary whitespace-nowrap px-6 py-3">
                        Perpendek Link
                    </button>
                </div>
                <x-input-error :messages="$errors->get('original_url')" class="mt-2" />

                {{-- Always-visible Custom Slug Input --}}
                <div class="mt-3.5">
                    <label class="mb-1.5 block text-xs font-medium text-[var(--zf-muted)]">Slug kustom (opsional)</label>
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-[14px] border border-r-0 border-[var(--zf-border)] bg-[var(--zf-card)] px-3.5 font-mono text-xs text-[var(--zf-dim)]">
                            {{ $baseHost }}/
                        </span>
                        <input type="text" name="short_code" x-model="code" @input.debounce.400ms="check()"
                               placeholder="nama-tautan" class="input rounded-l-none font-mono text-xs">
                    </div>
                    <p class="mt-1.5 text-xs" x-show="status" x-cloak>
                        <span x-show="status === 'checking'" class="text-[var(--zf-muted)]">Mengecek ketersediaan...</span>
                        <span x-show="status === 'available'" class="font-medium text-[#00B67A]">Tersedia - kode ini siap dipakai.</span>
                        <span x-show="status === 'unavailable'" class="text-[#EF4444]" x-text="message"></span>
                    </p>
                    <p class="mt-1.5 text-xs text-[var(--zf-muted)]" x-show="suggestions.length" x-cloak>
                        Saran:
                        <template x-for="s in suggestions" :key="s">
                            <button type="button" @click="code = s; check()"
                                    class="ml-1 rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] px-2.5 py-0.5 font-mono text-xs text-[#9EB2FF] hover:border-[#3B5BFF]"
                                    x-text="s"></button>
                        </template>
                    </p>
                    <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
                </div>

                <div class="mt-3">
                    <x-turnstile />
                    <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
                </div>

                <p class="mt-4 text-xs leading-relaxed text-[var(--zf-dim)]">
                    @auth
                        Anda sedang masuk - tautan otomatis tersimpan permanen di dashboard Anda.
                    @else
                        Tautan anonim aktif selama {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan.
                        <a href="{{ route('register') }}" class="text-[#9EB2FF] underline underline-offset-4 hover:text-white">Daftar gratis</a>
                        untuk tautan permanen, password, dan analitik lengkap.
                    @endauth
                </p>
            </form>
        </div>

        {{-- Primary Action Row --}}
        <div data-hero-stagger class="mt-8 flex flex-wrap items-center justify-center gap-3">
            @if ($githubUrl)
                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary px-6 py-3">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                    </svg>
                    Lihat di GitHub
                </a>
            @endif
            <a href="{{ route('register') }}" class="btn-primary px-6 py-3">Mulai Gratis</a>
            <a href="{{ route('docs') }}" class="btn-ghost px-5 py-3">Dokumentasi</a>
        </div>
    </div>

    {{-- Kinetic Capability Marquee --}}
    <div class="zf-marquee-wrap relative z-10 mt-auto border-y border-[var(--zf-divider)] bg-[#07090E]/60 py-3.5 overflow-hidden">
        <div class="zf-marquee-track flex items-center gap-10 whitespace-nowrap font-mono text-[12px] text-[var(--zf-muted)]">
            @foreach (range(1, 2) as $loopCopy)
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#3B5BFF]"></span> Open-Source &amp; Self-Hosted</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#00B67A]"></span> Shortlink Kustom &amp; QR Code</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#6B85FF]"></span> Biolink /@username</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#F6B94E]"></span> Analitik Privasi-First</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#3B5BFF]"></span> Proteksi Password &amp; Expiry</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#00B67A]"></span> Docker + PostgreSQL 17</span>
                <span class="inline-flex items-center gap-2"><span class="h-1.5 w-1.5 rounded-full bg-[#6B85FF]"></span> Laravel 13 + Tailwind CSS</span>
            @endforeach
        </div>
    </div>
</section>

{{-- SECTION 2: 12-Column Asymmetric Neon Bento Grid --}}
<section id="fitur" data-fullpage-section class="border-t border-[var(--zf-divider)] bg-[var(--zf-canvas)] py-24 lg:min-h-[calc(100vh-4rem)] flex items-center">
    <div class="mx-auto w-full max-w-[1200px] px-6">
        <div data-reveal class="max-w-2xl">
            <p class="zf-eyebrow">Arsitektur &amp; Kapabilitas</p>
            <h2 class="mt-3 font-display text-[28px] font-bold leading-[1.12] tracking-[-0.025em] text-white sm:text-[40px]">
                Dirancang untuk kendali penuh, bukan sekadar pemendek URL biasa.
            </h2>
            <p class="mt-4 text-[16px] leading-[1.6] text-[var(--zf-muted)]">
                Setiap fitur dibangun dengan standar rekayasa modern: cepat, minim ketergantungan eksternal, dan transparan secara kode.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-12">
            {{-- Main Asymmetric Bento Card (7 cols) --}}
            <div data-reveal data-scroll-scale class="zf-bento-card rounded-[24px] p-8 lg:col-span-7 flex flex-col justify-between">
                <div>
                    <span class="badge badge-accent">Core Engine</span>
                    <h3 class="mt-4 font-display text-[24px] font-bold leading-[1.2] text-white sm:text-[26px]">
                        Manajemen Tautan Presisi
                    </h3>
                    <p class="mt-3 max-w-xl text-[15px] leading-[1.65] text-[var(--zf-muted)]">
                        Ubah tujuan URL kapan saja tanpa merusak tautan yang sudah dibagikan. Atur kode slug kustom, proteksi kata sandi, tanggal kadaluarsa otomatis, dan unduh QR code siap cetak.
                    </p>
                </div>

                <div class="mt-8 rounded-[18px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-5 font-mono text-xs">
                    <div class="flex items-center justify-between border-b border-[var(--zf-divider)] pb-3">
                        <span class="inline-flex items-center gap-2 text-white">
                            <span class="h-2 w-2 rounded-full bg-[#00B67A]"></span>
                            {{ $baseHost }}/rilis-v2
                        </span>
                        <span class="badge badge-success">301 Aktif</span>
                    </div>
                    <div class="mt-4 space-y-2.5 text-[var(--zf-muted)]">
                        <div class="flex justify-between gap-4">
                            <span>Tujuan</span>
                            <span class="truncate text-white">https://zefoton.com/zefolink</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span>Proteksi Sandi</span>
                            <span class="text-[#00B67A]">Aktif</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span>Total Klik</span>
                            <span class="tabular-nums text-white font-semibold">1,420</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Stacked Right Cards (5 cols) --}}
            <div class="flex flex-col gap-6 lg:col-span-5">
                <div data-reveal data-reveal-delay="1" class="zf-bento-card rounded-[24px] p-7">
                    <span class="badge badge-success">Privacy-First</span>
                    <h3 class="mt-4 font-display text-[20px] font-bold text-white">
                        Analitik Tanpa Melacak Pribadi
                    </h3>
                    <p class="mt-2.5 text-[14px] leading-[1.65] text-[var(--zf-muted)]">
                        Pantau perangkat, browser, sistem operasi, distribusi jam, dan referrer. Setiap alamat IP dianonimkan otomatis sebelum disimpan.
                    </p>
                    <div class="mt-5 grid grid-cols-2 gap-3 font-mono text-xs">
                        <div class="rounded-[12px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-3.5">
                            <p class="text-[var(--zf-dim)]">Mobile</p>
                            <p class="mt-1 text-xl font-semibold text-white tabular-nums">68%</p>
                        </div>
                        <div class="rounded-[12px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-3.5">
                            <p class="text-[var(--zf-dim)]">Desktop</p>
                            <p class="mt-1 text-xl font-semibold text-white tabular-nums">32%</p>
                        </div>
                    </div>
                </div>

                <div data-reveal data-reveal-delay="2" class="zf-bento-card rounded-[24px] p-7">
                    <span class="badge">Zero Lock-In</span>
                    <h3 class="mt-4 font-display text-[20px] font-bold text-white">
                        Font Lokal &amp; Siap Self-Host
                    </h3>
                    <p class="mt-2.5 text-[14px] leading-[1.65] text-[var(--zf-muted)]">
                        Seluruh aset tipografi dibundel lokal tanpa ketergantungan Google Fonts CDN. Jalankan instan via Docker Compose dengan PostgreSQL 17.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 3: Cobalt Editorial Section (Open-Source Philosophy) --}}
<section id="opensource" data-fullpage-section class="bg-gradient-to-b from-[#0022CC] via-[#0033EE] to-[#00188F] py-24 lg:min-h-[calc(100vh-4rem)] flex items-center">
    <div class="mx-auto w-full max-w-[1200px] px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div data-reveal="left" class="lg:col-span-7">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#C4D1FF]">Open-Source Infrastructure</p>
                <h2 class="mt-3 font-display text-[30px] font-bold leading-[1.1] tracking-[-0.03em] text-white sm:text-[44px]">
                    Dibangun Terbuka oleh Zefoton Technologies.
                </h2>
                <p class="mt-5 max-w-2xl text-[16px] leading-[1.65] text-white/85">
                    Anda bebas mengaudit kode sumber, menyesuaikan branding, menonaktifkan atau mengaktifkan Cloudflare Turnstile dari panel admin, serta menempatkannya di infrastruktur VPS milik sendiri.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($githubUrl)
                        <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-full bg-white px-6 py-3 text-[14px] font-semibold text-[#00188F] transition hover:bg-[#E0E7FF]">
                            Buka Repository GitHub
                        </a>
                    @endif
                    <a href="{{ route('docs') }}"
                       class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/10 px-6 py-3 text-[14px] font-medium text-white backdrop-blur-md transition hover:bg-white/20">
                        Baca Dokumentasi
                    </a>
                </div>
            </div>

            <div data-reveal="right" class="lg:col-span-5">
                <div class="rounded-[24px] border border-white/15 bg-black/40 p-6 backdrop-blur-md">
                    <div class="flex items-center justify-between border-b border-white/10 pb-3">
                        <span class="font-mono text-xs text-white/75">docker-compose.yml</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#00B67A]/20 px-2.5 py-0.5 font-mono text-[11px] text-[#6EE7B7]">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#00B67A]"></span>
                            Ready
                        </span>
                    </div>
                    <pre class="mt-4 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#E0E7FF]"><code>$ git clone zefoton/zefolink
$ cp .env.docker.example .env.docker
$ ./start.sh 9090

# Stack:
- App: Laravel 13 + PHP 8.3
- DB:  PostgreSQL 17
- Web: Nginx + Vite + Tailwind
- Cap: Turnstile Opsional (Admin UI)</code></pre>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 4: Biolink Showcase --}}
<section id="biolink" data-fullpage-section class="border-t border-[var(--zf-divider)] bg-[var(--zf-canvas)] py-24 lg:min-h-[calc(100vh-4rem)] flex items-center">
    <div class="mx-auto w-full max-w-[1200px] px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12">
            <div data-reveal class="lg:col-span-6">
                <p class="zf-eyebrow">Halaman Biolink</p>
                <h2 class="mt-3 font-display text-[28px] font-bold leading-[1.12] tracking-[-0.025em] text-white sm:text-[40px]">
                    Satu tautan untuk seluruh ekosistem profil Anda.
                </h2>
                <p class="mt-4 text-[16px] leading-[1.6] text-[var(--zf-muted)]">
                    Klaim alamat <code class="code">{{ $baseHost }}/@username</code> dan susun daftar tautan, ikon sosial media, serta tema visual dengan editor drag &amp; drop yang responsif.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('bio') }}" class="btn-secondary px-6 py-3">Jelajahi Biolink</a>
                    <a href="{{ route('register') }}" class="btn-primary px-6 py-3">Klaim Username</a>
                </div>
            </div>

            <div data-reveal data-reveal-delay="1" class="lg:col-span-6 flex justify-center">
                <div class="zf-bento-card w-full max-w-sm rounded-[24px] p-8 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full border border-[#3B5BFF]/40 bg-[#3B5BFF]/15 font-display text-2xl font-bold text-white">
                        Z
                    </div>
                    <h3 class="mt-4 font-display text-lg font-bold text-white">Zefoton Technologies</h3>
                    <p class="mt-1 text-xs text-[var(--zf-muted)]">Open-source tools, engineering &amp; digital platforms.</p>
                    <div class="mt-6 space-y-2.5">
                        <div class="rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] px-5 py-3 text-[13px] font-medium text-white">
                            Website Resmi Zefoton
                        </div>
                        <div class="rounded-full border border-[#3B5BFF]/40 bg-[#3B5BFF]/15 px-5 py-3 text-[13px] font-medium text-[#9EB2FF]">
                            Repository Open-Source
                        </div>
                        <div class="rounded-full border border-[var(--zf-border)] bg-[var(--zf-surface)] px-5 py-3 text-[13px] font-medium text-white">
                            Dokumentasi &amp; Panduan
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 5: Donasi Komputasi --}}
<section id="donasi" data-fullpage-section class="border-t border-[var(--zf-divider)] bg-[var(--zf-canvas)] py-20">
    <div class="mx-auto max-w-[1200px] px-6">
        <div data-reveal class="zf-bento-card rounded-[24px] p-8 sm:p-10">
            <div class="grid grid-cols-1 items-center gap-8 md:grid-cols-12">
                <div class="md:col-span-8">
                    <span class="badge badge-success">Dukung Komputasi</span>
                    <h2 class="mt-4 font-display text-[24px] font-bold tracking-[-0.025em] text-white sm:text-[32px]">
                        Bantu jaga layanan ini tetap gratis dan cepat.
                    </h2>
                    <p class="mt-3 max-w-2xl text-[15px] leading-[1.65] text-[var(--zf-muted)]">
                        Platform ini dijalankan tanpa iklan invasif. Donasi sukarela Anda membantu menutup biaya server, database, bandwidth, dan pemeliharaan open-source oleh Zefoton Technologies.
                    </p>
                </div>
                <div class="md:col-span-4 flex flex-col sm:flex-row md:flex-col gap-3 md:items-end">
                    <a href="{{ $donateUrl }}" target="_blank" rel="noopener noreferrer"
                       class="btn-ok px-7 py-3.5 text-center whitespace-nowrap">
                        <x-icon name="heart" class="h-4 w-4" />
                        Donasi Sekarang
                    </a>
                    <a href="{{ route('pricing') }}" class="btn-ghost px-5 py-2 text-xs text-center">
                        Lihat halaman paket &amp; donasi
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 6: FAQ Accordion --}}
<section id="faq" data-fullpage-section class="border-t border-[var(--zf-divider)] bg-[var(--zf-canvas)] py-24" x-data="{ openIdx: 0 }">
    <div class="mx-auto max-w-[1200px] px-6">
        <div data-reveal class="max-w-2xl">
            <p class="zf-eyebrow">Pertanyaan Umum</p>
            <h2 class="mt-3 font-display text-[28px] font-bold leading-[1.12] tracking-[-0.025em] text-white sm:text-[40px]">
                Hal yang sering ditanyakan.
            </h2>
        </div>

        @php
            $faqs = [
                [
                    'q' => 'Apakah mysrc - Zefolink benar-benar gratis dan open-source?',
                    'a' => 'Ya. Platform ini dirilis terbuka oleh Zefoton Technologies. Anda dapat menggunakannya langsung atau men-deploy sendiri di VPS menggunakan Docker dan PostgreSQL.',
                ],
                [
                    'q' => 'Bagaimana cara mengatur tautan GitHub dan Cloudflare Turnstile?',
                    'a' => 'Masuk ke panel Admin lalu buka menu Pengaturan (/admin/settings). Anda dapat mengubah URL repository GitHub serta mengaktifkan atau menonaktifkan Cloudflare Turnstile lengkap dengan Site Key dan Secret Key.',
                ],
                [
                    'q' => 'Apakah data pengunjung aman?',
                    'a' => 'Alamat IP pengunjung dianonimkan sebelum disimpan ke database. Tidak ada pelacak iklan pihak ketiga, dan seluruh font dimuat secara lokal dari server.',
                ],
                [
                    'q' => 'Berapa lama tautan anonim bertahan?',
                    'a' => 'Tautan yang dibuat tanpa login aktif selama '.(\App\Support\SiteSettings::anonymousTtlMonths()).' bulan. Daftar akun gratis untuk membuat tautan permanen dengan proteksi kata sandi dan analitik.',
                ],
            ];
        @endphp

        <div class="mt-10 grid grid-cols-1 gap-5 md:grid-cols-2 items-start">
            @foreach ($faqs as $idx => $faq)
                <div class="zf-bento-card rounded-[20px]">
                    <button type="button" @click="openIdx = openIdx === {{ $idx }} ? -1 : {{ $idx }}"
                            class="relative z-10 flex w-full items-center justify-between gap-4 p-6 text-left">
                        <span class="font-display text-[16px] font-bold text-white">{{ $faq['q'] }}</span>
                        <span class="shrink-0 font-mono text-lg text-[#9EB2FF]" x-text="openIdx === {{ $idx }} ? '-' : '+'"></span>
                    </button>
                    <div x-show="openIdx === {{ $idx }}" x-cloak x-transition.opacity.duration.200ms
                         class="relative z-10 border-t border-[var(--zf-divider)] px-6 pb-6 pt-4 text-[14px] leading-[1.65] text-[var(--zf-muted)]">
                        {{ $faq['a'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Charcoal CTA Band --}}
<section class="border-t border-[var(--zf-divider)] bg-[var(--zf-banner)] py-16">
    <div class="mx-auto flex max-w-[1200px] flex-col items-start justify-between gap-6 px-6 md:flex-row md:items-center">
        <div>
            <h2 class="font-display text-[26px] font-bold tracking-[-0.025em] text-white sm:text-[32px]">
                Siap mengelola tautan dengan lebih rapi?
            </h2>
            <p class="mt-2 text-[15px] text-white/80">
                Buat akun gratis sekarang atau jalankan instance mandiri dari repository GitHub kami.
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="btn-primary px-6 py-3">Mulai Sekarang</a>
            @if ($githubUrl)
                <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="btn-secondary px-6 py-3">GitHub</a>
            @endif
        </div>
    </div>
</section>
@endsection
