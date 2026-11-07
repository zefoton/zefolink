@extends('public._layout', [
    'title' => 'Harga — mysrc.me',
    'description' => 'Paket mysrc.me: fitur inti shortlink, biolink, analitik klik, dan QR code gratis selamanya. Dukung pengembangan melalui donasi.',
])

@section('content')
<section class="mx-auto max-w-5xl px-4 py-16 sm:py-24">
    <div class="text-center">
        <h1 class="mx-auto max-w-2xl text-3xl font-semibold tracking-tight text-ink-50 sm:text-5xl">
            Sederhana dan gratis selamanya.
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-ink-400">
            {{ $siteName }} gratis digunakan tanpa batas untuk semua orang. Anda juga dapat memberikan donasi sukarela untuk mendukung operasional server.
        </p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2">
        {{-- Paket Gratis --}}
        <div class="rounded-xl border border-ink-800 bg-ink-900 flex flex-col p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold tracking-tight text-ink-50">Gratis</h2>
                <span class="rounded bg-ink-800 px-2 py-0.5 text-xs text-ink-400">Paket Utama</span>
            </div>
            <p class="mt-2 text-xs text-ink-400">Semua fitur inti mysrc.me tanpa biaya dan tanpa langganan.</p>
            <div class="mt-6 flex items-baseline gap-1">
                <span class="font-mono text-3xl font-semibold tracking-tight text-ink-50">Rp 0</span>
                <span class="text-xs text-ink-400">/ selamanya</span>
            </div>

            <ul class="mt-6 space-y-3 text-xs text-ink-300">
                @foreach ([
                    'Shortlink tanpa batas dengan custom slug',
                    'Halaman biolink di '. \App\Support\SiteSettings::baseHost() .'/@username',
                    'Analytics klik: perangkat, browser, sistem operasi, referrer',
                    'QR code otomatis siap unduh untuk setiap tautan',
                    'Proteksi tautan dengan kata sandi & masa kadaluarsa',
                    'Pilihan halaman jeda (splash) aman',
                    'Gratis selamanya tanpa syarat kartu kredit',
                ] as $item)
                    <li class="flex items-start gap-2.5">
                        <x-icon name="check" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-emerald-400" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 items-end">
                <a href="{{ route('register') }}" class="btn-primary w-full">Mulai Gratis Sekarang</a>
            </div>
        </div>

        {{-- Donasi --}}
        <div class="rounded-xl border border-ink-800 bg-ink-900 flex flex-col p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold tracking-tight text-ink-50">Donasi Sukarela</h2>
                <span class="rounded bg-ink-800 px-2 py-0.5 text-xs text-ink-400">Dukungan</span>
            </div>
            <p class="mt-2 text-xs text-ink-400">Bantu operasional server dan pengembangan platform.</p>
            <div class="mt-6 flex items-baseline gap-1">
                <span class="font-mono text-3xl font-semibold tracking-tight text-ink-50">Bebas</span>
                <span class="text-xs text-ink-400">/ sukarela</span>
            </div>

            <ul class="mt-6 space-y-3 text-xs text-ink-300">
                @foreach ([
                    'Mendukung biaya komputasi dan database berkecepatan tinggi',
                    'Membantu penambahan fitur baru di masa mendatang',
                    'Menjaga platform tetap dapat digunakan gratis untuk semua orang',
                    'Apresiasi khusus di catatan rilis dan komunitas pengembang',
                ] as $item)
                    <li class="flex items-start gap-2.5">
                        <x-icon name="heart" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-ice-300" />
                        <span>{{ $item }}</span>
                    </li>
                @endforeach
            </ul>

            <div class="mt-8 flex flex-1 flex-col items-end justify-end gap-2">
                <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary w-full text-center">
                    <x-icon name="heart" class="h-3.5 w-3.5" /> Donasi Sekarang
                </a>
            </div>
        </div>
    </div>

    <div class="mt-12 text-center text-xs text-ink-400">
        Ada pertanyaan seputar platform? Hubungi tim melalui
        <a href="mailto:support@beznproject.com" class="font-medium text-ink-200 underline underline-offset-4 hover:text-white">support@beznproject.com</a>.
    </div>
</section>
@endsection
