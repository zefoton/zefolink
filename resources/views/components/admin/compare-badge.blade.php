@props(['c' => [], 'text' => ''])

@php
    $dir = $c['dir'] ?? 'flat';
    $pct = $c['pct'] ?? 0;
    $classes = $dir === 'up'
        ? 'bg-green-900/40 text-green-300 border border-green-700'
        : ($dir === 'down' ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-gray-700 text-gray-300');
    $arrow = $dir === 'up' ? '↑' : ($dir === 'down' ? '↓' : '—');
@endphp

<span class="badge mt-2 {{ $classes }}">
    {{ $arrow }} {{ number_format($pct, $pct == round($pct) ? 0 : 1) }}% {{ $text }}
</span>
