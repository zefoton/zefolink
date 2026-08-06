{{-- Expects: $data with trend, devices, browsers, os, countries, referrers. $uid unique prefix. --}}
@php($uid = $uid ?? 'a')

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="organic-card text-center">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Total</p>
        <p class="text-2xl font-bold text-gray-100">{{ number_format($data['summary']['total']) }}</p>
    </div>
    <div class="organic-card text-center">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Hari Ini</p>
        <p class="text-2xl font-bold text-gray-100">{{ number_format($data['summary']['today']) }}</p>
    </div>
    <div class="organic-card text-center">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Minggu Ini</p>
        <p class="text-2xl font-bold text-gray-100">{{ number_format($data['summary']['week']) }}</p>
    </div>
    <div class="organic-card text-center">
        <p class="text-xs text-gray-400 uppercase tracking-wider">Bulan Ini</p>
        <p class="text-2xl font-bold text-gray-100">{{ number_format($data['summary']['month']) }}</p>
    </div>
</div>

<div class="mt-6 organic-card">
    <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Tren Klik</h2>
    <canvas id="{{ $uid }}Trend" height="90"></canvas>
</div>

<div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
    <div class="organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Perangkat</h2>
        <canvas id="{{ $uid }}Devices" height="180"></canvas>
    </div>
    <div class="organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Browser</h2>
        <canvas id="{{ $uid }}Browsers" height="180"></canvas>
    </div>
    @isset($data['os'])
    <div class="organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Sistem Operasi</h2>
        <canvas id="{{ $uid }}Os" height="180"></canvas>
    </div>
    @endisset
    <div class="organic-card">
        <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Negara Teratas</h2>
        @forelse ($data['countries'] as $c)
            <div class="mb-2">
                <div class="flex justify-between text-sm"><span class="text-gray-300">{{ $c->label }}</span><span class="font-semibold text-gray-100">{{ $c->total }}</span></div>
                <div class="mt-1 h-2 rounded-full bg-gray-700">
                    <div class="h-2 rounded-full bg-nature-500" style="width: {{ $data['countries']->max('total') ? ($c->total / $data['countries']->max('total') * 100) : 0 }}%"></div>
                </div>
            </div>
        @empty
            <p class="text-sm text-gray-400">Belum ada data.</p>
        @endforelse
    </div>
</div>

<div class="mt-6 organic-card">
    <h2 class="mb-4 font-semibold text-nature-800 dark:text-bio-100">Sumber Referrer</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Domain</th><th class="py-2 text-right">Klik</th></tr></thead>
            <tbody class="divide-y divide-gray-700">
                @forelse ($data['referrers'] as $r)
                    <tr><td class="py-2 text-gray-300">{{ $r->label === 'Unknown' ? 'Direct / Unknown' : $r->label }}</td><td class="py-2 text-right font-semibold text-gray-100">{{ $r->total }}</td></tr>
                @empty
                    <tr><td colspan="2" class="py-4 text-center text-gray-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const C = window.beznChartColors;
        const gridColor = document.documentElement.classList.contains('dark') ? 'rgba(255,255,255,0.06)' : 'rgba(0,0,0,0.06)';

        new Chart(document.getElementById('{{ $uid }}Trend'), {
            type: 'line',
            data: { labels: @json($data['trend']['labels']), datasets: [{ data: @json($data['trend']['data']), borderColor: '#78894a', backgroundColor: 'rgba(120,137,74,0.12)', fill: true, tension: 0.35, pointRadius: 2 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
        });

        const doughnut = (id, labels, data) => new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: { labels, datasets: [{ data, backgroundColor: C }] },
            options: { plugins: { legend: { position: 'bottom' } }, cutout: '60%' },
        });
        doughnut('{{ $uid }}Devices', @json($data['devices']->pluck('label')), @json($data['devices']->pluck('total')));

        new Chart(document.getElementById('{{ $uid }}Browsers'), {
            type: 'bar',
            data: { labels: @json($data['browsers']->pluck('label')), datasets: [{ data: @json($data['browsers']->pluck('total')), backgroundColor: '#95a35a', borderRadius: 6 }] },
            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: gridColor } }, x: { grid: { display: false } } } },
        });

        @isset($data['os'])
        doughnut('{{ $uid }}Os', @json($data['os']->pluck('label')), @json($data['os']->pluck('total')));
        @endisset
    });
</script>