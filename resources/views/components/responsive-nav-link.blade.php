@props(['active'])

@php
$classes = ($active ?? false)
            ? 'sidebar-link sidebar-link-active w-full text-start'
            : 'sidebar-link w-full text-start';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
