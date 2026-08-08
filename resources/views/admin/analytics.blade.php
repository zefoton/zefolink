<x-layouts.admin title="Analitik Situs">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Analitik Situs</h2>
            <p class="text-sm text-gray-400">Kunjungan halaman publik &amp; pertumbuhan pengguna (IP dianonimkan).</p>
        </div>
        <a href="{{ route('admin.docs.show', 'env') }}" class="btn-secondary text-sm"><x-icon name="info" class="h-4 w-4" /> Cara kerja pelacakan</a>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="organic-card text-center">
            <p class="text-xs text-gray-400 uppercase tracking-wider">Kunjungan Hari Ini</p>
            <p class="text-2xl font-bold text-gray-100">{{ number_format($summary['visits']['today']) }}</p>
            <x-admin.compare-badge :c="$comparisons['visits_today']" label="vs kemarin" />
        </div>
        <div class="organic-card text-center">
            <p class="text-xs text-gray-400 uppercase tracking-wider">Kunjungan Minggu Ini</p>
            <p class="text-2xl font-bold text-gray-100">{{ number_format($summary['visits']['week']) }}</p>
            <x-admin.compare-badge :c="$comparisons['visits_week']" label="vs pekan lalu" />
        </div>
        <div class="organic-card text-center">
            <p class="text-xs text-gray-400 uppercase tracking-wider">Registrasi Hari Ini</p>
            <p class="text-2xl font-bold text-gray-100">{{ number_format($summary['registrations']['today']) }}</p>
            <x-admin.compare-badge :c="$comparisons['regs_today']" label="vs kemarin" />
        </div>
        <div class="organic-card text-center">
            <p class="text-xs text-gray-400 uppercase tracking-wider">Registrasi Minggu Ini</p>
            <p class="text-2xl font-bold text-gray-100">{{ number_format($summary['registrations']['week']) }}</p>
            <x-admin.compare-badge :c="$comparisons['regs_week']" label="vs pekan lalu" />
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-4 lg:grid-cols-5">
        <x-stat label="Total Kunjungan" :value="number_format($summary['visits']['total'])" icon="eye" accent="brand" />
        <x-stat label="Total Pengguna" :value="number_format($summary['stats']['users'])" icon="user" accent="green" />
        <x-stat label="Shortlink" :value="number_format($summary['stats']['shortlinks'])" icon="link" accent="morph" />
        <x-stat label="Biolink" :value="number_format($summary['stats']['biolinks'])" icon="globe" accent="accent" />
        <x-stat label="Klik" :value="number_format($summary['stats']['clicks'])" icon="chart" accent="blue" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Kunjungan 30 Hari Terakhir</h2>
            <canvas id="visitsTrend" height="110"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Registrasi 30 Hari Terakhir</h2>
            <canvas id="regsTrend" height="110"></canvas>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Perangkat</h2>
            <canvas id="devices" height="180"></canvas>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Browser</h2>
            <canvas id="browsers" height="180"></canvas>
        </div>
    </div>

    <div class="mt-6 organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Kunjungan per Jam (0–23)</h2>
        <canvas id="hourly" height="80"></canvas>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Halaman Terpopuler</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Halaman</th><th class="py-2 text-right">Kunjungan</th></tr></thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse ($topPages as $page)
                            <tr class="transition-all duration-300 hover:bg-gray-800/50">
                                <td class="py-2 font-mono text-morph-400">/{{ $page->path }}</td>
                                <td class="py-2 text-right font-semibold text-gray-200">{{ number_format($page->total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-gray-400">Belum ada kunjungan tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Sumber Kunjungan</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Referrer</th><th class="py-2 text-right">Kunjungan</th></tr></thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse ($topReferrers as $label => $total)
                            <tr class="transition-all duration-300 hover:bg-gray-800/50">
                                <td class="py-2 text-morph-400">{{ $label }}</td>
                                <td class="py-2 text-right font-semibold text-gray-200">{{ number_format($total) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="py-4 text-center text-gray-400">Belum ada data referrer.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            const labels30 = @json($visitsTrend['labels']);

            new Chart(document.getElementById('visitsTrend'), {
                type: 'line',
                data: {
                    labels: labels30,
                    datasets: [{
                        data: @json($visitsTrend['data']),
                        borderColor: '#78894a',
                        backgroundColor: 'rgba(120,137,74,0.15)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 0,
                    }],
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } } },
                },
            });

            new Chart(document.getElementById('regsTrend'), {
                type: 'bar',
                data: {
                    labels: labels30,
                    datasets: [{ data: @json($regsTrend['data']), backgroundColor: '#8b5cf6', borderRadius: 4 }],
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false }, ticks: { maxTicksLimit: 10 } } },
                },
            });

            new Chart(document.getElementById('devices'), {
                type: 'doughnut',
                data: {
                    labels: @json(array_keys($devices)),
                    datasets: [{
                        data: @json(array_values($devices)),
                        backgroundColor: ['#78894a', '#8b5cf6', '#ec4899'],
                        borderWidth: 0,
                    }],
                },
                options: { plugins: { legend: { position: 'bottom' } } },
            });

            new Chart(document.getElementById('browsers'), {
                type: 'bar',
                data: {
                    labels: @json(array_keys($browsers)),
                    datasets: [{ data: @json(array_values($browsers)), backgroundColor: '#4f8ef7', borderRadius: 4 }],
                },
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
                    datasets: [{ data: @json(array_values($hourly)), backgroundColor: '#78894a', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
        });
    </script>
</x-layouts.admin>
