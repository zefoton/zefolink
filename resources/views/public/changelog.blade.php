@extends('public._layout', [
    'title' => 'Catatan Rilis — ' . $siteName,
    'description' => 'Riwayat versi ' . $siteName . ': fitur baru, perbaikan, dan perubahan di tiap rilis.',
])

@section('content')
@php
    $changelogsList = $changelogs ?? \App\Models\Changelog::where('is_published', true)->orderByDesc('release_date')->orderByDesc('created_at')->get();
@endphp
<section class="mx-auto max-w-3xl px-4 py-16 sm:py-24">
    <div class="text-center">
        <h1 class="text-3xl font-semibold tracking-tight text-ink-50 sm:text-4xl">Catatan Rilis</h1>
        <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-ink-400">
            Riwayat pembaruan sistem {{ $siteName }} &mdash; fitur baru, peningkatan performa, dan perbaikan berkala.
        </p>
    </div>

    <div class="mt-12 space-y-8">
        @forelse ($changelogsList as $release)
            <article class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-xl font-semibold tracking-tight text-ink-50">{{ $release->version }}</h2>
                    @if ($release->badge)
                        <span class="rounded bg-ice-300/10 border border-ice-300/20 px-2 py-0.5 text-xs font-medium text-ice-300">{{ $release->badge }}</span>
                    @endif
                    <time class="text-xs text-ink-400">{{ $release->release_date?->translatedFormat('d F Y') ?? $release->release_date?->format('d F Y') }}</time>
                </div>

                @if ($release->summary)
                    <p class="mt-3 leading-relaxed text-ink-300">
                        {{ $release->summary }}
                    </p>
                @endif

                @php
                    $grouped = collect($release->changes ?? [])->groupBy('category');
                @endphp

                @foreach ($grouped as $category => $items)
                    <h3 class="mt-6 text-sm font-medium text-ink-50">{{ $category }}</h3>
                    <ul class="mt-3 space-y-2 text-sm text-ink-200">
                        @foreach ($items as $item)
                            <li class="flex gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-chip bg-ice-300/12 text-ice-300">
                                    <x-icon :name="$item['icon'] ?? 'sparkles'" class="h-3.5 w-3.5" />
                                </span>
                                <span><strong class="text-ink-50">{{ $item['title'] ?? '' }}</strong>@if(!empty($item['description'])) &mdash; {{ $item['description'] }}@endif</span>
                            </li>
                        @endforeach
                    </ul>
                @endforeach

                @if ($release->note)
                    <div class="mt-6 border-t border-ink-800/80 pt-4">
                        <p class="text-xs text-ink-400 leading-relaxed italic">
                            {{ $release->note }}
                        </p>
                    </div>
                @endif
            </article>
        @empty
            <div class="rounded-xl border border-ink-800 bg-ink-900 p-12 text-center">
                <x-icon name="tag" class="h-12 w-12 mx-auto text-ink-600 mb-3" />
                <h3 class="text-lg font-medium text-ink-200">Belum Ada Catatan Rilis</h3>
                <p class="text-sm text-ink-400 mt-1">Catatan pembaruan sistem akan segera dipublikasikan di sini.</p>
            </div>
        @endforelse

        <div class="rounded-card bg-gradient-ice p-8 text-center">
            <h2 class="text-xl font-medium tracking-tightest text-ink-950">Siap mencoba {{ $siteName }}?</h2>
            <p class="mt-1 text-ink-800">Perpendek link pertamamu sekarang — tanpa login.</p>
            <div class="mt-4 flex justify-center gap-3">
                <a href="{{ route('home') }}" class="btn rounded-xl bg-ink-950 px-5 py-2.5 text-ink-50 hover:bg-black">Coba Sekarang</a>
                <a href="{{ route('register') }}" class="btn rounded-xl bg-white/20 px-5 py-2.5 text-ink-950 hover:bg-white/40">Daftar Gratis</a>
            </div>
        </div>
    </div>
</section>
@endsection
