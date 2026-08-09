@php
    $dark = $biolink->theme_mode === 'dark';
    $bg = $biolink->background_gradient ?: $biolink->background_color;
    $items = $biolink->visibleItems ?? $biolink->items->where('is_visible', true);

    $fonts = [
        'sans' => 'Inter, ui-sans-serif, system-ui, -apple-system, sans-serif',
        'serif' => '"Playfair Display", ui-serif, Georgia, serif',
        'mono' => '"JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace',
        'poppins' => '"Poppins", ui-sans-serif, system-ui, sans-serif',
        'jakarta' => '"Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif',
    ];
    $fontFamily = $fonts[$biolink->font_family ?? 'sans'] ?? $fonts['sans'];

    $fontLink = match ($biolink->font_family ?? 'sans') {
        'serif' => 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&display=swap',
        'mono' => 'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap',
        'poppins' => 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap',
        'jakarta' => 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap',
        default => null,
    };

    // Convert watch/share URLs into embeddable iframe srcs. Returns null when
    // the URL is not a known embeddable platform.
    $embedSrc = function (string $url): ?string {
        if (preg_match('#youtube\.com/watch\?v=([A-Za-z0-9_-]{6,})#', $url, $m) || preg_match('#youtu\.be/([A-Za-z0-9_-]{6,})#', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[1];
        }
        if (preg_match('#youtube\.com/(shorts|embed)/([A-Za-z0-9_-]{6,})#', $url, $m)) {
            return 'https://www.youtube.com/embed/'.$m[2];
        }
        if (preg_match('#vimeo\.com/(\d+)#', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }
        if (preg_match('#tiktok\.com/@[^/]+/video/(\d+)#', $url, $m)) {
            return 'https://www.tiktok.com/embed/v2/'.$m[1];
        }
        return null;
    };

    $target = function ($item) {
        return (isset($preview) && $preview) ? $item->url : route('biolink.item.click', $item);
    };

    $base = 'flex w-full items-center gap-3 px-5 py-3.5 text-sm font-semibold transition hover:scale-[1.02] hover:shadow-md';
    $style = match ($biolink->button_style) {
        'outline' => ($dark ? 'border border-white/40 text-white' : 'border-2 border-gray-900 text-gray-900').' rounded-xl bg-transparent',
        'gradient' => 'rounded-xl bg-gradient-to-r from-ice-400 to-iris-300 text-ink-950 shadow',
        'rounded' => ($dark ? 'bg-white text-gray-900' : 'bg-gray-900 text-white').' rounded-full shadow',
        default => ($dark ? 'bg-white/10 text-white backdrop-blur' : 'bg-white text-gray-900 shadow').' rounded-xl',
    };
    $textSoft = $dark ? 'text-gray-300' : 'text-gray-600';
    $card = $dark ? 'bg-white/10 text-white backdrop-blur' : 'bg-white text-gray-900 shadow';
@endphp
@if ($fontLink)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ $fontLink }}">
@endif
<div class="min-h-screen w-full px-4 py-12" style="background: {{ $bg }}; font-family: {{ $fontFamily }};">
    <div class="mx-auto flex max-w-md flex-col items-center text-center">
        <div class="mb-4 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-ice-400 to-iris-300 text-3xl font-bold text-ink-950 shadow-lg ring-4 ring-white/40">
            @if ($biolink->profile_image)
                <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="{{ $biolink->display_name ?? $biolink->username }}" loading="lazy" class="h-full w-full rounded-full object-cover">
            @else
                {{ strtoupper(substr($biolink->display_name ?: $biolink->username, 0, 1)) }}
            @endif
        </div>
        <h1 class="text-xl font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $biolink->display_name ?: '@'.$biolink->username }}</h1>
        <p class="text-sm {{ $textSoft }}">&#64;{{ $biolink->username }}</p>
        @if ($biolink->bio)
            <p class="mt-3 max-w-sm text-sm {{ $dark ? 'text-gray-200' : 'text-gray-600' }}">{{ $biolink->bio }}</p>
        @endif

        <div class="mt-8 w-full">
            @forelse ($items as $item)
                @php
                    $content = is_array($item->content) ? $item->content : [];
                    $linkable = in_array($item->type, ['link', 'social', 'product', 'donate'], true);
                @endphp

                {{-- Social media buttons render as a centered icon row --}}
                @if ($item->type === 'social')
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="mb-3 inline-flex h-12 w-12 items-center justify-center rounded-full transition hover:scale-110 {{ $dark ? 'bg-white/10 text-white' : 'bg-white text-gray-900 shadow' }}"
                       style="color: {{ $item->icon_color ?: ($dark ? '#fff' : '#111827') }}" title="{{ $item->title }}">
                        <x-icon :name="$content['platform'] ?? 'link'" class="h-5 w-5" />
                    </a>
                    @continue
                @endif

                {{-- Video embed --}}
                @if ($item->type === 'video' && $embedSrc($item->url ?? ''))
                    <div class="mb-4 w-full">
                        <p class="mb-2 text-sm font-semibold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</p>
                        <div class="aspect-video w-full overflow-hidden rounded-xl shadow">
                            <iframe src="{{ $embedSrc($item->url) }}" class="h-full w-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                    @continue
                @endif

                {{-- Image gallery --}}
                @if ($item->type === 'gallery')
                    @php
                        $images = array_values(array_filter($content['images'] ?? []));
                    @endphp
                    @if ($images)
                        <div class="mb-4 w-full">
                            @if ($item->title)
                                <p class="mb-2 text-sm font-semibold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</p>
                            @endif
                            <div class="grid grid-cols-2 gap-2">
                                @foreach ($images as $img)
                                    <a href="{{ $img }}" target="_blank" rel="noopener nofollow" class="overflow-hidden rounded-xl">
                                        <img src="{{ $img }}" alt="{{ $item->title }}" loading="lazy" class="aspect-square w-full object-cover transition hover:scale-105">
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @continue
                @endif

                {{-- Contact card --}}
                @if ($item->type === 'contact')
                    @php
                        $rows = collect([
                            $content['email'] ? ['mail', $content['email'], 'mailto:'.$content['email']] : null,
                            $content['phone'] ? ['phone', $content['phone'], 'tel:'.preg_replace('/[^0-9+]/', '', $content['phone'])] : null,
                            $content['whatsapp'] ? ['whatsapp', 'WhatsApp: '.$content['whatsapp'], 'https://wa.me/'.preg_replace('/[^0-9]/', '', $content['whatsapp'])] : null,
                            $content['address'] ? ['map-pin', $content['address'], null] : null,
                        ])->filter()->all();
                    @endphp
                    <div class="mb-4 w-full rounded-2xl p-4 text-left {{ $card }}">
                        <p class="mb-3 text-sm font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</p>
                        <div class="space-y-2">
                            @foreach ($rows as [$icon, $label, $href])
                                @if ($href)
                                    <a href="{{ $href }}" class="flex items-center gap-2 text-sm {{ $dark ? 'text-gray-200' : 'text-gray-700' }} hover:underline">
                                        <x-icon :name="$icon" class="h-4 w-4 shrink-0" /> <span class="truncate">{{ $label }}</span>
                                    </a>
                                @else
                                    <div class="flex items-center gap-2 text-sm {{ $dark ? 'text-gray-200' : 'text-gray-700' }}">
                                        <x-icon :name="$icon" class="h-4 w-4 shrink-0" /> <span class="truncate">{{ $label }}</span>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        @if (! $rows)
                            <p class="text-sm {{ $textSoft }}">Belum ada data kontak.</p>
                        @endif
                    </div>
                    @continue
                @endif

                {{-- Product showcase --}}
                @if ($item->type === 'product')
                    @php
                        $price = $content['price'] ?? null;
                        $currency = strtoupper($content['currency'] ?? 'IDR');
                        $priceLabel = $price !== null
                            ? ($currency === 'IDR' ? 'Rp '.number_format((float) $price, 0, ',', '.') : $currency.' '.number_format((float) $price, 2))
                            : null;
                    @endphp
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener" class="mb-4 block w-full overflow-hidden rounded-2xl {{ $card }}">
                        @if (! empty($content['image']))
                            <img src="{{ $content['image'] }}" alt="{{ $item->title }}" loading="lazy" class="aspect-[16/9] w-full object-cover">
                        @endif
                        <div class="flex items-center justify-between gap-3 p-4 text-left">
                            <div class="min-w-0">
                                <p class="truncate font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</p>
                                @if ($priceLabel)
                                    <p class="text-sm font-semibold {{ $dark ? 'text-gray-300' : 'text-gray-600' }}">{{ $priceLabel }}</p>
                                @endif
                            </div>
                            <span class="shrink-0 rounded-lg bg-gradient-to-r from-ice-400 to-iris-300 px-3 py-1.5 text-xs font-semibold text-ink-950">Beli</span>
                        </div>
                    </a>
                    @continue
                @endif

                {{-- Donate button --}}
                @if ($item->type === 'donate')
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="{{ $base }} mb-3 rounded-2xl bg-gradient-to-r from-ice-400 to-iris-300 text-ink-950 shadow hover:scale-[1.02]">
                        <span class="text-lg"><x-icon name="heart" class="h-5 w-5 inline" /></span>
                        <span class="flex-1">{{ $item->title }}</span>
                    </a>
                    @continue
                @endif

                {{-- Default: link card --}}
                <a href="{{ $target($item) }}" target="_blank" rel="noopener" class="{{ $base }} {{ $style }}">
                    @if ($item->icon)
                        <span class="text-lg" style="color: {{ $item->icon_color }}"><x-icon :name="$item->icon" class="h-5 w-5 inline" /></span>
                    @else
                        <span class="text-lg" style="color: {{ $item->icon_color }}"><x-icon name="link" class="h-5 w-5 inline" /></span>
                    @endif
                    <span class="flex-1">{{ $item->title }}</span>
                </a>
            @empty
                <p class="text-sm {{ $textSoft }}">Belum ada link.</p>
            @endforelse
        </div>

        <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
           class="mt-8 inline-flex items-center gap-1.5 text-xs font-medium {{ $dark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700' }} transition-colors duration-fast">
            <x-icon name="heart" class="h-3.5 w-3.5" /> Dukung BeznLink
        </a>

        <a href="{{ url('/') }}" class="mt-2 text-xs text-gray-400">
            <img src="{{ asset('img/logo.png') }}" alt="BeznLink" class="inline h-4 w-4 object-contain -mt-0.5" /> Powered by BeznLink
        </a>
    </div>
</div>
