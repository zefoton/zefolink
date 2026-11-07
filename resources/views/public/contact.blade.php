@extends('public._layout', [
    'title' => 'Kontak — mysrc.me',
    'description' => 'Hubungi tim mysrc.me di support@beznproject.com untuk kendala akun atau pemulihan kata sandi.',
])

@section('content')
<section class="mx-auto flex min-h-[70vh] max-w-md items-center px-4 py-12">
    <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8 w-full text-center">
        <h1 class="text-xl font-semibold tracking-tight text-ink-50">Hubungi Kami</h1>
        <p class="mt-2 text-xs leading-relaxed text-ink-400">
            Ada pertanyaan teknis, kendala akun, atau bantuan pemulihan kata sandi? Hubungi tim pengembang kami langsung melalui email.
        </p>

        <a href="mailto:support@beznproject.com"
           class="mt-6 block break-all rounded-lg border border-ink-800 bg-ink-950 px-4 py-3 font-mono text-sm text-ice-300 transition-colors hover:text-white">
            support@beznproject.com
        </a>

        <div class="mt-6 rounded-lg border border-amber-500/20 bg-amber-500/10 p-4 text-left text-xs leading-relaxed text-amber-200">
            <p class="font-medium text-amber-300">Lupa password?</p>
            <ol class="mt-2 list-decimal space-y-1.5 pl-4 text-amber-200/90">
                <li>Gunakan fitur reset otomatis via OTP di halaman login, atau kirim email ke alamat di atas jika ada kendala.</li>
                <li>Admin akan mereset dan membantu pemulihan kata sandi akun Anda.</li>
                <li>Setelah berhasil masuk, segera perbarui sandi di menu <strong>Profil &rarr; Ubah Password</strong>.</li>
            </ol>
        </div>
    </div>
</section>
@endsection
