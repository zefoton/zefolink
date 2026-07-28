@php
    $dark = $biolink->theme_mode === 'dark';
    $bg = $biolink->background_gradient ?: $biolink->background_color;
    $items = $biolink->visibleItems ?? $biolink->items->where('is_visible', true);
@endphp
<div class="min-h-screen w-full px-4 py-12" style="background: {{ $bg }};">
    <div class="mx-auto flex max-w-md flex-col items-center text-center">
        <div class="mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-morph-500 to-brand-500 text-3xl font-bold text-white shadow-lg ring-4 ring-white/40">
            @if ($biolink->profile_image)
                <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="{{ $biolink->display_name ?? $biolink->username }}" class="h-full w-full rounded-full object-cover">
            @else
                {{ strtoupper(substr($biolink->display_name ?: $biolink->username, 0, 1)) }}
            @endif
        </div>
        <h1 class="text-xl font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $biolink->display_name ?: '@'.$biolink->username }}</h1>
        <p class="text-sm {{ $dark ? 'text-gray-300' : 'text-gray-500' }}">&#64;{{ $biolink->username }}</p>
        @if ($biolink->bio)
            <p class="mt-3 max-w-sm text-sm {{ $dark ? 'text-gray-200' : 'text-gray-600' }}">{{ $biolink->bio }}</p>
        @endif

        <div class="mt-8 w-full space-y-3">
            @forelse ($items as $item)
                @php
                    $base = 'flex w-full items-center gap-3 px-5 py-3.5 text-sm font-semibold transition hover:scale-[1.02] hover:shadow-md';
                    $style = match ($biolink->button_style) {
                        'outline' => ($dark ? 'border border-white/40 text-white' : 'border-2 border-gray-900 text-gray-900').' rounded-xl bg-transparent',
                        'gradient' => 'rounded-xl bg-gradient-to-r from-morph-500 to-brand-500 text-white shadow',
                        'rounded' => ($dark ? 'bg-white text-gray-900' : 'bg-gray-900 text-white').' rounded-full shadow',
                        default => ($dark ? 'bg-white/10 text-white backdrop-blur' : 'bg-white text-gray-900 shadow').' rounded-xl',
                    };
                @endphp
                <a href="{{ isset($preview) && $preview ? $item->url : route('biolink.item.click', $item) }}"
                   target="_blank" rel="noopener" class="{{ $base }} {{ $style }}">
                     @if ($item->icon)
                     <span class="text-lg" style="color: {{ $item->icon_color }}">{{ $item->icon }}</span>
                 @else
                     <span class="text-lg" style="color: {{ $item->icon_color }}"><x-icon name="link" class="h-5 w-5 inline" /></span>
                 @endif
                    <span class="flex-1">{{ $item->title }}</span>
                </a>
            @empty
                <p class="text-sm {{ $dark ? 'text-gray-300' : 'text-gray-500' }}">Belum ada link.</p>
            @endforelse
        </div>

        <a href="{{ url('/') }}" class="mt-10 text-xs {{ $dark ? 'text-gray-400' : 'text-gray-400' }}">
            <x-icon name="zap" class="inline h-3 w-3 mr-1" /> Powered by BeznLink
        </a>
    </div>
</div>