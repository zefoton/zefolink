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
                <h2 class="font-semibold text-ink-100">Tren Klik (14 hari)</h2>
                <a href="{{ route('analytics.index') }}" class="text-sm font-medium text-ink-400 transition-colors duration-fast hover:text-ink-100">Lihat detail</a>
            </div>
            <canvas id="trendChart" height="110"></canvas>
        </div>

        <div class="organic-card">
            <h2 class="mb-4 font-semibold text-ink-100">Top Links</h2>
            <div class="space-y-3">
                @forelse ($topLinks as $link)
                    <div class="flex items-center justify-between gap-2 rounded-input bg-ink-900 p-3 shadow-hairline">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-ink-300">{{ $link->shortUrl() }}</p>
                            <p class="truncate text-xs text-ink-400">{{ $link->original_url }}</p>
                        </div>
                        <span class="badge">{{ number_format($link->click_count) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-ink-400">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 organic-card">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold text-ink-100">Link Terbaru</h2>
            <a href="{{ route('shortlinks.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Buat</a>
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
                        borderColor: '#B2D5FF',
                        backgroundColor: 'rgba(178,213,255,0.12)',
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
