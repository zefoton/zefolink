<x-layouts.dashboard title="Analytics Shortlink">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ $shortlink->shortUrl() }}" target="_blank" class="font-mono text-lg font-semibold text-ice-300 transition-colors duration-fast hover:text-ice-200">/{{ $shortlink->short_code }}</a>
            <p class="max-w-xl truncate text-sm text-ink-400">{{ $shortlink->original_url }}</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('shortlinks.export', [$shortlink, 'format' => 'csv']) }}" class="btn-secondary"><x-icon name="file-down" class="h-4 w-4" /> CSV</a>
            <a href="{{ route('shortlinks.export', [$shortlink, 'format' => 'pdf']) }}" class="btn-secondary"><x-icon name="file-text" class="h-4 w-4" /> PDF</a>
            <a href="{{ route('shortlinks.index') }}" class="btn-secondary">← Kembali</a>
        </div>
    </div>

    @include('dashboard._charts', ['data' => $data, 'uid' => 'sl'])
</x-layouts.dashboard>