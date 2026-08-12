@props(['active'])

@php
$classes = ($active ?? false)
            ? 'nav-link bg-ink-700/70 text-ink-50'
            : 'nav-link';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
