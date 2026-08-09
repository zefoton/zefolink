@extends('public._layout', ['title' => 'Harga — BeznLink'])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16">
    <div class="text-center">
        <span class="badge badge-accent">Harga</span>
        <h1 class="mx-auto mt-6 max-w-2xl text-3xl font-medium tracking-tightest text-ink-50 sm:text-4xl">
            Simple, dan <span class="bg-gradient-ice bg-clip-text text-transparent">gratis selamanya</span>.
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-ink-400">
            BeznLink gratis untuk semua orang. Kami hanya menawarkan dua pilihan tambahan:
            donasi untuk mendukung pengembangan, atau self-hosting dengan akses ke source code.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-4 md:grid-cols-3">
        {{-- Paket Gratis --}}
        <div class="organic-card flex flex-col shadow-[inset_0_0_0_1px_rgba(178,213,255,0.35)]">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">Gratis</h2>
                <span class="badge badge-accent">Paket aktif</span>
            </div>
            <p class="mt-2 text-sm text-ink-400">Semua fitur inti BeznLink, tanpa biaya.</p>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-4xl font-medium tracking-tightest text-ink-50">Rp 0</span>
                <span class="text-sm text-ink-400">/ selamanya</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    'Shortlink tanpa batas dengan custom code',
                    'Halaman biolink di '. \App\Support\SiteSettings::baseHost() .'/@username',
                    'Analytics klik: perangkat, browser, OS, negara, referrer',
                    'QR code otomatis untuk setiap link',
                    'Link dengan password & masa kadaluarsa',
                    'Halaman splash sebelum redirect',
                    'Gratis selamanya, tanpa kartu kredit',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ice-300" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ route('register') }}" class="btn-primary w-full">Mulai Gratis Sekarang</a>
            </div>
        </div>

        {{-- Donasi --}}
        <div class="organic-card flex flex-col">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">Donasi</h2>
                <span class="badge">
                    <x-icon name="heart" class="inline h-3 w-3" /> Terima kasih
                </span>
            </div>
            <p class="mt-2 text-sm text-ink-400">Bantu Komputasi dan Pengembangan.</p>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-4xl font-medium tracking-tightest text-ink-50">Berapapun</span>
                <span class="text-sm text-ink-400">/ sekali</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    'Membantu menutup biaya server & komputasi',
                    'Mendukung pengembangan fitur baru',
                    'Membantu aplikasi tetap gratis untuk semua',
                    'Doa & dukungan kamu sangat berarti',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="heart" class="mt-0.5 h-4 w-4 shrink-0 text-iris-200" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="btn-accent w-full">
                    <x-icon name="heart" class="h-4 w-4" /> Donasi Sekarang
                </a>
            </div>
        </div>

        {{-- Self-Hosting & Source Code --}}
        <div class="organic-card flex flex-col shadow-[inset_0_0_0_1px_rgba(178,213,255,0.35)]">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-medium tracking-tightest text-ink-50">Self-Hosting &amp; Source Code</h2>
                <span class="badge badge-accent">Promo</span>
            </div>
            <p class="mt-2 text-sm text-ink-400">
                Deploy di server sendiri dengan setup gratis di VPS, plus akses penuh ke source code.
            </p>
            <div class="mt-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-medium tracking-tightest text-ink-50">Rp 1.499.999</span>
                    <span class="text-sm text-ink-400">/ sekali</span>
                </div>
                <p class="mt-1 text-sm text-ink-500">
                    <s class="text-ink-400">Rp 10.000.000</s>
                    <span class="badge badge-success ml-1">Diskon 85%</span>
                </p>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    'Full source code aplikasi (Laravel + Blade + Tailwind)',
                    'Free setup di VPS kamu — kami bantu instalasi sampai jalan',
                    'Support langsung dengan tim kami',
                    'Panduan & dukungan instalasi self-hosting (Docker)',
                    'Kustomisasi fitur, desain, atau nama brand sendiri',
                    'Kontrol penuh atas data & server kamu',
                    'Domain sendiri bisa langsung dipakai',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ice-300" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 flex-col items-end gap-2">
                <a href="{{ route('selfhost') }}" class="btn-accent w-full text-center">Detail &amp; Info Lisensi</a>
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn-secondary w-full text-center">Hubungi Support</a>
            </div>
        </div>
    </div>

    {{-- Custom domain --}}
    <div class="mx-auto mt-8 max-w-5xl">
        <div class="grid grid-cols-1 items-center gap-6 rounded-card border border-ink-700 bg-ink-800 p-6 shadow-hairline md:grid-cols-2 md:p-8">
            <div>
                <span class="badge badge-accent">Custom Domain</span>
                <h3 class="mt-4 text-heading text-ink-50">Pakai domain sendiri untuk shortlink &amp; biolink</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">
                    Ajukan request, lakukan donasi, lalu verifikasi DNS — domain milikmu langsung aktif.
                    Bisa untuk shortlink ber-brand atau biolink yang tampil di root domain.
                </p>
            </div>
            <div class="flex flex-col gap-2 sm:flex-row md:justify-end">
                <a href="{{ route('domain-requests.create') }}" class="btn-primary">
                    <x-icon name="globe" class="h-4 w-4" /> Ajukan Domain
                </a>
                <a href="{{ route('contact') }}" class="btn-ghost">
                    <x-icon name="mail" class="h-4 w-4" /> Butuh custom domain? Hubungi admin
                </a>
            </div>
        </div>
    </div>

    {{-- Lisensi self-hosting --}}
    <div class="mx-auto mt-8 max-w-3xl rounded-card bg-amber-500/5 p-6 text-sm text-ink-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
        <h3 class="flex items-center gap-2 font-semibold text-amber-300">
            <x-icon name="file-text" class="h-4 w-4" /> Tentang lisensi &amp; kustomisasi
        </h3>
        <p class="mt-2 leading-relaxed">
            Pembeli boleh <strong class="text-ink-50">mengkustomisasi source code penuh</strong> untuk kebutuhan
            perusahaan mereka sendiri — fitur, desain, dan nama brand. Bezn Project
            <strong class="text-ink-50">tetap memegang akses penuh</strong> ke source code aslinya dan
            <strong class="text-ink-50">tidak menutup layanan BeznLink</strong> (bezn.me) — website publik tetap
            berjalan dan dikembangkan. Penjualan bersifat non-eksklusif; source code tidak boleh dijual kembali.
            <a href="{{ route('selfhost') }}" class="text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">Baca detail lengkap</a>.
        </p>
    </div>

    <div class="mt-10 text-center text-sm text-ink-400">
        Butuh bantuan memilih? Kirim email ke
        <a href="mailto:support@beznproject.com" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">support@beznproject.com</a>
        atau
        <a href="mailto:nafiurohman@beznproject.com" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">nafiurohman@beznproject.com</a>.
    </div>
</section>
@endsection
