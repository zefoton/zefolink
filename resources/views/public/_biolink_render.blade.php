@php
    $dark = $biolink->theme_mode === 'dark';
    $bg = $biolink->background_gradient ?: $biolink->background_color;
    $items = $biolink->visibleItems ?? $biolink->items->where('is_visible', true);

    $displayName = $biolink->display_name;
    $hasName = trim((string) $displayName) !== '';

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

    // In preview mode link straight to the target so no click is recorded.
    $target = fn ($item) => (isset($preview) && $preview) ? $item->url : route('biolink.item.click', $item);

    $alignLeft = ($biolink->buttons_align ?? 'center') === 'left';
    $headerAlign = $alignLeft ? 'items-start text-left' : 'items-center text-center';
    $rowAlign = $alignLeft ? 'justify-start' : 'justify-center';
    $cardLayout = $alignLeft ? 'justify-start text-left' : 'justify-center text-center';

    // Every variant carries border-2 (transparent unless outlined) so all
    // buttons share the exact same height — no 4px jump between styles.
    $base = 'flex w-full min-w-0 items-center gap-3 border-2 px-5 py-3.5 text-sm font-semibold transition hover:scale-[1.02] hover:shadow-md';
    $style = match ($biolink->button_style) {
        'outline' => ($dark ? 'border-white/40 text-white' : 'border-gray-900 text-gray-900').' rounded-xl bg-transparent',
        'gradient' => 'border-transparent rounded-xl bg-gradient-to-r from-ice-400 to-iris-300 text-ink-950 shadow',
        'rounded' => ($dark ? 'border-transparent bg-white text-gray-900' : 'border-transparent bg-gray-900 text-white').' rounded-full shadow',
        default => ($dark ? 'border-transparent bg-white/10 text-white backdrop-blur' : 'border-transparent bg-white text-gray-900 shadow').' rounded-xl',
    };
    $textSoft = $dark ? 'text-gray-300' : 'text-gray-600';
    $card = $dark ? 'bg-white/10 text-white backdrop-blur border-white/10' : 'bg-white text-gray-900 shadow border-gray-900/10';

    // Group consecutive social buttons into a single horizontal row.
    $chunks = [];
    $buffer = [];
    foreach ($items as $item) {
        if ($item->type === 'social') {
            $buffer[] = $item;
            continue;
        }
        if ($buffer) {
            $chunks[] = ['kind' => 'socials', 'items' => $buffer];
            $buffer = [];
        }
        if (in_array($item->type, ['link', 'contact', 'donate'], true)) {
            $chunks[] = ['kind' => $item->type, 'item' => $item];
        }
    }
    if ($buffer) {
        $chunks[] = ['kind' => 'socials', 'items' => $buffer];
    }
@endphp
@if ($fontLink)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ $fontLink }}">
@endif
<div class="min-h-screen w-full px-4 py-12" style="background: {{ $bg }}; font-family: {{ $fontFamily }};">
    <div class="mx-auto flex max-w-md flex-col {{ $headerAlign }}">
        <div class="mb-5 h-24 w-24 shrink-0 overflow-hidden rounded-full shadow-lg ring-4 {{ $dark ? 'bg-white/10 ring-white/15' : 'bg-gray-100 ring-gray-900/10' }}">
            @if ($biolink->profile_image)
                <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="{{ $displayName ?: $biolink->username }}" loading="lazy" class="h-full w-full rounded-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center rounded-full bg-gradient-to-br from-ice-400 to-iris-300 text-3xl font-bold text-ink-950">
                    {{ strtoupper(substr($displayName ?: $biolink->username, 0, 1)) }}
                </div>
            @endif
        </div>

        @if ($hasName)
            <h1 class="max-w-full break-words text-xl font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $displayName }}</h1>
            <p class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 font-mono text-xs {{ $dark ? 'bg-white/10 text-gray-200' : 'bg-gray-900/5 text-gray-600' }}">&#64;{{ $biolink->username }}</p>
        @else
            <h1 class="max-w-full break-words text-xl font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">&#64;{{ $biolink->username }}</h1>
        @endif

        @if ($biolink->bio)
            <p class="mt-3 max-w-sm text-sm leading-relaxed {{ $dark ? 'text-gray-200' : 'text-gray-600' }}">{{ $biolink->bio }}</p>
        @endif

        <div class="mt-8 w-full space-y-5">
            @foreach ($chunks as $chunk)
                @if ($chunk['kind'] === 'socials')
                    <div class="flex flex-wrap gap-2.5 {{ $rowAlign }}">
                        @foreach ($chunk['items'] as $item)
                            @php $content = is_array($item->content) ? $item->content : []; @endphp
                            <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                               class="flex h-12 w-12 items-center justify-center rounded-full transition hover:scale-110 {{ $dark ? 'bg-white/10 text-white hover:bg-white/15' : 'bg-white text-gray-900 shadow hover:bg-gray-50' }}"
                               style="color: {{ $item->icon_color ?: ($dark ? '#fff' : '#111827') }}" title="{{ $item->title }}">
                                <x-icon :name="$content['platform'] ?? 'link'" class="h-5 w-5" />
                            </a>
                        @endforeach
                    </div>
                    @continue
                @endif

                @php $item = $chunk['item']; $content = is_array($item->content) ? $item->content : []; @endphp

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
                    <div class="w-full rounded-2xl border p-4 text-left {{ $card }}">
                        @if ($item->title)
                            <p class="mb-3 text-sm font-bold {{ $dark ? 'text-white' : 'text-gray-900' }}">{{ $item->title }}</p>
                        @endif
                        <div class="space-y-2.5">
                            @forelse ($rows as [$icon, $label, $href])
                                @if ($href)
                                    <a href="{{ $href }}" class="flex items-center gap-2.5 text-sm {{ $dark ? 'text-gray-200' : 'text-gray-700' }} hover:underline">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $dark ? 'bg-white/10' : 'bg-gray-900/5' }}"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </a>
                                @else
                                    <div class="flex items-center gap-2.5 text-sm {{ $dark ? 'text-gray-200' : 'text-gray-700' }}">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full {{ $dark ? 'bg-white/10' : 'bg-gray-900/5' }}"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </div>
                                @endif
                            @empty
                                <p class="text-sm {{ $textSoft }}">Belum ada data kontak.</p>
                            @endforelse
                        </div>
                    </div>
                    @continue
                @endif

                {{-- Donate button --}}
                @if ($item->type === 'donate')
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="{{ $base }} {{ $cardLayout }} rounded-xl border-transparent bg-gradient-to-r from-ice-400 to-iris-300 text-ink-950 shadow">
                        <span class="flex w-5 shrink-0 justify-center"><x-icon name="heart" class="h-5 w-5" /></span>
                        <span class="min-w-0 truncate" title="{{ $item->title }}">{{ $item->title }}</span>
                    </a>
                    @continue
                @endif

                {{-- Link card --}}
                <a href="{{ $target($item) }}" target="_blank" rel="noopener" class="{{ $base }} {{ $style }} {{ $cardLayout }}" title="{{ $item->title }}">
                    <span class="flex w-5 shrink-0 justify-center" style="color: {{ $item->icon_color }}"><x-icon :name="$item->icon ?: 'link'" class="h-5 w-5" /></span>
                    <span class="min-w-0 truncate">{{ $item->title }}</span>
                </a>
            @endforeach

            @if (count($chunks) === 0)
                <p class="text-sm {{ $textSoft }}">Belum ada link.</p>
            @endif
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
