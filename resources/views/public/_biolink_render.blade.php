@php
    $items = collect($biolink->visibleItems ?? $biolink->items->where('is_visible', true));
    $displayName = $biolink->display_name;
    $hasName = trim((string) $displayName) !== '';
    $socials = $items->where('type', 'social')->values();
    $cards = $items->whereIn('type', ['link', 'contact'])->values();
    $target = fn ($item) => (isset($preview) && $preview) ? $item->url : route('biolink.item.click', $item);
@endphp

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">

<div class="relative min-h-screen w-full overflow-hidden px-4 py-12 bg-ink-950 font-['Poppins'] text-ink-50">
    <div class="relative mx-auto flex max-w-md flex-col items-center text-center">
        <div class="mb-5 h-24 w-24 shrink-0 overflow-hidden rounded-full border-2 border-ink-700 bg-ink-800">
            @if ($biolink->profile_image)
                <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="{{ $displayName ?: $biolink->username }}" loading="lazy" class="h-full w-full rounded-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center rounded-full text-3xl font-bold bg-ink-800 text-ink-100">
                    {{ strtoupper(substr($displayName ?: $biolink->username, 0, 1)) }}
                </div>
            @endif
        </div>

        @if ($hasName)
            <h1 class="max-w-full break-words text-xl font-bold text-ink-50">{{ $displayName }}</h1>
            <p class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 font-mono text-xs bg-ink-900 border border-ink-800 text-ink-400">&#64;{{ $biolink->username }}</p>
        @else
            <h1 class="max-w-full break-words text-xl font-bold text-ink-50">&#64;{{ $biolink->username }}</h1>
        @endif

        @if ($biolink->bio)
            <p class="mt-3 max-w-sm text-sm leading-relaxed text-ink-300">{{ $biolink->bio }}</p>
        @endif

        @if ($socials->count() > 0)
            <div class="mt-6 flex flex-wrap justify-center gap-2.5">
                @foreach ($socials as $item)
                    @php $content = is_array($item->content) ? $item->content : []; @endphp
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="flex h-11 w-11 items-center justify-center rounded-full border border-ink-800 bg-ink-900 text-ink-200 transition-colors hover:bg-ink-800 hover:text-white"
                       title="{{ $item->title }}">
                        <x-icon :name="$content['platform'] ?? 'link'" class="h-4 w-4" />
                    </a>
                @endforeach
            </div>
        @endif

        <div class="mt-6 w-full space-y-4">
            @forelse ($cards as $item)
                @php $content = is_array($item->content) ? $item->content : []; @endphp

                @if ($item->type === 'contact')
                    @php
                        $rows = collect([
                            $content['email'] ? ['mail', $content['email'], 'mailto:'.$content['email']] : null,
                            $content['phone'] ? ['phone', $content['phone'], 'tel:'.preg_replace('/[^0-9+]/', '', $content['phone'])] : null,
                            $content['whatsapp'] ? ['whatsapp', 'WhatsApp: '.$content['whatsapp'], 'https://wa.me/'.preg_replace('/[^0-9]/', '', $content['whatsapp'])] : null,
                            $content['address'] ? ['map-pin', $content['address'], null] : null,
                        ])->filter()->all();
                    @endphp
                    <div class="w-full rounded-xl border border-ink-800 bg-ink-900 p-4 text-left">
                        @if ($item->title)
                            <p class="mb-3 text-sm font-semibold text-ink-100">{{ $item->title }}</p>
                        @endif
                        <div class="space-y-2.5">
                            @forelse ($rows as [$icon, $label, $href])
                                @if ($href)
                                    <a href="{{ $href }}" class="flex items-center gap-2.5 text-xs text-ink-300 hover:text-white">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-ink-800 bg-ink-800 text-ink-300"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </a>
                                @else
                                    <div class="flex items-center gap-2.5 text-xs text-ink-300">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border border-ink-800 bg-ink-800 text-ink-300"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </div>
                                @endif
                            @empty
                                <p class="text-xs text-ink-500">Belum ada data kontak.</p>
                            @endforelse
                        </div>
                    </div>
                    @continue
                @endif

                <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                   class="flex w-full items-center justify-center gap-2.5 rounded-xl border border-ink-800 bg-ink-900 px-5 py-3.5 text-sm font-medium text-ink-100 transition-colors hover:border-ink-700 hover:bg-ink-800"
                   title="{{ $item->title }}">
                    <span class="flex w-4 shrink-0 justify-center"><x-icon :name="$item->icon ?: 'link'" class="h-4 w-4" /></span>
                    <span class="min-w-0 truncate">{{ $item->title }}</span>
                </a>
            @empty
                <p class="text-xs text-ink-500">Belum ada link.</p>
            @endforelse
        </div>

        <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
           class="mt-8 inline-flex items-center gap-1.5 text-xs font-medium text-ink-400 transition-colors duration-fast hover:text-ink-200">
            <x-icon name="heart" class="h-3.5 w-3.5" /> Dukung mysrc.me
        </a>

        <a href="{{ url('/') }}" class="mt-2 text-xs text-ink-500">
            <img src="{{ asset('img/logo.png') }}" alt="mysrc.me" class="inline h-4 w-4 object-contain -mt-0.5" /> Powered by mysrc.me
        </a>

        <p class="mt-1 text-[11px] text-ink-500">
            Link Shortener &amp; Bio Link by <a href="https://zefoton.com" target="_blank" rel="noopener noreferrer" class="underline hover:text-ink-300">Zefoton Technologies</a>
        </p>
    </div>
</div>
