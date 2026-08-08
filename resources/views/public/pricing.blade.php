@extends('public._layout', ['title' => 'Harga — BeznLink'])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16">
    <div class="text-center">
        <span class="inline-flex items-center rounded-full bg-gray-800/80 px-4 py-1.5 text-sm font-semibold text-morph-300 border border-morph-700/50">
            Harga
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-4xl">
            Simple, dan <span class="text-gradient-morph">gratis selamanya</span>.
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm text-gray-400">
            BeznLink gratis untuk semua orang. Kami hanya menawarkan dua pilihan tambahan:
            donasi untuk mendukung pengembangan, atau self-hosting dengan akses ke source code.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
        {{-- Paket Gratis --}}
        <div class="organic-card flex flex-col ring-2 ring-nature-500 shadow-nature-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-nature-700 dark:text-bio-100">Gratis</h2>
                <span class="badge bg-nature-100 text-nature-700 dark:bg-nature-900/40 dark:text-nature-300">Paket aktif</span>
            </div>
            <p class="mt-2 text-sm text-gray-400">Semua fitur inti BeznLink, tanpa biaya.</p>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-4xl font-extrabold">Rp 0</span>
                <span class="text-sm text-gray-400">/ selamanya</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-gray-300">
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
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-nature-500" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ route('register') }}" class="btn-nature w-full">Mulai Gratis Sekarang</a>
            </div>
        </div>

        {{-- Donasi --}}
        <div class="organic-card flex flex-col ring-2 ring-accent-400/70 shadow-morph-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-accent-400">Donasi</h2>
                <span class="badge bg-accent-100 text-accent-700 dark:bg-accent-900/40 dark:text-accent-300">
                    <x-icon name="heart" class="inline h-3 w-3" /> Terima kasih
                </span>
            </div>
            <p class="mt-2 text-sm text-gray-400">Bantu Komputasi dan Pengembangan.</p>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-4xl font-extrabold">Berapapun</span>
                <span class="text-sm text-gray-400">/ sekali</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-gray-300">
                @foreach ([
                    'Membantu menutup biaya server & komputasi',
                    'Mendukung pengembangan fitur baru',
                    'Membantu aplikasi tetap gratis untuk semua',
                    'Doa & dukungan kamu sangat berarti',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="heart" class="mt-0.5 h-4 w-4 shrink-0 text-accent-500" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="btn-morph w-full">
                    <x-icon name="heart" class="h-4 w-4" /> Donasi Sekarang
                </a>
            </div>
        </div>

        {{-- Self-Hosting & Source Code --}}
        <div class="organic-card flex flex-col ring-2 ring-morph-500 shadow-morph-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-morph-400">Self-Hosting &amp; Source Code</h2>
                <span class="badge bg-morph-100 text-morph-700 dark:bg-morph-900/40 dark:text-morph-300">Promo</span>
            </div>
            <p class="mt-2 text-sm text-gray-400">
                Deploy di server sendiri dengan setup gratis di VPS, plus akses penuh ke source code.
            </p>
            <div class="mt-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold">Rp 1.499.999</span>
                    <span class="text-sm text-gray-400">/ sekali</span>
                </div>
                <p class="mt-1 text-sm text-gray-500">
                    <s class="text-gray-400">Rp 10.000.000</s>
                    <span class="badge ml-1 bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">Diskon 85%</span>
                </p>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-gray-300">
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
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-morph-400" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 flex-col items-end gap-2">
                <a href="{{ route('selfhost') }}" class="btn-morph w-full text-center ring-2 ring-morph-400 shadow-morph-lg">Detail &amp; Info Lisensi</a>
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn-secondary w-full text-center">Hubungi Support</a>
            </div>
        </div>
    </div>

    {{-- Lisensi self-hosting --}}
    <div class="mx-auto mt-8 max-w-3xl rounded-2xl border border-amber-500/50 bg-amber-900/10 p-6 text-sm text-gray-300">
        <h3 class="flex items-center gap-2 font-semibold text-amber-300">
            <x-icon name="file-text" class="h-4 w-4" /> Tentang lisensi &amp; kustomisasi
        </h3>
        <p class="mt-2 leading-relaxed">
            Pembeli boleh <strong class="text-gray-200">mengkustomisasi source code penuh</strong> untuk kebutuhan
            perusahaan mereka sendiri — fitur, desain, dan nama brand. Bezn Project
            <strong class="text-gray-200">tetap memegang akses penuh</strong> ke source code aslinya dan
            <strong class="text-gray-200">tidak menutup layanan BeznLink</strong> (bezn.me) — website publik tetap
            berjalan dan dikembangkan. Penjualan bersifat non-eksklusif; source code tidak boleh dijual kembali.
            <a href="{{ route('selfhost') }}" class="text-morph-400 hover:text-morph-300 underline underline-offset-4 transition-colors">Baca detail lengkap</a>.
        </p>
    </div>

    <div class="mt-10 text-center text-sm text-gray-400">
        Butuh bantuan memilih? Kirim email ke
        <a href="mailto:support@beznproject.com" class="font-medium text-morph-400 hover:text-morph-300 underline underline-offset-4">support@beznproject.com</a>
        atau
        <a href="mailto:nafiurohman@beznproject.com" class="font-medium text-morph-400 hover:text-morph-300 underline underline-offset-4">nafiurohman@beznproject.com</a>.
    </div>
</section>
@endsection
