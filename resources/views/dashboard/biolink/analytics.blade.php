<x-layouts.dashboard title="Biolink Analytics">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Biolink @{{ $biolink->username }}</h2>
            <p class="text-sm text-gray-400">{{ $biolink->publicUrl() }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('biolink.analytics.export', ['format' => 'csv']) }}" class="btn-secondary"><x-icon name="file-down" class="h-4 w-4" /> CSV</a>
            <a href="{{ route('biolink.analytics.export', ['format' => 'pdf']) }}" class="btn-secondary"><x-icon name="file-text" class="h-4 w-4" /> PDF</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat label="Profile Views" :value="number_format($data['views'])" icon="eye" accent="brand" />
        <x-stat label="Total Klik Link" :value="number_format($data['summary']['total'])" icon="link" accent="accent" />
        <x-stat label="Klik Hari Ini" :value="number_format($data['summary']['today'])" icon="chart" accent="green" />
        <x-stat label="Klik Bulan Ini" :value="number_format($data['summary']['month'])" icon="globe" accent="blue" />
    </div>

    <div class="mt-6 card">
        <h2 class="mb-4 font-semibold">Tren Klik (14 hari)</h2>
        <canvas id="bioTrend" height="90"></canvas>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card">
            <h2 class="mb-4 font-semibold">Perangkat</h2>
            <canvas id="bioDevices" height="180"></canvas>
        </div>
        <div class="card">
            <h2 class="mb-4 font-semibold">Link Teratas</h2>
            <div class="space-y-3">
                @forelse ($topItems as $item)
                    <div class="flex items-center justify-between gap-2">
                        <span class="truncate">{{ $item->icon }} {{ $item->title }}</span>
                        <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">{{ $item->click_count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const C = window.beznChartColors;
            const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            new Chart(document.getElementById('bioTrend'), {
                type: 'line',
                data: { labels: @json($data['trend']['labels']), datasets: [{ data: @json($data['trend']['data']), borderColor: '#ec4899', backgroundColor: 'rgba(236,72,153,0.12)', fill: true, tension: 0.35, pointRadius: 2 }] },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
            new Chart(document.getElementById('bioDevices'), {
                type: 'doughnut',
                data: { labels: @json($data['devices']->pluck('label')), datasets: [{ data: @json($data['devices']->pluck('total')), backgroundColor: C }] },
                options: { plugins: { legend: { position: 'bottom' } }, cutout: '60%' },
            });
        });
    </script>
</x-layouts.dashboard>
