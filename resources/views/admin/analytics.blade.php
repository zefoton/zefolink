@php
    $kpis = $data['kpis'];
    $life = $data['lifetime'];
    $trends = $data['trends'];
    $bd = $data['breakdowns'];
    $traffic = $data['traffic'];
    $eng = $data['engagement'];
    $mod = $data['moderation'];
    $dayNames = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
@endphp

<x-layouts.admin title="Analitik Situs">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Analitik Situs</h2>
            <p class="text-sm text-ink-400">
                Periode {{ $data['period']['start']->format('d M Y') }} – {{ $data['period']['end']->format('d M Y') }}
                · dibandingkan dengan {{ $range }} hari sebelumnya · IP dianonimkan.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($ranges as $days => $label)
                <a href="{{ route('admin.analytics', ['range' => $days]) }}"
                   class="badge px-3 py-1.5 {{ $range === $days ? 'bg-morph-600 text-white' : '' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('admin.docs.show', 'env') }}" class="btn-secondary text-sm"><x-icon name="info" class="h-4 w-4" /> Cara kerja pelacakan</a>
        </div>
    </div>

    {{-- Headline KPIs for the selected window --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
        @foreach ([
            'visits' => ['Kunjungan', 'eye'],
            'visitors' => ['Pengunjung Unik', 'user'],
            'registrations' => ['Registrasi', 'user'],
            'shortlinks' => ['Shortlink Baru', 'link'],
            'clicks' => ['Klik', 'chart'],
        ] as $key => [$label, $icon])
            <div class="organic-card">
                <div class="flex items-center gap-2 text-ink-400">
                    <x-icon :name="$icon" class="h-4 w-4" />
                    <p class="text-xs uppercase tracking-wider">{{ $label }}</p>
                </div>
                <p class="mt-1 text-2xl font-bold text-ink-50">{{ number_format($kpis[$key]['value']) }}</p>
                <div class="flex items-center gap-2">
                    <x-admin.compare-badge :c="$kpis[$key]['change']" text="vs periode lalu" />
                </div>
                <p class="mt-1 text-[11px] text-ink-500">Sebelumnya: {{ number_format($kpis[$key]['prev']) }}</p>
            </div>
        @endforeach
    </div>

    {{-- All-time context --}}
    <div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-6">
        <x-stat label="Total Pengguna" :value="number_format($life['users'])" icon="user" accent="green" />
        <x-stat label="Total Shortlink" :value="number_format($life['shortlinks'])" icon="link" accent="morph" />
        <x-stat label="Shortlink Aktif" :value="number_format($life['active_shortlinks'])" icon="check" accent="green" />
        <x-stat label="Total Biolink" :value="number_format($life['biolinks'])" icon="globe" accent="accent" />
        <x-stat label="Total Klik" :value="number_format($life['clicks'])" icon="chart" accent="blue" />
        <x-stat label="Total Kunjungan" :value="number_format($life['visits'])" icon="eye" accent="brand" />
    </div>

    {{-- Product health --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-bio-100">Konversi &amp; Keterlibatan</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ink-400">Registrasi per 100 kunjungan</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['visit_to_signup'], 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Rata-rata klik per shortlink</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['avg_clicks_per_link'], 2) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Shortlink yang pernah diklik</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['links_with_clicks_pct'], 1) }}%</dd></div>
            </dl>
        </div>
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-bio-100">Aktivitas Pengguna</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ink-400">Login 7 hari terakhir</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['active_users_7d']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Login 30 hari terakhir</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['active_users_30d']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Belum pernah login</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['never_logged_in']) }}</dd></div>
            </dl>
            <a href="{{ route('admin.users.activity') }}" class="mt-3 inline-block text-xs text-morph-300 hover:underline">Lihat detail aktivitas &rarr;</a>
        </div>
        <div class="organic-card">
            <h2 class="mb-3 font-semibold text-bio-100">Komposisi Tautan</h2>
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-ink-400">Dibuat tanpa akun</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['anonymous_links']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Diproteksi kata sandi</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['password_protected']) }}</dd></div>
                <div class="flex justify-between"><dt class="text-ink-400">Punya masa berlaku</dt><dd class="font-semibold text-ink-100">{{ number_format($eng['expiring_links']) }}</dd></div>
            </dl>
        </div>
    </div>

    {{-- Moderation backlog --}}
    <div class="mt-6 organic-card">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold text-bio-100">Antrean Moderasi</h2>
            <a href="{{ route('admin.reports') }}" class="text-xs text-morph-300 hover:underline">Buka laporan &rarr;</a>
        </div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7 text-center">
            @foreach ([
                ['Laporan Open', $mod['reports_open'], 'danger'],
                ['Sedang Review', $mod['reports_reviewing'], 'warning'],
                ['Selesai', $mod['reports_resolved'], 'success'],
                ['Penyalahgunaan', $mod['reports_abuse'], ''],
                ['Bug', $mod['reports_bug'], ''],
                ['Req Domain Pending', $mod['domain_requests_pending'], 'warning'],
                ['Domain Terverifikasi', $mod['domain_requests_verified'], 'success'],
            ] as [$label, $value, $tone])
                <div class="rounded-card bg-ink-800/40 px-2 py-3">
                    <p class="text-xl font-bold text-ink-50">{{ number_format($value) }}</p>
                    <p class="mt-0.5 text-[11px] text-ink-400">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Trends --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Kunjungan &amp; Klik ({{ $range }} hari)</h2>
            <canvas id="visitsTrend" height="120"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Registrasi &amp; Shortlink Baru ({{ $range }} hari)</h2>
            <canvas id="growthTrend" height="120"></canvas>
        </div>
    </div>

    {{-- Audience --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Perangkat (pengunjung)</h2>
            <canvas id="devices" height="200"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Browser</h2>
            <canvas id="browsers" height="200"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Sistem Operasi</h2>
            <canvas id="os" height="200"></canvas>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Kunjungan per Jam (0–23)</h2>
            <canvas id="hourly" height="110"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Kunjungan per Hari dalam Pekan</h2>
            <canvas id="weekday" height="110"></canvas>
        </div>
    </div>

    {{-- Tables --}}
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Halaman Terpopuler</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Halaman</th><th class="py-2 text-right">Kunjungan</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($traffic['top_pages'] as $page)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 font-mono text-morph-300">/{{ ltrim($page->path, '/') }}</td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($page->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-ink-400">Belum ada kunjungan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Sumber Kunjungan Situs</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Referrer</th><th class="py-2 text-right">Kunjungan</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($traffic['referrers'] as $label => $total)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 text-morph-300">{{ $label }}</td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-ink-400">Belum ada data referrer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Sumber Klik Shortlink</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Referrer</th><th class="py-2 text-right">Klik</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($traffic['click_referrers'] as $label => $total)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 text-morph-300">{{ $label }}</td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-ink-400">Belum ada klik pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Negara (dari klik)</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Negara</th><th class="py-2 text-right">Klik</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($bd['countries'] as $label => $total)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 text-morph-300">{{ $label }}</td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-ink-400">Data geografis tidak tersedia (GeoIP dimatikan demi privasi).</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Shortlink Terpopuler (sepanjang waktu)</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Kode</th><th class="py-2">Pemilik</th><th class="py-2 text-right">Klik</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($eng['top_links'] as $link)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 font-mono text-morph-300">/{{ $link->short_code }}</td>
                                <td class="py-2 truncate text-ink-300">{{ $link->user?->name ?? 'Anonim' }}</td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($link->click_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-4 text-center text-ink-400">Belum ada shortlink.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-bio-100">Pengguna Paling Produktif</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2">Pengguna</th><th class="py-2 text-right">Shortlink</th></tr></thead>
                    <tbody class="divide-y divide-ink-700">
                        @forelse ($eng['top_creators'] as $creator)
                            <tr class="hover:bg-ink-800/50">
                                <td class="py-2 text-ink-200">{{ $creator->name }} <span class="text-ink-500">&#64;{{ $creator->username }}</span></td>
                                <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($creator->shortlinks_count) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-ink-400">Belum ada pengguna dengan shortlink.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gridColor = 'rgba(255,255,255,0.06)';
            const labels = @json($trends['visits']['labels']);
            const baseLine = { fill: true, tension: 0.3, pointRadius: 0, borderWidth: 2 };
            const axes = (extra = {}) => ({
                plugins: { legend: { display: true, position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } },
                    x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } },
                },
                ...extra,
            });

            new Chart(document.getElementById('visitsTrend'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        { ...baseLine, label: 'Kunjungan', data: @json($trends['visits']['data']), borderColor: '#78894a', backgroundColor: 'rgba(120,137,74,0.15)' },
                        { ...baseLine, label: 'Klik', data: @json($trends['clicks']['data']), borderColor: '#4f8ef7', backgroundColor: 'rgba(79,142,247,0.12)' },
                    ],
                },
                options: axes(),
            });

            new Chart(document.getElementById('growthTrend'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        { label: 'Registrasi', data: @json($trends['registrations']['data']), backgroundColor: '#8b5cf6', borderRadius: 4 },
                        { label: 'Shortlink baru', data: @json($trends['shortlinks']['data']), backgroundColor: '#ec4899', borderRadius: 4 },
                    ],
                },
                options: axes(),
            });

            const donut = (id, obj, colors) => new Chart(document.getElementById(id), {
                type: 'doughnut',
                data: { labels: Object.keys(obj), datasets: [{ data: Object.values(obj), backgroundColor: colors, borderWidth: 0 }] },
                options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } },
            });

            const palette = ['#78894a', '#8b5cf6', '#ec4899', '#4f8ef7', '#f59e0b', '#10b981', '#ef4444', '#6366f1'];
            donut('devices', @json($bd['devices']), palette);
            donut('os', @json($bd['os']), palette);

            new Chart(document.getElementById('browsers'), {
                type: 'bar',
                data: { labels: Object.keys(@json($bd['browsers'])), datasets: [{ data: Object.values(@json($bd['browsers'])), backgroundColor: '#4f8ef7', borderRadius: 4 }] },
                options: {
                    indexAxis: 'y',
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, y: { grid: { display: false } } },
                },
            });

            new Chart(document.getElementById('hourly'), {
                type: 'bar',
                data: {
                    labels: [...Array(24).keys()].map(h => h + ':00'),
                    datasets: [{ data: @json(array_values($traffic['hourly'])), backgroundColor: '#78894a', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });

            new Chart(document.getElementById('weekday'), {
                type: 'bar',
                data: {
                    labels: @json(array_values($dayNames)),
                    datasets: [{ data: @json(array_values($traffic['weekday'])), backgroundColor: '#8b5cf6', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
        });
    </script>
</x-layouts.admin>
