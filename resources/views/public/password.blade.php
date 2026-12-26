@extends('public._layout', [
    'title' => 'Link Terproteksi - mysrc.me',
    'description' => 'Tautan ini dilindungi kata sandi.',
    'robots' => 'noindex,nofollow',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-input bg-ice-300/12 text-ice-300">
            <x-icon name="lock" class="h-6 w-6" />
        </div>
        <h1 class="text-xl font-medium tracking-tightest text-ink-50">Link ini terproteksi</h1>
        <p class="mt-1 text-sm text-ink-400">Masukkan password untuk melanjutkan.</p>

        <form method="POST" action="{{ route('shortlink.unlock', $shortlink->short_code) }}" class="mt-6 space-y-3">
            @csrf
            <input type="password" name="password" required autofocus placeholder="Password" class="input text-center">
            <x-input-error :messages="$errors->get('password')" class="text-center" />
            <button class="btn-primary w-full">Buka Link</button>
        </form>
    </div>
</section>
@endsection
