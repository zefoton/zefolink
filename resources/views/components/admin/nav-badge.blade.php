@props(['count' => 0, 'tone' => 'danger'])

@if ((int) $count > 0)
    <span class="ml-auto inline-flex h-5 min-w-[20px] items-center justify-center rounded-full px-1.5 text-[11px] font-semibold leading-none tabular-nums
        {{ $tone === 'warning' ? 'bg-amber-400/20 text-amber-200' : 'bg-red-500/25 text-red-200' }}"
          title="{{ $count }} butuh tindakan">{{ $count > 99 ? '99+' : $count }}</span>
@endif
