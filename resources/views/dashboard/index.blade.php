<x-layouts.dashboard title="Dashboard">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat label="Total Clicks" :value="number_format($summary['total'])" icon="chart" accent="brand" />
        <x-stat label="Clicks Hari Ini" :value="number_format($summary['today'])" icon="eye" accent="accent" />
        <x-stat label="Total Shortlink" :value="number_format($stats['shortlinks'])" icon="link" accent="green" />
        <x-stat label="Link Aktif" :value="number_format($stats['active'])" icon="globe" accent="blue" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold text-nature-800 dark:text-bio-100">Tren Klik (14 hari)</h2>
                <a href="{{ route('analytics.index') }}" class="text-sm font-medium text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-bio-100 transition-colors">Lihat detail</a>
            </div>
            <canvas id="trendChart" height="110"></canvas>
        </div>

        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Top Links</h2>
            <div class="space-y-3">
                @forelse ($topLinks as $link)
                    <div class="flex items-center justify-between gap-2 rounded-xl bg-white/60 p-3 backdrop-blur-sm dark:bg-gray-800/60 transition-all duration-300 hover:shadow-nature hover:scale-[1.01]">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-nature-600 dark:text-bio-300">{{ $link->shortUrl() }}</p>
                            <p class="truncate text-xs text-nature-500/70 dark:text-bio-400/70">{{ $link->original_url }}</p>
                        </div>
                        <span class="badge bg-nature-100 text-nature-700 dark:bg-nature-900/40 dark:text-nature-300">{{ number_format($link->click_count) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-nature-500/70 dark:text-bio-400/70">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 organic-card">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-nature-800 dark:text-bio-100">Link Terbaru</h2>
            <a href="{{ route('shortlinks.create') }}" class="btn-nature"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg> Buat</a>
        </div>
        @include('dashboard.shortlinks._table', ['shortlinks' => $recentLinks, 'paginate' => false])
    </div>

    @push('scripts')
    @endpush
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('trendChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: @json($trend['labels']),
                    datasets: [{
                        label: 'Clicks',
                        data: @json($trend['data']),
                        borderColor: '#78894a',
                        backgroundColor: 'rgba(149,163,90,0.12)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 2,
                    }],
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
                },
            });
        });
    </script>
</x-layouts.dashboard>
