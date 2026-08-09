@props(['label', 'value', 'icon' => 'chart', 'accent' => 'brand'])

@php
    // Explicit map rather than interpolated class names, so Tailwind can see
    // every variant at build time and the safelist stays small.
    $tones = [
        'brand'  => 'bg-ice-300/12 text-ice-300',
        'morph'  => 'bg-ice-300/12 text-ice-300',
        'blue'   => 'bg-ice-300/12 text-ice-300',
        'accent' => 'bg-iris-200/12 text-iris-200',
        'purple' => 'bg-iris-200/12 text-iris-200',
        'green'  => 'bg-emerald-400/12 text-emerald-300',
        'red'    => 'bg-red-400/12 text-red-300',
        'amber'  => 'bg-amber-400/12 text-amber-300',
    ];
    $tone = $tones[$accent] ?? $tones['brand'];
@endphp

<div class="organic-card" data-stat-id="{{ $label }}">
    <div class="flex items-center gap-4">
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-input {{ $tone }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </div>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm text-ink-400">{{ $label }}</p>
            <p class="mt-0.5 text-2xl font-medium tracking-tightest text-ink-50">{{ $value }}</p>
        </div>
    </div>
</div>
