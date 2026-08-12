@use('App\Support\BiolinkTheme')

@php
    $dark = $biolink->theme_mode === 'dark';
    $theme = $biolink->theme ?? 'classic';

    // ----- Resolved colors: user pickers override sane per-theme defaults -----
    $bgColor = $biolink->background_color ?: BiolinkTheme::defaultBackground($biolink);
    $secondary = $biolink->secondary_color ?: BiolinkTheme::defaultSecondary($biolink);
    $btnColor = $biolink->button_color ?: BiolinkTheme::defaultButton($biolink);
    $btnText = $biolink->button_text_color ?: BiolinkTheme::autoButtonText($btnColor);
    $textColor = $biolink->text_color ?: BiolinkTheme::defaultText($biolink);
    // Secondary text derives from the font color toward the page background so
    // it stays readable on both light and dark pages.
    $mutedColor = BiolinkTheme::mix($textColor, $bgColor, 0.45);

    $items = collect($biolink->visibleItems ?? $biolink->items->where('is_visible', true));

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

    // ----- Theme background -----
    $bgStyle = match ($theme) {
        'gradient' => "linear-gradient(160deg, {$bgColor} 0%, {$secondary} 100%)",
        'minimal' => "radial-gradient(120% 55% at 50% -12%, ".BiolinkTheme::rgba($secondary, 0.30).", transparent 60%), {$bgColor}",
        default => $bgColor,
    };

    // Decorative overlays for the organic themes.
    $deco = '';
    if ($theme === 'morph') {
        $deco = '<div aria-hidden="true" class="pointer-events-none absolute inset-0">
            <div style="position:absolute;top:-14%;left:-12%;width:56%;height:56%;border-radius:9999px;filter:blur(90px);background:'.BiolinkTheme::rgba($secondary, 0.55).';"></div>
            <div style="position:absolute;bottom:-12%;right:-12%;width:52%;height:52%;border-radius:9999px;filter:blur(100px);background:'.BiolinkTheme::rgba($btnColor, 0.38).';"></div>
        </div>';
    } elseif ($theme === 'nature') {
        $deco = '<div aria-hidden="true" class="pointer-events-none absolute inset-0" style="background-image: radial-gradient('.BiolinkTheme::rgba($secondary, 0.16).' 1.2px, transparent 1.3px); background-size: 24px 24px;"></div>';
    }

    // ----- Buttons: every variant carries border-2 (transparent unless
    // outlined) so all cards share the exact same height. -----
    $base = 'flex w-full min-w-0 items-center gap-3 border-2 px-5 py-3.5 text-sm font-semibold transition hover:scale-[1.02] hover:shadow-md';
    $btnStyle = match ($biolink->button_style ?? 'solid') {
        'outline' => 'rounded-xl bg-transparent',
        'gradient' => 'rounded-xl border-transparent',
        'rounded' => 'rounded-full border-transparent',
        default => 'rounded-xl border-transparent',
    };
    $btnInline = match ($biolink->button_style ?? 'solid') {
        'outline' => "color:{$btnColor};border-color:{$btnColor};",
        'gradient' => "background:linear-gradient(135deg,{$btnColor},{$secondary});color:{$btnText};",
        default => "background:{$btnColor};color:{$btnText};",
    };

    // Card surfaces (contact) — translucent so the theme background shows through.
    $cardBg = $dark ? 'rgba(2,6,23,0.32)' : 'rgba(255,255,255,0.92)';
    $cardBorder = BiolinkTheme::rgba($textColor, 0.12);
    $cardInline = "background:{$cardBg};border-color:{$cardBorder};color:{$textColor};";

    // Social chip uses the button palette too.
    $socialInline = "background:".BiolinkTheme::rgba($btnColor, $dark ? 0.22 : 1.0).";color:{$btnText};";
    $chipInline = "background:".BiolinkTheme::rgba($textColor, 0.10).";color:{$mutedColor};";

    // Social buttons always render as one horizontal row at the top of the
    // page (right below the header). Link/donate/contact cards keep their
    // original order below; any type outside the allowed list is skipped.
    $socials = $items->where('type', 'social')->values();
    $cards = $items->whereIn('type', ['link', 'contact', 'donate']);
@endphp
@if ($fontLink)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ $fontLink }}">
@endif
<div class="relative min-h-screen w-full overflow-hidden px-4 py-12" style="background: {{ $bgStyle }}; font-family: {{ $fontFamily }}; color: {{ $textColor }};">
    {!! $deco !!}
    <div class="relative mx-auto flex max-w-md flex-col {{ $headerAlign }}">
        <div class="mb-5 h-24 w-24 shrink-0 overflow-hidden rounded-full shadow-lg ring-4 {{ $dark ? 'bg-white/10 ring-white/15' : 'bg-gray-100 ring-gray-900/10' }}">
            @if ($biolink->profile_image)
                <img src="{{ asset('storage/'.$biolink->profile_image) }}" alt="{{ $displayName ?: $biolink->username }}" loading="lazy" class="h-full w-full rounded-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center rounded-full text-3xl font-bold" style="background:linear-gradient(135deg,{{ $btnColor }},{{ $secondary }});color:{{ $btnText }};">
                    {{ strtoupper(substr($displayName ?: $biolink->username, 0, 1)) }}
                </div>
            @endif
        </div>

        @if ($hasName)
            <h1 class="max-w-full break-words text-xl font-bold" style="color: {{ $textColor }}">{{ $displayName }}</h1>
            <p class="mt-1 inline-flex items-center rounded-full px-2.5 py-0.5 font-mono text-xs" style="{{ $chipInline }}">&#64;{{ $biolink->username }}</p>
        @else
            <h1 class="max-w-full break-words text-xl font-bold" style="color: {{ $textColor }}">&#64;{{ $biolink->username }}</h1>
        @endif

        @if ($biolink->bio)
            <p class="mt-3 max-w-sm text-sm leading-relaxed" style="color: {{ $mutedColor }}">{{ $biolink->bio }}</p>
        @endif

        {{-- Social buttons: one horizontal row at the top, above the cards --}}
        @if ($socials->count() > 0)
            <div class="mt-6 flex flex-wrap gap-2.5 {{ $rowAlign }}">
                @foreach ($socials as $item)
                    @php $content = is_array($item->content) ? $item->content : []; @endphp
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="flex h-12 w-12 items-center justify-center rounded-full transition hover:scale-110"
                       style="{{ $socialInline }}"
                       title="{{ $item->title }}">
                        <x-icon :name="$content['platform'] ?? 'link'" class="h-5 w-5" />
                    </a>
                @endforeach
            </div>
        @endif
        <div class="mt-6 w-full space-y-5">
            @forelse ($cards as $item)
                @php $content = is_array($item->content) ? $item->content : []; @endphp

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
                    <div class="w-full rounded-2xl border p-4 text-left" style="{{ $cardInline }}">
                        @if ($item->title)
                            <p class="mb-3 text-sm font-bold" style="color: {{ $textColor }}">{{ $item->title }}</p>
                        @endif
                        <div class="space-y-2.5">
                            @forelse ($rows as [$icon, $label, $href])
                                @if ($href)
                                    <a href="{{ $href }}" class="flex items-center gap-2.5 text-sm hover:underline" style="color: {{ $textColor }}">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full" style="background: {{ BiolinkTheme::rgba($textColor, 0.10) }}"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </a>
                                @else
                                    <div class="flex items-center gap-2.5 text-sm" style="color: {{ $textColor }}">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full" style="background: {{ BiolinkTheme::rgba($textColor, 0.10) }}"><x-icon :name="$icon" class="h-3.5 w-3.5" /></span>
                                        <span class="min-w-0 truncate" title="{{ $label }}">{{ $label }}</span>
                                    </div>
                                @endif
                            @empty
                                <p class="text-sm" style="color: {{ $mutedColor }}">Belum ada data kontak.</p>
                            @endforelse
                        </div>
                    </div>
                    @continue
                @endif

                {{-- Donate button --}}
                @if ($item->type === 'donate')
                    <a href="{{ $target($item) }}" target="_blank" rel="noopener"
                       class="{{ $base }} {{ $cardLayout }} rounded-xl border-transparent"
                       style="background:linear-gradient(135deg,{{ $btnColor }},{{ $secondary }});color:{{ $btnText }};">
                        <span class="flex w-5 shrink-0 justify-center"><x-icon name="heart" class="h-5 w-5" /></span>
                        <span class="min-w-0 truncate" title="{{ $item->title }}">{{ $item->title }}</span>
                    </a>
                    @continue
                @endif

                {{-- Link card --}}
                <a href="{{ $target($item) }}" target="_blank" rel="noopener" class="{{ $base }} {{ $btnStyle }} {{ $cardLayout }}" style="{{ $btnInline }}" title="{{ $item->title }}">
                    <span class="flex w-5 shrink-0 justify-center" style="color: {{ $item->icon_color }}"><x-icon :name="$item->icon ?: 'link'" class="h-5 w-5" /></span>
                    <span class="min-w-0 truncate">{{ $item->title }}</span>
                </a>
            @empty
                <p class="text-sm" style="color: {{ $mutedColor }}">Belum ada link.</p>
            @endforelse
        </div>

        <a href="{{ config('shortlink.donate_url') }}" target="_blank" rel="noopener noreferrer"
           class="mt-8 inline-flex items-center gap-1.5 text-xs font-medium transition-colors duration-fast hover:opacity-80"
           style="color: {{ $mutedColor }}">
            <x-icon name="heart" class="h-3.5 w-3.5" /> Dukung BeznLink
        </a>

        <a href="{{ url('/') }}" class="mt-2 text-xs" style="color: {{ $mutedColor }}">
            <img src="{{ asset('img/logo.png') }}" alt="BeznLink" class="inline h-4 w-4 object-contain -mt-0.5" /> Powered by BeznLink
        </a>
    </div>
</div>
