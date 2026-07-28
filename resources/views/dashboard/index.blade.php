<x-layouts.dashboard title="Dashboard">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat label="Total Clicks" :value="number_format($summary['total'])" icon="chart" accent="brand" />
        <x-stat label="Clicks Hari Ini" :value="number_format($summary['today'])" icon="eye" accent="accent" />
        <x-stat label="Total Shortlink" :value="number_format($stats['shortlinks'])" icon="link" accent="green" />
        <x-stat label="Link Aktif" :value="number_format($stats['active'])" icon="globe" accent="blue" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-2">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold">Tren Klik (14 hari)</h2>
                <a href="{{ route('analytics.index') }}" class="text-sm font-medium text-brand-600 hover:underline">Lihat detail</a>
            </div>
            <canvas id="trendChart" height="110"></canvas>
        </div>

        <div class="card">
            <h2 class="mb-4 font-semibold">Top Links</h2>
            <div class="space-y-3">
                @forelse ($topLinks as $link)
                    <div class="flex items-center justify-between gap-2">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm text-brand-600">/{{ $link->short_code }}</p>
                            <p class="truncate text-xs text-gray-400">{{ $link->original_url }}</p>
                        </div>
                        <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300">{{ $link->click_count }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">Belum ada data.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-6 card">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="font-semibold">Link Terbaru</h2>
            <a href="{{ route('shortlinks.create') }}" class="btn-primary"><x-icon name="plus" /> Buat</a>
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
                        borderColor: '#6366f1',
                        backgroundColor: 'rgba(99,102,241,0.12)',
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
