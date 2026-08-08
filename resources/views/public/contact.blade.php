@extends('public._layout', ['title' => 'Kontak — BeznLink'])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-morph-100 text-morph-600 animate-morph dark:bg-morph-900/40 dark:text-morph-300">
            <x-icon name="mail" class="h-7 w-7" />
        </div>
        <h1 class="text-xl font-bold">Hubungi Kami</h1>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            Ada pertanyaan, kendala akun, atau lupa password? Hubungi admin melalui email di bawah ini.
        </p>
        <a href="mailto:support@beznproject.com"
           class="mt-6 block break-all rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 font-mono text-sm text-morph-700 transition-colors hover:border-morph-300 hover:bg-morph-50 dark:border-gray-700 dark:bg-gray-900 dark:text-morph-300">
            support@beznproject.com
        </a>

        <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50/80 p-4 text-left text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-900/20 dark:text-amber-300 backdrop-blur-sm">
            <p class="font-semibold">Lupa password?</p>
            <ol class="mt-2 list-decimal space-y-1 pl-5">
                <li>Hubungi admin lewat email di atas, sebutkan email akun kamu.</li>
                <li>Admin akan mereset &amp; mengirimkan password baru.</li>
                <li>Masuk dengan password tersebut, lalu ganti lewat <strong>Profil → Ubah Password</strong>.</li>
            </ol>
        </div>
    </div>
</section>
@endsection
