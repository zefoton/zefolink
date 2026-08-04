@extends('public._layout', ['title' => 'Link Terproteksi — BeznLink'])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-brand-100 text-brand-600 dark:bg-brand-900/40 dark:text-brand-300">
            <x-icon name="lock" class="h-7 w-7" />
        </div>
        <h1 class="text-xl font-bold">Link ini terproteksi</h1>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masukkan password untuk melanjutkan.</p>

        <form method="POST" action="{{ route('shortlink.unlock', $shortlink->short_code) }}" class="mt-6 space-y-3">
            @csrf
            <input type="password" name="password" required autofocus placeholder="Password" class="input text-center">
            <x-input-error :messages="$errors->get('password')" class="text-center" />
            <button class="btn-primary w-full">Buka Link</button>
        </form>
    </div>
</section>
@endsection
