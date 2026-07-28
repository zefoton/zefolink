@props(['label', 'value', 'icon' => 'chart', 'accent' => 'brand'])

<div class="organic-card dashboard-stat proximity-element" x-data="{ hover: false }" data-stat-id="{{ $label }}">
    <div class="flex items-center gap-4">
        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-{{ $accent }}-100 to-{{ $accent }}-200 text-{{ $accent }}-600 dark:from-{{ $accent }}-900/40 dark:to-{{ $accent }}-800/40 dark:text-{{ $accent }}-300 shadow-sm transition-all duration-500">
            <x-icon :name="$icon" class="h-6 w-6" />
        </div>
        <div class="flex-1">
            <p class="text-sm font-medium text-nature-600 dark:text-bio-300">{{ $label }}</p>
            <p class="text-2xl font-bold text-gradient-morph">{{ $value }}</p>
        </div>
    </div>
</div>
