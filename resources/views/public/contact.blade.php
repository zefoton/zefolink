@extends('public._layout', [
    'title' => 'Kontak — BeznLink',
    'description' => 'Hubungi tim BeznLink di support@beznproject.com untuk kendala akun, pemulihan kata sandi, atau pertanyaan seputar custom domain.',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4">
    <div class="card w-full text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-input bg-ice-300/12 text-ice-300">
            <x-icon name="mail" class="h-6 w-6" />
        </div>
        <h1 class="text-xl font-medium tracking-tightest text-ink-50">Hubungi Kami</h1>
        <p class="mt-2 text-sm leading-relaxed text-ink-400">
            Ada pertanyaan, kendala akun, atau lupa password? Hubungi admin melalui email di bawah ini.
        </p>
        <a href="mailto:support@beznproject.com"
           class="mt-6 block break-all rounded-input bg-ink-900 px-4 py-3 font-mono text-sm text-ice-300 shadow-hairline transition-colors duration-fast hover:text-ice-200">
            support@beznproject.com
        </a>

        <div class="mt-6 rounded-card bg-amber-500/5 p-4 text-left text-sm leading-relaxed text-amber-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
            <p class="font-semibold text-amber-300">Lupa password?</p>
            <ol class="mt-2 list-decimal space-y-1 pl-5">
                <li>Hubungi admin lewat email di atas, sebutkan email akun kamu.</li>
                <li>Admin akan mereset &amp; mengirimkan password baru.</li>
                <li>Masuk dengan password tersebut, lalu ganti lewat <strong>Profil → Ubah Password</strong>.</li>
            </ol>
        </div>
    </div>
</section>
@endsection
