@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-card bg-emerald-500/10 px-4 py-3 text-sm text-emerald-300 shadow-[inset_0_0_0_1px_rgba(52,211,153,0.20)]']) }}>
        {{ $status }}
    </div>
@endif
