@extends('public._layout', ['title' => 'Dokumentasi Self-Hosting — BeznLink'])

@section('content')
<section class="mx-auto max-w-4xl px-4 py-16">
    <div class="text-center">
        <a href="{{ route('selfhost') }}" class="inline-flex items-center gap-1.5 text-sm text-ink-400 transition-colors duration-fast hover:text-ink-200">
            <x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Self-Hosting
        </a>
        <span class="badge badge-accent mt-4">Dokumentasi Teknis</span>
        <h1 class="mx-auto mt-6 max-w-3xl text-3xl font-medium tracking-tightest text-ink-50 sm:text-4xl">
            Panduan Self-Hosting <span class="bg-gradient-ice bg-clip-text text-transparent">BeznLink</span>
        </h1>
        <p class="mx-auto mt-3 max-w-2xl text-sm leading-relaxed text-ink-400">
            Spesifikasi server, port, cara deploy, dan perawatan harian. Dokumen ini untuk
            developer dan pembeli source code yang menjalankan BeznLink di infrastruktur sendiri.
        </p>
    </div>

    <div class="mt-12 space-y-4">
        {{-- VPS vs shared hosting --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                <x-icon name="globe" class="h-5 w-5 text-ice-300" /> VPS atau shared hosting?
            </h2>
            <p class="mt-3 text-sm leading-relaxed text-ink-200">
                <strong class="text-ink-50">Gunakan VPS, bukan shared hosting.</strong> BeznLink butuh Docker,
                PostgreSQL, queue worker, dan scheduler — semuanya membutuhkan akses root penuh
                (instalasi Docker, <code class="code">sudo</code>,
                container). Shared hosting/cPanel umumnya hanya menyediakan PHP + MySQL via FTP dan tidak
                bisa menjalankan container Docker atau proses jangka panjang.
            </p>
        </div>

        {{-- Spesifikasi minimum --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                <x-icon name="cog" class="h-5 w-5 text-ice-300" /> Spesifikasi VPS minimum
            </h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="table-head border-b border-ink-700">
                            <th class="py-2 pr-4 font-medium">Komponen</th>
                            <th class="py-2 pr-4 font-medium">Minimum</th>
                            <th class="py-2 font-medium">Disarankan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-800 text-ink-200">
                        @foreach ([
                            ['CPU', '1 vCPU', '2 vCPU (6 container berjalan bersamaan)'],
                            ['RAM', '1 GB bebas', '2 GB — Postgres, PHP-FPM, worker & scheduler terpisah per container'],
                            ['Disk', '10 GB', 'SSD; volume database tumbuh seiring klik tercatat'],
                            ['OS', 'Linux (Debian/Ubuntu)', 'Sama, arsitektur amd64/arm64'],
                            ['Akses', 'SSH + root', 'Root penuh untuk Docker'],
                        ] as [$k, $min, $sug])
                            <tr>
                                <td class="py-2 pr-4 font-medium text-ink-50">{{ $k }}</td>
                                <td class="py-2 pr-4">{{ $min }}</td>
                                <td class="py-2 text-ink-400">{{ $sug }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Port --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                <x-icon name="key" class="h-5 w-5 text-ice-300" /> Port default
            </h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="table-head border-b border-ink-700">
                            <th class="py-2 pr-4 font-medium">Port</th>
                            <th class="py-2 pr-4 font-medium">Pemakai</th>
                            <th class="py-2 font-medium">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-800 text-ink-200">
                        @foreach ([
                            ['9090', 'nginx → host', 'Port utama aplikasi (variabel <code class="code">PORT</code> di <code class="code">.env.docker</code>)'],
                            ['80', 'nginx → host', 'Bila memakai <code class="code">PORT=80</code> — publik langsung tanpa reverse proxy'],
                            ['5432', 'PostgreSQL', 'Internal Docker network, <strong class="text-ink-50">jangan dibuka ke publik</strong>'],
                            ['22', 'SSH', 'Akses server'],
                        ] as [$p, $user, $ket])
                            <tr>
                                <td class="py-2 pr-4 font-mono text-ice-300">{{ $p }}</td>
                                <td class="py-2 pr-4">{{ $user }}</td>
                                <td class="py-2 text-ink-400">{!! $ket !!}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="mt-3 text-xs text-ink-500">
                Database hanya bisa diakses dari dalam network Docker. Ingin akses dari luar?
                Gunakan <code class="code">docker compose exec db psql ...</code>.
            </p>
        </div>

        {{-- Domain & base URL --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                <x-icon name="link" class="h-5 w-5 text-ice-300" /> Domain &amp; base URL
            </h2>
            <p class="mt-3 text-sm text-ink-200">
                Urutan yang benar untuk server baru:
            </p>
            <ol class="mt-3 list-decimal space-y-2 pl-5 text-sm leading-relaxed text-ink-200">
                <li>Isi <code class="code">APP_URL</code> (opsional <code class="code">SHORTLINK_BASE_URL</code>) di <code class="code">.env.docker</code>.</li>
                <li><code class="code">./stop.sh && ./start.sh</code> — migrasi otomatis dan domain sistem dibuat dari <code class="code">APP_URL</code>.</li>
                <li>Setelah live, panel admin (<code class="code">/admin/domains</code> dan <code class="code">/admin/settings</code>) adalah sumber kebenaran base URL.</li>
            </ol>
        </div>

        {{-- Perawatan --}}
        <div class="organic-card">
            <h2 class="flex items-center gap-2 text-lg font-medium tracking-tightest text-ink-50">
                <x-icon name="shield" class="h-5 w-5 text-ice-300" /> Perawatan harian
            </h2>
            <ul class="mt-3 space-y-3 text-sm text-ink-200">
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300"><x-icon name="download" class="h-4 w-4" /></span>
                    <span><strong class="block text-ink-50">Backup otomatis</strong>
                    pg_dump harian via service <code class="code">backup</code> (jam &amp; jumlah simpan diatur lewat env). Manual: <code class="code">./backup.sh</code>; restore: <code class="code">./restore.sh &lt;file.dump.gz&gt;</code>. Bisa juga diunduh langsung dari panel admin (<code class="code">/admin/backup</code>).</span>
                </li>
                <li class="flex gap-3">
                    <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300"><x-icon name="trash" class="h-4 w-4" /></span>
                    <span><strong class="block text-ink-50">Username terkunci setelah akun dihapus?</strong>
                    Hapus biolink yatim (akun sudah dihapus tapi baris biolink tertinggal): <code class="code">php artisan beznlink:cleanup-orphaned-biolinks</code>. Sejak versi terbaru, penghapusan akun otomatis membebaskan username.</span>
                </li>
            </ul>
        </div>

        {{-- CTA --}}
        <div class="rounded-card bg-gradient-ice p-8 text-center">
            <h2 class="text-xl font-medium tracking-tightest text-ink-950">Butuh bantuan setup?</h2>
            <p class="mt-1 text-sm text-ink-800">Setup VPS gratis adalah bagian dari paket — tim kami bantu sampai aplikasi live.</p>
            <div class="mt-4 flex flex-wrap justify-center gap-3">
                <a href="mailto:support@beznproject.com?subject=Self-Hosting%20BeznLink" class="btn rounded-xl bg-ink-950 px-5 py-2.5 text-ink-50 hover:bg-black">Hubungi Support</a>
                <a href="{{ route('pricing') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Lihat Harga</a>
            </div>
        </div>
    </div>
</section>
@endsection
