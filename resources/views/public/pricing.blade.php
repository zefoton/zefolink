@extends('public._layout', [
    'title' => 'Harga & Donasi - mysrc - Zefolink',
    'description' => 'Fitur inti mysrc - Zefolink gratis selamanya. Dukung biaya komputasi dan pengembangan open-source melalui donasi sukarela di zefoton.com/donate-id.',
])

@section('content')
<section class="mx-auto max-w-[1200px] px-6 py-16 sm:py-24">
    <div class="text-center">
        <p class="zf-eyebrow">Transparan &amp; Gratis</p>
        <h1 class="mx-auto mt-3 max-w-2xl font-display text-[32px] font-bold tracking-[-0.03em] text-white sm:text-[46px]">
            Gratis selamanya untuk semua.
        </h1>
        <p class="mx-auto mt-3 max-w-xl text-[15px] leading-[1.6] text-[var(--zf-muted)]">
            Semua fitur inti {{ $siteName }} bebas digunakan tanpa batasan. Jika layanan ini bermanfaat, Anda dapat membantu biaya komputasi melalui donasi sukarela.
        </p>
    </div>

    <div class="mx-auto mt-12 grid max-w-4xl grid-cols-1 gap-6 md:grid-cols-2">
        {{-- Paket Gratis --}}
        <div class="zf-bento-card flex flex-col rounded-[24px] p-7 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-white">Gratis</h2>
                <span class="badge badge-accent">Paket Utama</span>
            </div>
            <p class="mt-2 text-xs text-[var(--zf-muted)]">Seluruh fitur inti tanpa biaya langganan.</p>
            <div class="mt-6 flex items-baseline gap-1.5">
                <span class="font-mono text-3xl font-semibold text-white tabular-nums">Rp 0</span>
                <span class="text-xs text-[var(--zf-dim)]">/ selamanya</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-[var(--zf-muted)]">
                @foreach ([
                    'Shortlink tanpa batas dengan slug kustom',
                    'Halaman biolink di '.\App\Support\SiteSettings::baseHost().'/@username',
                    'Analitik klik: perangkat, browser, OS, referrer',
                    'QR code otomatis untuk setiap tautan',
                    'Proteksi kata sandi & tanggal kadaluarsa',
                    'Open-source & siap self-host via Docker',
                ] as $item)
                    <li class="flex items-start gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-[#00B67A]" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ route('register') }}" class="btn-primary w-full py-3">Mulai Gratis Sekarang</a>
            </div>
        </div>

        {{-- Donasi Sukarela --}}
        <div class="zf-bento-card flex flex-col rounded-[24px] p-7 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-display text-lg font-bold text-white">Donasi Sukarela</h2>
                <span class="badge badge-success">Komputasi</span>
            </div>
            <p class="mt-2 text-xs text-[var(--zf-muted)]">Bantu biaya server, database, dan pengembangan.</p>
            <div class="mt-6 flex items-baseline gap-1.5">
                <span class="font-mono text-3xl font-semibold text-white">Bebas</span>
                <span class="text-xs text-[var(--zf-dim)]">/ sukarela</span>
            </div>

            <ul class="mt-6 space-y-3 text-sm text-[var(--zf-muted)]">
                @foreach ([
                    'Menutup biaya komputasi server & database PostgreSQL',
                    'Menjaga layanan tetap cepat dan bebas iklan',
                    'Mendukung pemeliharaan & fitur open-source baru',
                    'Berlaku untuk seluruh komunitas pengguna',
                ] as $item)
                    <li class="flex items-start gap-2.5">
                        <x-icon name="heart" class="mt-0.5 h-4 w-4 shrink-0 text-[#00B67A]" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="https://zefoton.com/donate-id" target="_blank" rel="noopener noreferrer" class="btn-ok w-full py-3 text-center">
                    <x-icon name="heart" class="h-4 w-4" /> Donasi Sekarang
                </a>
            </div>
        </div>
    </div>

    <div class="mt-12 text-center text-xs text-[var(--zf-dim)]">
        Ada pertanyaan? Hubungi kami di
        <a href="mailto:support@zefoton.com" class="font-medium text-[var(--zf-muted)] underline underline-offset-4 hover:text-white">support@zefoton.com</a>.
    </div>
</section>
@endsection
