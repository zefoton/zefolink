@extends('public._layout', [
    'title' => 'Biolink - Satu Halaman untuk Seluruh Tautan Anda | mysrc.me',
    'description' => 'Buat halaman biolink di mysrc.me/@username. Satukan media sosial, portofolio, dan kontak dalam satu halaman minimalis. mysrc.me dari Zefoton Technologies.',
])

@section('content')
{{-- Hero --}}
<section class="mx-auto max-w-4xl px-4 pt-16 pb-20 text-center sm:pt-24 sm:pb-24">
    <h1 class="mx-auto max-w-3xl text-4xl font-semibold tracking-tight text-ink-50 sm:text-6xl">
        Lebih dari daftar tautan,<br>
        halaman personal Anda.
    </h1>

    <p class="mx-auto mt-4 max-w-xl text-base leading-relaxed text-ink-400">
        Media sosial, portofolio, kanal video, dan kontak &mdash; tertata rapi di satu alamat permanen <span class="font-mono text-ink-200">{{ \App\Support\SiteSettings::baseHost() }}/@username</span>.
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ route('register') }}" class="btn-primary">Buat Biolink Gratis</a>
        <a href="#cara" class="btn-ghost">Pelajari Alur Kerja</a>
    </div>

    <p class="mt-4 text-xs text-ink-500">Gratis selamanya &bull; Tanpa kartu kredit &bull; Siap dalam hitungan menit</p>
</section>

{{-- Composed Showcase --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-2">
            <div>
                <h2 class="text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
                    Semua yang Anda butuhkan untuk tampil profesional di media sosial
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-ink-400">
                    Satu tautan di bio Instagram, TikTok, atau Twitter/X sudah cukup untuk menghubungkan audiens dengan seluruh ekosistem karya Anda.
                </p>

                <div class="mt-6 space-y-3.5 text-sm text-ink-300">
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Responsif sempurna di layar smartphone maupun komputer desktop.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Pilihan tema minimalis, pengaturan font, dan kustomisasi tombol.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-400" />
                        <span>Analitik kunjungan dan klik per tombol secara real-time.</span>
                    </div>
                </div>
            </div>

            {{-- Phone Demonstration Frame --}}
            <div class="mx-auto w-full max-w-xs rounded-2xl border border-ink-800 bg-ink-900 p-6 text-center">
                <div class="mx-auto h-16 w-16 rounded-full border border-ink-700 bg-ink-800 flex items-center justify-center text-lg font-semibold text-ink-200">
                    M
                </div>
                <h3 class="mt-3 text-base font-semibold text-ink-50">mysrc.me Creator</h3>
                <p class="mt-1 text-xs text-ink-400">Writer, developer, and digital thinker.</p>

                <div class="mt-5 space-y-2.5">
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/80 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Kunjungi Blog &amp; Artikel
                    </div>
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/80 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Channel YouTube &amp; Podcast
                    </div>
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/80 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Katalog Produk Digital
                    </div>
                    <div class="rounded-lg border border-ink-700/80 bg-ink-800/80 py-2.5 px-4 text-xs font-medium text-ink-200">
                        Hubungi via Email
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Cara Kerja --}}
<section id="cara" class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <h2 class="text-center text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
            Tiga langkah mudah memulai
        </h2>
        <p class="mx-auto mt-2 max-w-md text-center text-sm text-ink-400">
            Halaman biolink aktif dan siap dibagikan dalam beberapa menit.
        </p>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <p class="text-xs font-medium text-ink-400">Langkah Pertama</p>
                <h3 class="mt-2 text-base font-semibold text-ink-50">Daftar Akun</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">
                    Pilih nama pengguna unik Anda. Username otomatis menjadi tautan halaman biolink Anda.
                </p>
            </div>

            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <p class="text-xs font-medium text-ink-400">Langkah Kedua</p>
                <h3 class="mt-2 text-base font-semibold text-ink-50">Susun Tautan</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">
                    Tambahkan tautan, akun media sosial, atau informasi kontak dengan mudah melalui editor visual.
                </p>
            </div>

            <div class="rounded-xl border border-ink-800 bg-ink-900 p-6">
                <p class="text-xs font-medium text-ink-400">Langkah Ketiga</p>
                <h3 class="mt-2 text-base font-semibold text-ink-50">Bagikan Tautan</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-400">
                    Pasang URL biolink di bio profil media sosial Anda dan pantau jumlah klik di dashboard.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-20">
    <div class="mx-auto max-w-3xl px-4 sm:px-6">
        <h2 class="text-center text-2xl font-semibold tracking-tight text-ink-50 sm:text-3xl">
            Pertanyaan seputar biolink
        </h2>

        <div class="mt-8 space-y-4">
            @foreach ([
                ['Apakah biolink benar-benar gratis?', 'Ya. Fitur pembuatan dan pengelolaan biolink dapat digunakan sepenuhnya secara gratis tanpa batas jumlah tombol tautan.'],
                ['Apakah username bisa diubah kemudian hari?', 'Ya, Anda dapat memperbarui data profil biolink kapan saja melalui pengaturan dashboard.'],
                ['Bagaimana cara memantau statistik klik?', 'Setiap kali pengunjung mengklik tombol di halaman biolink Anda, metrik klik, browser, dan perangkat langsung tercatat di dashboard analitik.'],
            ] as [$q, $a])
                <div class="rounded-xl border border-ink-800 bg-ink-900 p-5">
                    <p class="font-medium text-sm text-ink-50">{{ $q }}</p>
                    <p class="mt-2 text-xs leading-relaxed text-ink-400">{{ $a }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CTA --}}
<section class="border-t border-ink-800/80 bg-ink-950 py-16">
    <div class="mx-auto max-w-4xl px-4 sm:px-6">
        <div class="flex flex-col items-center justify-between gap-6 rounded-xl border border-ink-800 bg-ink-900 p-8 sm:flex-row">
            <div>
                <h2 class="text-xl font-semibold text-ink-50">Siap memiliki halaman biolink Anda?</h2>
                <p class="mt-1 text-xs text-ink-400">Gratis selamanya, tanpa iklan pihak ketiga.</p>
            </div>
            <a href="{{ route('register') }}" class="btn-primary shrink-0 px-6 py-2.5">Daftar Akun Gratis</a>
        </div>
    </div>
</section>
@endsection
