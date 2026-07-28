@props(['label', 'value', 'icon' => 'chart', 'accent' => 'brand'])

<div class="card flex items-center gap-4">
    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-{{ $accent }}-100 text-{{ $accent }}-600 dark:bg-{{ $accent }}-900/40 dark:text-{{ $accent }}-300">
        <x-icon :name="$icon" class="h-6 w-6" />
    </div>
    <div>
        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>
        <p class="text-2xl font-bold">{{ $value }}</p>
    </div>
</div>
