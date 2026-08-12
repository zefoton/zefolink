<x-layouts.dashboard title="Analytics">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-medium tracking-tightest text-ink-50">Semua Shortlink</h2>
            <p class="text-sm text-ink-400">Rangkuman analytics gabungan seluruh link kamu.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('analytics.export', ['format' => 'csv']) }}" class="btn-secondary"><x-icon name="file-down" class="h-4 w-4" /> CSV</a>
            <a href="{{ route('analytics.export', ['format' => 'pdf']) }}" class="btn-secondary"><x-icon name="file-text" class="h-4 w-4" /> PDF</a>
        </div>
    </div>

    @include('dashboard._charts', ['data' => $data, 'uid' => 'all'])

    <div class="mt-6 organic-card">
        <h2 class="mb-4 font-semibold text-ink-100">Distribusi Klik per Jam (0–23)</h2>
        <canvas id="hourlyChart" height="80"></canvas>
    </div>

    <div class="mt-6 organic-card">
        <h2 class="mb-4 font-semibold text-ink-100">Performa Semua Link</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead><tr class="text-left text-xs uppercase text-ink-400"><th class="py-2 font-medium">Link</th><th class="py-2 text-right font-medium">Klik</th></tr></thead>
                <tbody class="divide-y divide-ink-800">
                    @forelse ($topLinks as $link)
                        <tr class="transition-colors duration-fast hover:bg-ink-800/60">
                            <td class="py-2"><a href="{{ route('shortlinks.analytics', $link) }}" class="font-mono text-ice-300 transition-colors duration-fast hover:text-ice-200">{{ $link->shortUrl() }}</a></td>
                            <td class="py-2 text-right font-semibold text-ink-100">{{ number_format($link->click_count) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="py-4 text-center text-ink-400">Belum ada data.</td></tr>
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
                    datasets: [{ data: @json(array_values($data['hourly'])), backgroundColor: '#B2D5FF', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
        });
    </script>
</x-layouts.dashboard>