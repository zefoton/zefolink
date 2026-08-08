<x-layouts.dashboard title="Analytics">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Semua Shortlink</h2>
            <p class="text-sm text-gray-400">Rangkuman analytics gabungan seluruh link kamu.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('analytics.export', ['format' => 'csv']) }}" class="btn-secondary"><x-icon name="file-down" class="h-4 w-4" /> CSV</a>
            <a href="{{ route('analytics.export', ['format' => 'pdf']) }}" class="btn-secondary"><x-icon name="file-text" class="h-4 w-4" /> PDF</a>
        </div>
    </div>

    @include('dashboard._charts', ['data' => $data, 'uid' => 'all'])

    <div class="mt-6 organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Distribusi Klik per Jam (0–23)</h2>
        <canvas id="hourlyChart" height="80"></canvas>
    </div>

    <div class="mt-6 organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Performa Semua Link</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Link</th><th class="py-2 text-right">Klik</th></tr></thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse ($topLinks as $link)
                        <tr class="transition-all duration-300 hover:bg-gray-800/50">
                            <td class="py-2"><a href="{{ route('shortlinks.analytics', $link) }}" class="font-mono text-morph-400 hover:text-morph-300 transition-colors">{{ $link->shortUrl() }}</a></td>
                            <td class="py-2 text-right font-semibold text-gray-200">{{ number_format($link->click_count) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-gray-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            new Chart(document.getElementById('hourlyChart'), {
                type: 'bar',
                data: {
                    labels: [...Array(24).keys()].map(h => h + ':00'),
                    datasets: [{ data: @json(array_values($data['hourly'])), backgroundColor: '#78894a', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
        });
    </script>
</x-layouts.dashboard>