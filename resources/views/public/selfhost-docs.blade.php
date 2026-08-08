@extends('public._layout', ['title' => 'Dokumentasi Self-Hosting — BeznLink'])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-16">
    <div class="text-center">
        <a href="{{ route('selfhost') }}" class="inline-flex items-center gap-1.5 text-sm text-morph-400 hover:text-morph-300 transition-colors">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Self-Hosting
        </a>
        <span class="mt-4 inline-flex items-center rounded-full bg-gray-800/80 px-4 py-1.5 text-sm font-semibold text-morph-300 border border-morph-700/50">
            Dokumentasi Teknis
        </span>
        <h1 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-4xl">
            Panduan Self-Hosting <span class="text-gradient-morph">BeznLink</span>
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm text-gray-400">
            Spesifikasi server, port, cara deploy, dan perawatan harian. Dokumen ini untuk
            developer dan pembeli source code yang menjalankan BeznLink di infrastruktur sendiri.
        </p>
    </div>

    <div class="mt-12 space-y-6">
        {{-- VPS vs shared hosting --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                <x-icon name="globe" class="h-5 w-5 text-morph-400" /> VPS atau shared hosting?
            </h2>
            <p class="mt-3 text-sm text-gray-300">
                <strong class="text-gray-200">Gunakan VPS, bukan shared hosting.</strong> BeznLink butuh Docker,
                PostgreSQL, queue worker, dan scheduler — semuanya membutuhkan akses root penuh
                (instalasi Docker, <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">sudo</code>,
                container). Shared hosting/cPanel umumnya hanya menyediakan PHP + MySQL via FTP dan tidak
                bisa menjalankan container Docker atau proses jangka panjang.
            </p>
        </div>

        {{-- Spesifikasi minimum --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                <x-icon name="cog" class="h-5 w-5 text-morph-400" /> Spesifikasi VPS minimum
            </h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-700 text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-2 pr-4 font-semibold">Komponen</th>
                            <th class="py-2 pr-4 font-semibold">Minimum</th>
                            <th class="py-2 font-semibold">Disarankan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-gray-300">
                        @foreach ([
                            ['CPU', '1 vCPU', '2 vCPU (6 container berjalan bersamaan)'],
                            ['RAM', '1 GB bebas', '2 GB — Postgres, PHP-FPM, worker & scheduler terpisah per container'],
                            ['Disk', '10 GB', 'SSD; volume database tumbuh seiring klik tercatat'],
                            ['OS', 'Linux (Debian/Ubuntu)', 'Sama, arsitektur amd64/arm64'],
                            ['Akses', 'SSH + root', 'Root penuh untuk Docker'],
                        ] as [$k, $min, $sug])
                            <tr>
                                <td class="py-2 pr-4 font-medium text-gray-200">{{ $k }}</td>
                                <td class="py-2 pr-4">{{ $min }}</td>
                                <td class="py-2 text-gray-400">{{ $sug }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Port --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                <x-icon name="key" class="h-5 w-5 text-morph-400" /> Port default
            </h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-700 text-xs uppercase tracking-wider text-gray-500">
                            <th class="py-2 pr-4 font-semibold">Port</th>
                            <th class="py-2 pr-4 font-semibold">Pemakai</th>
                            <th class="py-2 font-semibold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800 text-gray-300">
                        @foreach ([
                            ['9090', 'nginx → host', 'Port utama aplikasi (variabel <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">PORT</code> di <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">.env.docker</code>)'],
                            ['80', 'nginx → host', 'Bila memakai <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">PORT=80</code> — publik langsung tanpa reverse proxy'],
                            ['5432', 'PostgreSQL', 'Internal Docker network, <strong class="text-gray-200">jangan dibuka ke publik</strong>'],
                            ['22', 'SSH', 'Akses server'],
                        ] as [$p, $user, $ket])
                            <tr>
                                <td class="py-2 pr-4 font-mono text-morph-300">{{ $p }}</td>
                                <td class="py-2 pr-4">{{ $user }}</td>
                                <td class="py-2 text-gray-400">{!! $ket !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-gray-500">
                Database hanya bisa diakses dari dalam network Docker. Ingin akses dari luar?
                Gunakan <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">docker compose exec db psql ...</code>.
            </p>
        </div>

        {{-- Domain & base URL --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                <x-icon name="link" class="h-5 w-5 text-morph-400" /> Domain &amp; base URL
            </h2>
            <p class="mt-3 text-sm text-gray-300">
                Urutan yang benar untuk server baru:
            </p>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm text-gray-300">
                <li>Isi <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">APP_URL</code> (opsional <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">SHORTLINK_BASE_URL</code>) di <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">.env.docker</code>.</li>
                <li><code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">./stop.sh && ./start.sh</code> — migrasi otomatis dan domain sistem dibuat dari <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">APP_URL</code>.</li>
                <li>Setelah live, panel admin (<code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">/admin/domains</code> dan <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">/admin/settings</code>) adalah sumber kebenaran base URL.</li>
            </ol>
        </div>

        {{-- Perawatan --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-bold text-gray-100">
                <x-icon name="shield" class="h-5 w-5 text-morph-400" /> Perawatan harian
            </h2>
            <ul class="mt-3 space-y-3 text-sm text-gray-300">
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-morph-500/15 text-morph-400"><x-icon name="download" class="h-4 w-4" /></span>
                    <span><strong class="block text-gray-200">Backup otomatis</strong>
                    pg_dump harian via service <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">backup</code> (jam &amp; jumlah simpan diatur lewat env). Manual: <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">./backup.sh</code>; restore: <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">./restore.sh &lt;file.dump.gz&gt;</code>. Bisa juga diunduh langsung dari panel admin (<code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">/admin/backup</code>).</span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-morph-500/15 text-morph-400"><x-icon name="trash" class="h-4 w-4" /></span>
                    <span><strong class="block text-gray-200">Username terkunci setelah akun dihapus?</strong>
                    Hapus biolink yatim (akun sudah dihapus tapi baris biolink tertinggal): <code class="rounded bg-gray-800 px-1.5 py-0.5 font-mono text-xs text-morph-300">php artisan beznlink:cleanup-orphaned-biolinks</code>. Sejak versi terbaru, penghapusan akun otomatis membebaskan username.</span>
                </li>
            </ul>
        </div>

        {{-- CTA --}}
        <div class="rounded-2xl bg-gradient-to-br from-morph-600 to-brand-600 p-8 text-center text-white shadow-morph-lg">
            <h2 class="text-xl font-bold">Butuh bantuan setup?</h2>
            <p class="mt-1 text-sm text-white/80">Setup VPS gratis adalah bagian dari paket — tim kami bantu sampai aplikasi live.</p>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="rounded-xl bg-white px-5 py-2.5 font-semibold text-morph-700 hover:bg-white/90 transition-colors">Hubungi Support</a>
                <a href="{{ route('pricing') }}" class="rounded-xl border border-white/40 px-5 py-2.5 font-semibold hover:bg-white/10 transition-colors">Lihat Harga</a>
            </div>
        </div>
    </div>
</section>
@endsection
