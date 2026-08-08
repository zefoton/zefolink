@extends('public._layout', ['title' => 'Self-Hosting & Source Code — BeznLink'])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-16">
    <div class="text-center">
        <a href="{{ route('pricing') }}" class="inline-flex items-center gap-1.5 text-sm text-morph-400 hover:text-morph-300 transition-colors">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Harga
        </a>
        <span class="mt-4 inline-flex items-center rounded-full bg-gray-800/80 px-4 py-1.5 text-sm font-semibold text-morph-300 border border-morph-700/50">
            Self-Hosting &amp; Source Code
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-4xl">
            Punya server sendiri? <span class="text-gradient-morph">Bawa semua fitur ke infrastruktur kamu.</span>
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm text-gray-400">
            Dapatkan full source code aplikasi BeznLink, setup gratis di VPS, dan kebebasan
            penuh untuk mengkustomisasi sesuai kebutuhan perusahaan kamu.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-6 lg:grid-cols-5">
        {{-- Ringkasan harga --}}
        <div class="organic-card flex flex-col ring-2 ring-morph-500 shadow-morph-lg lg:col-span-2">
            <h2 class="text-xl font-bold text-morph-400">Sekali bayar</h2>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-4xl font-extrabold">Rp 1.499.999</span>
                <span class="text-sm text-gray-400">/ sekali</span>
            </div>
            <p class="mt-1 text-sm text-gray-500">
                <s class="text-gray-400">Rp 10.000.000</s>
                <span class="badge ml-1 bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">Diskon 85%</span>
            </p>
            <ul class="mt-6 space-y-3 text-sm text-gray-300">
                @foreach ([
                    'Full source code aplikasi (Laravel + Blade + Tailwind + Docker)',
                    'Free setup di VPS kamu — sampai jalan, gratis',
                    'Support langsung dengan tim kami',
                    'Kustomisasi fitur, desain, dan nama brand sendiri',
                    'Kontrol penuh atas data & server kamu',
                    'Panduan instalasi & dokumentasi teknis',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-morph-400" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
            <div class="mt-8 flex flex-1 flex-col items-end justify-end gap-2">
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn-morph w-full text-center ring-2 ring-morph-400 shadow-morph-lg">Hubungi Support</a>
                <p class="text-center text-xs text-gray-500">support@beznproject.com · nafiurohman@beznproject.com</p>
            </div>
        </div>

        {{-- Detail & disclaimer --}}
        <div class="space-y-6 lg:col-span-3">
            <div class="organic-card">
                <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                    <x-icon name="box" class="h-5 w-5 text-morph-400" /> Apa yang kamu dapatkan
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-300">
                    @foreach ([
                        ['Kode sumber lengkap', 'Seluruh kode aplikasi (backend Laravel, frontend Blade + Tailwind, konfigurasi Docker) dikirim setelah pembayaran.'],
                        ['Setup VPS gratis', 'Tim kami membantu instalasi di server kamu — dari Docker sampai live — tanpa biaya tambahan.'],
                        ['Brand & fitur sendiri', 'Ganti nama, logo, warna, halaman, sampai menambah/mengurangi fitur sesuai kebutuhan perusahaan kamu.'],
                        ['Data & server di tangan kamu', 'Tidak ada ketergantungan ke server kami — semua data tersimpan di infrastruktur kamu sendiri.'],
                    ] as [$t, $d])
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-morph-500/15 text-morph-400">
                                <x-icon name="check" class="h-4 w-4" />
                            </span>
                            <span><strong class="block text-gray-200">{{ $t }}</strong>{{ $d }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="organic-card ring-2 ring-amber-500/60">
                <h2 class="flex items-center gap-2 text-lg font-bold text-amber-300">
                    <x-icon name="file-text" class="h-5 w-5" /> Lisensi &amp; Ketentuan
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-gray-300">
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-gray-200">Kustomisasi penuh untuk perusahaan kamu</strong>
                            Kamu bebas mengubah fitur, desain, dan nama brand di source code yang kamu terima.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-gray-200">bezn.me tetap berjalan</strong>
                            Bezn Project <strong>tidak menutup</strong> layanan BeznLink publik. Website dan layanan tetap
                            hidup dan dikembangkan seperti biasa.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-gray-200">Akses Bezn Project ke kode tetap dipertahankan</strong>
                            Penjualan bersifat <strong>non-eksklusif</strong>: Bezn Project tetap memegang kode sumber
                            aslinya dan bebas mengembangkannya, dan kode yang sama tetap tersedia untuk pelanggan
                            self-hosting lain.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-500/15 text-amber-400">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-gray-200">Tidak boleh dijual kembali</strong>
                            Source code tidak boleh didistribusikan atau dijual ulang sebagai produk kompetitor
                            (termasuk versi yang sudah kamu kustomisasi).</span>
                    </li>
                </ul>
            </div>

            <div class="organic-card">
                <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                    <x-icon name="send" class="h-5 w-5 text-morph-400" /> Bagaimana prosesnya
                </h2>
                <ol class="mt-4 space-y-3 text-sm text-gray-300">
                    @foreach ([
                        ['Hubungi kami', 'Email ke support@beznproject.com / nafiurohman@beznproject.com dengan kebutuhan kamu.'],
                        ['Konfirmasi & invoice', 'Kami kirim rincian harga dan invoice. Pembayaran diterima via transfer bank.'],
                        ['Delivery source code', 'Setelah pembayaran, full source code dikirim (zip / repository pribadi).'],
                        ['Setup VPS gratis', 'Kami bantu instalasi di server kamu sampai aplikasi live (gratis).'],
                        ['Support langsung', 'Konsultasi & bantuan dalam masa support yang disepakati.'],
                    ] as $i => [$t, $d])
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-morph-500/15 text-sm font-bold text-morph-400">{{ $i + 1 }}</span>
                            <span><strong class="block text-gray-200">{{ $t }}</strong>{{ $d }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-2xl bg-gradient-to-br from-morph-600 to-brand-600 p-8 text-center text-white shadow-morph-lg">
                <h2 class="text-xl font-bold">Siap self-hosting?</h2>
                <p class="mt-1 text-sm text-white/80">Diskusikan kebutuhan kamu dengan tim kami — tanpa komitmen.</p>
                <div class="mt-4 flex flex-wrap justify-center gap-3">
                    <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="rounded-xl bg-white px-5 py-2.5 font-semibold text-morph-700 hover:bg-white/90 transition-colors">Hubungi Support</a>
                    <a href="{{ route('selfhost.docs') }}" class="rounded-xl border border-white/40 px-5 py-2.5 font-semibold hover:bg-white/10 transition-colors">Dokumentasi Teknis</a>
                    <a href="{{ route('pricing') }}" class="rounded-xl border border-white/40 px-5 py-2.5 font-semibold hover:bg-white/10 transition-colors">Kembali ke Harga</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
