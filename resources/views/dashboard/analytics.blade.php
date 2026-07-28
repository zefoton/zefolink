<x-layouts.dashboard title="Analytics">
    @include('dashboard._charts', ['data' => $data, 'uid' => 'all'])

    <div class="mt-6 card">
        <h2 class="mb-4 font-semibold">Distribusi Klik per Jam (0–23)</h2>
        <canvas id="hourlyChart" height="80"></canvas>
    </div>

    <div class="mt-6 card">
        <h2 class="mb-4 font-semibold">Performa Semua Link</h2>
        <table class="min-w-full text-sm">
            <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Link</th><th class="py-2 text-right">Klik</th></tr></thead>
            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse ($topLinks as $link)
                    <tr>
                        <td class="py-2"><a href="{{ route('shortlinks.analytics', $link) }}" class="font-mono text-brand-600 hover:underline">/{{ $link->short_code }}</a></td>
                        <td class="py-2 text-right font-semibold">{{ number_format($link->click_count) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="py-4 text-center text-gray-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';
            new Chart(document.getElementById('hourlyChart'), {
                type: 'bar',
                data: {
                    labels: [...Array(24).keys()].map(h => h + ':00'),
                    datasets: [{ data: @json(array_values($data['hourly'])), backgroundColor: '#6366f1', borderRadius: 4 }],
                },
                options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
            });
        });
    </script>
</x-layouts.dashboard>
