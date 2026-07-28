@extends('public._layout', ['title' => 'Harga — BeznLink'])

@section('content')
<section class="mx-auto max-w-6xl px-4 py-20">
    <div class="text-center">
        <h1 class="text-3xl font-extrabold sm:text-4xl">Harga sederhana, tanpa ribet</h1>
        <p class="mt-3 text-gray-500 dark:text-gray-400">Mulai gratis, upgrade saat kamu butuh lebih.</p>
    </div>

    <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-3">
        @foreach ([
            ['Free', 'Rp0', '/selamanya', ['5 custom shortlink', 'Analytics dasar', '1 halaman biolink', 'QR code'], false],
            ['Pro', 'Rp49k', '/bulan', ['Unlimited shortlink', 'Analytics mendalam', 'Password protection', 'Link expiration', 'Export CSV'], true],
            ['Business', 'Rp149k', '/bulan', ['Semua fitur Pro', 'Custom domain (Coming Soon)', 'API access', 'Team members', 'Priority support'], false],
        ] as [$name, $price, $per, $features, $popular])
            <div class="organic-card relative flex flex-col {{ $popular ? 'ring-2 ring-morph-500' : '' }}">
                @if ($popular)
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 badge bg-morph-600 text-white">Paling Populer</span>
                @endif
                <h3 class="text-lg font-bold">{{ $name }}</h3>
                <p class="mt-3"><span class="text-3xl font-extrabold">{{ $price }}</span><span class="text-sm text-nature-500/70 dark:text-bio-400/70">{{ $per }}</span></p>
                <ul class="mt-6 flex-1 space-y-2 text-sm">
                    @foreach ($features as $f)
                        <li class="flex items-center gap-2">
                            @if (str_contains($f, 'Coming Soon'))
                                <x-icon name="sparkles" class="h-4 w-4 text-amber-500" />
                            @else
                                <x-icon name="check" class="h-4 w-4 text-green-500" />
                            @endif
                            {{ $f }}
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('register') }}" class="{{ $popular ? 'btn-morph' : 'btn-nature' }} mt-6">Pilih {{ $name }}</a>
            </div>
        @endforeach
    </div>
</section>
@endsection