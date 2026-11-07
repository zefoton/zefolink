@props(['label', 'value', 'icon' => 'chart', 'accent' => 'brand'])

<div class="card p-5" data-stat-id="{{ $label }}">
    <div class="flex items-center justify-between gap-3 text-ink-400">
        <span class="text-xs font-medium">{{ $label }}</span>
        <x-icon :name="$icon" class="h-4 w-4 text-ink-500" />
    </div>
    <div class="mt-2 text-2xl font-semibold tracking-tight text-ink-50">{{ $value }}</div>
</div>
