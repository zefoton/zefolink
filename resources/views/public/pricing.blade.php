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
            BeznLink gratis untuk semua orang. Kami hanya menawarkan satu pilihan tambahan:
            self-hosting atau akses ke source code, yang didiskusikan langsung dengan tim kami.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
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

        {{-- Self-Hosting & Source Code --}}
        <div class="organic-card flex flex-col ring-2 ring-morph-500 shadow-morph-lg">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-bold text-morph-400">Self-Hosting &amp; Source Code</h2>
                <span class="badge bg-morph-100 text-morph-700 dark:bg-morph-900/40 dark:text-morph-300">Kustomisasi</span>
            </div>
            <p class="mt-2 text-sm text-gray-400">
                Butuh deploy di server sendiri, akses penuh ke source code, atau kustomisasi khusus?
                Diskusikan kebutuhan kamu langsung dengan tim kami.
            </p>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-4xl font-extrabold">Custom</span>
                <span class="text-sm text-gray-400">— dihitung berdasarkan kebutuhan</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-gray-300">
                @foreach ([
                    'Full source code aplikasi (Laravel + Blade + Tailwind)',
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

            <div class="mt-8 flex flex-1 items-end">
                <a href="mailto:support@beznproject.com" class="btn-morph w-full text-center ring-2 ring-morph-400 shadow-morph-lg">Hubungi Support</a>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center text-sm text-gray-400">
        Butuh bantuan memilih? Kirim email ke
        <a href="mailto:support@beznproject.com" class="font-medium text-morph-400 hover:text-morph-300 underline underline-offset-4">support@beznproject.com</a>
        atau
        <a href="mailto:nafiurohman@beznproject.com" class="font-medium text-morph-400 hover:text-morph-300 underline underline-offset-4">nafiurohman@beznproject.com</a>.
    </div>
</section>
@endsection
