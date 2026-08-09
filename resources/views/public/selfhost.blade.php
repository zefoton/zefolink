@extends('public._layout', ['title' => 'Self-Hosting & Source Code — BeznLink'])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-16">
    <div class="text-center">
        <a href="{{ route('pricing') }}" class="inline-flex items-center gap-1.5 text-sm text-ink-400 transition-colors duration-fast hover:text-ink-200">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Harga
        </a>
        <span class="badge badge-accent mt-4">Self-Hosting &amp; Source Code</span>
        <h1 class="mx-auto mt-6 max-w-3xl text-3xl font-medium tracking-tightest text-ink-50 sm:text-4xl">
            Punya server sendiri? <span class="bg-gradient-ice bg-clip-text text-transparent">Bawa semua fitur ke infrastruktur kamu.</span>
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-ink-400">
            Dapatkan full source code aplikasi BeznLink, setup gratis di VPS, dan kebebasan
            penuh untuk mengkustomisasi sesuai kebutuhan perusahaan kamu.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-4 lg:grid-cols-5">
        {{-- Ringkasan harga --}}
        <div class="organic-card flex flex-col shadow-[inset_0_0_0_1px_rgba(178,213,255,0.35)] lg:col-span-2">
            <h2 class="text-xl font-medium tracking-tightest text-ink-50">Sekali bayar</h2>
            <div class="mt-4 flex items-baseline gap-2">
                <span class="text-4xl font-medium tracking-tightest text-ink-50">Rp 1.499.999</span>
                <span class="text-sm text-ink-400">/ sekali</span>
            </div>
            <p class="mt-1 text-sm text-ink-500">
                <s class="text-ink-400">Rp 10.000.000</s>
                <span class="badge badge-success ml-1">Diskon 85%</span>
            </p>
            <ul class="mt-6 space-y-3 text-sm text-ink-200">
                @foreach ([
                    'Full source code aplikasi (Laravel + Blade + Tailwind + Docker)',
                    'Free setup di VPS kamu — sampai jalan, gratis',
                    'Support langsung dengan tim kami',
                    'Kustomisasi fitur, desain, dan nama brand sendiri',
                    'Kontrol penuh atas data & server kamu',
                    'Panduan instalasi & dokumentasi teknis',
                ] as $item)
                    <li class="flex items-start gap-2">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ice-300" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
            <div class="mt-8 flex flex-1 flex-col items-end justify-end gap-2">
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn-accent w-full text-center">Hubungi Support</a>
                <p class="text-center text-xs text-ink-500">support@beznproject.com · nafiurohman@beznproject.com</p>
            </div>
        </div>

        {{-- Detail & disclaimer --}}
        <div class="space-y-4 lg:col-span-3">
            <div class="organic-card">
                <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                    <x-icon name="box" class="h-5 w-5 text-ice-300" /> Apa yang kamu dapatkan
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-ink-200">
                    @foreach ([
                        ['Kode sumber lengkap', 'Seluruh kode aplikasi (backend Laravel, frontend Blade + Tailwind, konfigurasi Docker) dikirim setelah pembayaran.'],
                        ['Setup VPS gratis', 'Tim kami membantu instalasi di server kamu — dari Docker sampai live — tanpa biaya tambahan.'],
                        ['Brand & fitur sendiri', 'Ganti nama, logo, warna, halaman, sampai menambah/mengurangi fitur sesuai kebutuhan perusahaan kamu.'],
                        ['Data & server di tangan kamu', 'Tidak ada ketergantungan ke server kami — semua data tersimpan di infrastruktur kamu sendiri.'],
                    ] as [$t, $d])
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                                <x-icon name="check" class="h-4 w-4" />
                            </span>
                            <span><strong class="block text-ink-50">{{ $t }}</strong>{{ $d }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="organic-card shadow-[inset_0_0_0_1px_rgba(245,158,11,0.35)]">
                <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-amber-300">
                    <x-icon name="file-text" class="h-5 w-5" /> Lisensi &amp; Ketentuan
                </h2>
                <ul class="mt-4 space-y-3 text-sm text-ink-200">
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-amber-500/12 text-amber-300">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-ink-50">Kustomisasi penuh untuk perusahaan kamu</strong>
                            Kamu bebas mengubah fitur, desain, dan nama brand di source code yang kamu terima.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-amber-500/12 text-amber-300">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-ink-50">bezn.me tetap berjalan</strong>
                            Bezn Project <strong>tidak menutup</strong> layanan BeznLink publik. Website dan layanan tetap
                            hidup dan dikembangkan seperti biasa.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-amber-500/12 text-amber-300">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-ink-50">Akses Bezn Project ke kode tetap dipertahankan</strong>
                            Penjualan bersifat <strong>non-eksklusif</strong>: Bezn Project tetap memegang kode sumber
                            aslinya dan bebas mengembangkannya, dan kode yang sama tetap tersedia untuk pelanggan
                            self-hosting lain.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-amber-500/12 text-amber-300">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <span><strong class="block text-ink-50">Tidak boleh dijual kembali</strong>
                            Source code tidak boleh didistribusikan atau dijual ulang sebagai produk kompetitor
                            (termasuk versi yang sudah kamu kustomisasi).</span>
                    </li>
                </ul>
            </div>

            <div class="organic-card">
                <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                    <x-icon name="send" class="h-5 w-5 text-ice-300" /> Bagaimana prosesnya
                </h2>
                <ol class="mt-4 space-y-3 text-sm text-ink-200">
                    @foreach ([
                        ['Hubungi kami', 'Email ke support@beznproject.com / nafiurohman@beznproject.com dengan kebutuhan kamu.'],
                        ['Konfirmasi & invoice', 'Kami kirim rincian harga dan invoice. Pembayaran diterima via transfer bank.'],
                        ['Delivery source code', 'Setelah pembayaran, full source code dikirim (zip / repository pribadi).'],
                        ['Setup VPS gratis', 'Kami bantu instalasi di server kamu sampai aplikasi live (gratis).'],
                        ['Support langsung', 'Konsultasi & bantuan dalam masa support yang disepakati.'],
                    ] as $i => [$t, $d])
                        <li class="flex gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300/12 text-sm font-medium text-ice-300">{{ $i + 1 }}</span>
                            <span><strong class="block text-ink-50">{{ $t }}</strong>{{ $d }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-card bg-gradient-ice p-8 text-center">
                <h2 class="text-xl font-medium tracking-tightest text-ink-950">Siap self-hosting?</h2>
                <p class="mt-1 text-sm text-ink-800">Diskusikan kebutuhan kamu dengan tim kami — tanpa komitmen.</p>
                <div class="mt-4 flex flex-wrap justify-center gap-3">
                    <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn rounded-xl bg-ink-950 px-5 py-2.5 text-ink-50 hover:bg-black">Hubungi Support</a>
                    <a href="{{ route('selfhost.docs') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Dokumentasi Teknis</a>
                    <a href="{{ route('pricing') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Kembali ke Harga</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
