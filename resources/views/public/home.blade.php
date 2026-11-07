@extends('public._layout', [
    'title' => 'mysrc.me — Shortlink & Biolink Minimalis',
    'description' => 'Perpendek URL, buat halaman biolink di /@username, dan pantau setiap klik: perangkat, browser, OS, dan referrer. mysrc.me dari Bezn Project.',
])

@push('head')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'WebApplication',
    'name' => 'mysrc.me',
    'url' => rtrim(\App\Support\SiteSettings::baseUrl(), '/').'/',
    'applicationCategory' => 'BusinessApplication',
    'operatingSystem' => 'Web',
    'inLanguage' => 'id-ID',
    'publisher' => ['@id' => 'https://beznproject.com/#organization'],
    'featureList' => [
        'Pemendek URL dengan kode kustom',
        'Proteksi kata sandi per tautan',
        'Tanggal kadaluarsa per tautan',
        'QR code otomatis untuk setiap tautan',
        'Analitik klik: perangkat, browser, sistem operasi, dan referrer',
        'Halaman biolink di /@username dengan tema dan pilihan font',
    ],
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}
</script>
@endpush

@section('content')
{{-- Hero --}}
<section class="mx-auto max-w-4xl px-4 pt-16 pb-20 text-center sm:pt-24 sm:pb-24">
    <h1 class="mx-auto max-w-2xl text-4xl font-semibold tracking-tight text-ink-50 sm:text-6xl">
        One short link,<br>
        infinite possibilities.
    </h1>

    <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-ink-400">
        {{ $siteName }} memendekkan tautan, membuka halaman biolink, dan melacak setiap klik secara akurat — gratis dan tanpa iklan mengganggu.
    </p>

    {{-- Inline Shortener Box --}}
    <div class="mx-auto mt-10 max-w-2xl text-left">
        <form method="POST" action="{{ route('shorten.store') }}"
              x-data="codeChecker(@js(route('shorten.check')), {{ $errors->has('short_code') ? 'true' : 'false' }}, @js(old('short_code')))"
              @submit="if (! canSubmit()) $event.preventDefault()"
              class="rounded-xl border border-ink-800 bg-ink-900/90 p-5">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row">
                <input type="url" name="original_url" value="{{ old('original_url') }}" required
                       placeholder="Tempel tautan panjang di sini..."
                       class="input flex-1 font-mono text-sm">
                <button type="submit" class="btn-primary whitespace-nowrap px-5 py-2.5">
                    Perpendek
                </button>
            </div>
            <x-input-error :messages="$errors->get('original_url')" class="mt-2" />

            <div class="mt-3.5">
                <button type="button" @click="open = !open" class="text-xs font-medium text-ink-400 transition-colors duration-fast hover:text-ink-100">
                    <span x-show="!open">+ Kustom slug (opsional)</span>
                    <span x-show="open" x-cloak>&minus; Tutup kustom slug</span>
                </button>
                <div x-show="open" x-cloak class="mt-2.5">
                    <div class="flex items-stretch">
                        <span class="inline-flex items-center rounded-l-lg border border-r-0 border-ink-700 bg-ink-800 px-3 font-mono text-xs text-ink-400">
                            {{ \App\Support\SiteSettings::baseHost() }}/
                        </span>
                        <input type="text" name="short_code" x-model="code" @input.debounce.400ms="check()"
                               placeholder="nama-tautan" class="input rounded-l-none font-mono text-xs">
                    </div>
                    <p class="mt-1.5 text-xs" x-show="status" x-cloak>
                        <span x-show="status === 'checking'" class="text-ink-400">Mengecek ketersediaan...</span>
                        <span x-show="status === 'available'" class="font-medium text-emerald-400">Tersedia — kode ini bisa dipakai.</span>
                        <span x-show="status === 'unavailable'" class="text-red-400" x-text="message"></span>
                    </p>
                    <p class="mt-1.5 text-xs text-ink-400" x-show="suggestions.length" x-cloak>
                        Saran:
                        <template x-for="s in suggestions" :key="s">
                            <button type="button" @click="code = s; check()"
                                    class="ml-1 rounded border border-ink-700 bg-ink-800 px-1.5 py-0.5 font-mono text-xs text-ice-300 hover:bg-ink-700"
                                    x-text="s"></button>
                        </template>
                    </p>
                </div>
                <x-input-error :messages="$errors->get('short_code')" class="mt-1" />
            </div>

            <div class="mt-3">
                <x-turnstile />
                <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
            </div>

            <p class="mt-3.5 text-xs leading-relaxed text-ink-400">
                @auth
                    Anda telah masuk — tautan otomatis tersimpan permanen di dashboard Anda.
                @else
                    Tautan anonim aktif selama {{ \App\Support\SiteSettings::anonymousTtlMonths() }} bulan.
                    <a href="{{ route('register') }}" class="font-medium text-ink-200 underline underline-offset-4 hover:text-white">Daftar gratis</a> untuk perlindungan password, masa kadaluarsa, dan analitik lengkap.
                @endauth
            </p>
        </form>
    </div>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('register') }}" class="btn-primary">Mulai Sekarang</a>
        <a href="{{ route('pricing') }}" class="btn-ghost">Pilihan Harga</a>
        <a href="{{ route('docs') }}" class="btn-ghost">Dokumentasi API</a>
    </div>
</section>

{{-- Composed Feature 1: Link Management & Control --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
                    Kendali penuh atas setiap tautan yang Anda bagikan
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-400">
                    Bukan sekadar pemendek biasa. Setiap tautan dapat diproteksi sandi, diatur tanggal kadaluarsanya, serta diperbarui tujuan aslinya kapan saja tanpa perlu mengganti tautan yang sudah tersebar.
                </p>
                <div class="mt-6 space-y-3 text-sm text-ink-300">
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Kustom slug ramah baca dan mudah diingat pengunjung.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Proteksi kata sandi untuk konten privat atau internal tim.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>QR Code beresolusi tinggi siap unduh untuk media cetak.</span>
                    </div>
                </div>
            </div>

            {{-- Live Interface Demonstration --}}
            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <div class="flex items-center justify-between border-b border-ink-800 pb-3">
                    <div class="flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span class="font-mono text-xs text-ink-300">{{ \App\Support\SiteSettings::baseHost() }}/promo-id</span>
                    </div>
                    <span class="rounded bg-ink-800 px-2 py-0.5 text-xs text-ink-400">Aktif</span>
                </div>
                <div class="mt-4 space-y-3 font-mono text-xs">
                    <div class="flex items-center justify-between text-ink-400">
                        <span>Target:</span>
                        <span class="truncate text-ink-200">https://beznproject.com/campaign</span>
                    </div>
                    <div class="flex items-center justify-between text-ink-400">
                        <span>Proteksi Sandi:</span>
                        <span class="text-emerald-400">Aktif (••••••••)</span>
                    </div>
                    <div class="flex items-center justify-between text-ink-400">
                        <span>Status Kadaluarsa:</span>
                        <span class="text-ink-200">31 Des 2026</span>
                    </div>
                    <div class="flex items-center justify-between text-ink-400">
                        <span>Total Kunjungan:</span>
                        <span class="text-ink-50 font-semibold">1,420 Klik</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Composed Feature 2: In-Depth Analytics Demonstration --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            {{-- Analytics Demonstration --}}
            <div class="order-2 lg:order-1 rounded-xl border border-ink-800 bg-ink-900 p-6">
                <div class="flex items-center justify-between border-b border-ink-800 pb-3">
                    <span class="text-xs font-medium text-ink-400">Metrik Pengunjung (14 Hari)</span>
                    <span class="font-mono text-xs text-emerald-400">+18.4% vs periode lalu</span>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-4">
                    <div class="border-r border-ink-800/80 pr-4">
                        <p class="text-xs text-ink-400">Total Kunjungan</p>
                        <p class="mt-1 font-mono text-2xl font-semibold text-ink-50">8,940</p>
                    </div>
                    <div class="pl-2">
                        <p class="text-xs text-ink-400">Negara Teratas</p>
                        <p class="mt-1 font-mono text-2xl font-semibold text-ink-50">Indonesia</p>
                    </div>
                </div>
                <div class="mt-6 border-t border-ink-800 pt-4">
                    <div class="space-y-2 text-xs">
                        <div class="flex justify-between text-ink-300">
                            <span>Mobile (Android / iOS)</span>
                            <span class="font-mono text-ink-100">68%</span>
                        </div>
                        <div class="h-1.5 w-full rounded bg-ink-800">
                            <div class="h-1.5 rounded bg-ice-300" style="width: 68%"></div>
                        </div>
                    </div>
                    <div class="mt-4 space-y-2 text-xs">
                        <div class="flex justify-between text-ink-300">
                            <span>Desktop (Chrome / Safari)</span>
                            <span class="font-mono text-ink-100">32%</span>
                        </div>
                        <div class="h-1.5 w-full rounded bg-ink-800">
                            <div class="h-1.5 rounded bg-ink-500" style="width: 32%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <h2 class="text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
                    Analisis mendalam tanpa mengorbankan privasi pengunjung
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-400">
                    Pelajari dari mana audiens Anda berasal dan perangkat apa yang mereka gunakan. Seluruh data IP secara otomatis dianonimkan sebelum disimpan di server kami demi menjaga privasi pengunjung.
                </p>
                <div class="mt-6 space-y-3 text-sm text-ink-300">
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Pelacakan platform: Perangkat, browser, dan sistem operasi.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Analisis sumber rujukan (Referrer): Instagram, Twitter/X, TikTok, WhatsApp.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Ekspor laporan lengkap ke format CSV kapan saja.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Composed Feature 3: Biolink Showcase --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
                    Satu tautan biolink untuk seluruh profil dan karya Anda
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-400">
                    Dapatkan halaman bio di <code class="font-mono text-xs text-ink-200">{{ \App\Support\SiteSettings::baseHost() }}/@username</code>. Susun tombol tautan, ikon sosial media, dan informasi kontak dengan editor drag &amp; drop yang responsif.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('bio') }}" class="btn-secondary text-xs">Pelajari Fitur Bio &rarr;</a>
                    <a href="{{ route('register') }}" class="btn-primary text-xs">Klaim Username Anda</a>
                </div>
            </div>

            {{-- Biolink Visual Preview --}}
            <div class="mx-auto w-full max-w-sm rounded-2xl border border-ink-800 bg-ink-900 p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full border border-ink-700 bg-ink-800 flex items-center justify-center text-lg font-semibold text-ink-200">
                    B
                </div>
                <h3 class="mt-3 text-base font-semibold text-ink-50">Bezn Project</h3>
                <p class="mt-1 text-xs text-ink-400">Software development, tools &amp; digital platform.</p>

                <div class="mt-5 space-y-2.5">
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/70 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Kunjungi Website Resmi
                    </div>
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/70 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Daftar Layanan &amp; Portofolio
                    </div>
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/70 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Hubungi via WhatsApp
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Pricing Section --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-4xl px-4 sm:px-6 text-center">
        <h2 class="text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
            Sederhana dan transparan
        </h2>
        <p class="mx-auto mt-2 max-w-md text-sm text-ink-400">
            Semua fitur inti dapat digunakan gratis. Dukung kami secara sukarela jika platform ini bermanfaat bagi Anda.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 text-left">
            {{-- Free Tier --}}
            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <p class="text-sm font-semibold text-ink-50">Gratis Selamanya</p>
                <p class="mt-1 text-xs text-ink-400">Semua fitur inti untuk individu dan kreator.</p>
                <p class="mt-5 font-mono text-3xl font-semibold text-ink-50">Rp 0</p>

                <ul class="mt-6 space-y-2.5 text-xs text-ink-300">
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Tautan pendek tanpa batasan jumlah
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Profil biolink di /@username
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Analitik klik &amp; referrer lengkap
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Unduh QR Code instan
                    </li>
                </ul>

                <a href="{{ route('register') }}" class="btn-primary mt-8 w-full">Daftar Sekarang</a>
            </div>

            {{-- Donation Tier --}}
            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <p class="text-sm font-semibold text-ink-50">Donasi Sukarela</p>
                <p class="mt-1 text-xs text-ink-400">Bantu biaya server &amp; kelangsungan pengembangan.</p>
                <p class="mt-5 font-mono text-3xl font-semibold text-ink-50">Bebas</p>

                <ul class="mt-6 space-y-2.5 text-xs text-ink-300">
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Semua manfaat akun gratis
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Mendukung server beroperasi cepat
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Ucapan terima kasih dari tim pengembang
                    </li>
                    <li class="flex items-center gap-2">
                        <x-icon name="check" class="h-3.5 w-3.5 text-emerald-400" /> Akses langsung ke support komunitas
                    </li>
                </ul>

                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary mt-8 w-full">
                    Kirim Donasi via Saweria/Teer
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Direct CTA --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <div class="flex flex-col items-center justify-between gap-6 rounded-xl border border-ink-800 bg-ink-900 p-8 sm:flex-row">
            <div>
                <h2 class="text-xl font-semibold text-ink-50">Mulai perpendek tautan pertama Anda</h2>
                <p class="mt-1 text-xs text-ink-400">Daftar gratis dalam waktu kurang dari satu menit.</p>
            </div>
            <a href="{{ route('register') }}" class="btn-primary shrink-0 px-6 py-2.5">Daftar Akun Gratis</a>
        </div>
    </div>
</section>
@endsection
