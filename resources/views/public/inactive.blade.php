@extends('public._layout', [
    'title' => 'Link Tidak Tersedia — mysrc.me',
    'description' => 'Tautan ini sudah tidak aktif atau telah kedaluwarsa.',
    'robots' => 'noindex,nofollow',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mb-4 text-5xl">
            @if ($reason === 'expired')
                <x-icon name="clock" class="h-16 w-16 mx-auto text-amber-500" />
            @else
                <x-icon name="ban" class="h-16 w-16 mx-auto text-red-500" />
            @endif
        </div>
        <h1 class="text-xl font-bold">{{ $reason === 'expired' ? 'Link sudah kadaluarsa' : 'Link tidak aktif' }}</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            {{ $reason === 'expired' ? 'Masa berlaku link ini telah berakhir.' : 'Link ini dinonaktifkan oleh pemiliknya.' }}
        </p>
        <a href="{{ url('/') }}" class="btn-primary mt-6">Kembali ke Beranda</a>
    </div>
</section>
@endsection
