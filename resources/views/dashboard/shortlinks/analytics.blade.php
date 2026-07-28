<x-layouts.dashboard title="Analytics Shortlink">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ $shortlink->shortUrl() }}" target="_blank" class="font-mono text-lg font-semibold text-morph-400 hover:text-morph-300 transition-colors">/{{ $shortlink->short_code }}</a>
            <p class="max-w-xl truncate text-sm text-gray-400">{{ $shortlink->original_url }}</p>
        </div>
        <a href="{{ route('shortlinks.index') }}" class="btn-secondary">← Kembali</a>
    </div>

    @include('dashboard._charts', ['data' => $data, 'uid' => 'sl'])
</x-layouts.dashboard>