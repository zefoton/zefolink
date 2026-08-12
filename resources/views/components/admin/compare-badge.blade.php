@props(['c' => [], 'text' => ''])

@php
    $dir = $c['dir'] ?? 'flat';
    $pct = $c['pct'] ?? 0;
    $classes = $dir === 'up'
        ? 'badge-success'
        : ($dir === 'down' ? 'badge-danger' : '');
    $arrow = $dir === 'up' ? '↑' : ($dir === 'down' ? '↓' : '—');
@endphp

<span class="badge mt-2 {{ $classes }}">
    {{ $arrow }} {{ number_format($pct, $pct == round($pct) ? 0 : 1) }}% {{ $text }}
</span>
