<x-layouts.admin title="Dokumentasi Developer">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Dokumentasi Developer</h2>
            <p class="text-sm text-gray-400">Panduan teknis mysrc.me — sinkron dengan <code class="font-mono">docs-dev/README.md</code>.</p>
        </div>
        <span class="badge bg-morph-900/40 text-morph-300 border border-morph-700">{{ count($pages) }} topik</span>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($pages as $slug => $meta)
            <a href="{{ route('admin.docs.show', $slug) }}"
               class="group organic-card flex flex-col gap-2 transition-all duration-300 hover:-translate-y-0.5 hover:border-morph-600">
                <span class="flex items-center gap-2 font-semibold text-morph-400 group-hover:text-morph-300 transition-colors">
                    <x-icon name="file-text" class="h-4 w-4" /> {{ $meta['title'] }}
                </span>
                <span class="text-sm text-gray-400">{{ $meta['desc'] }}</span>
                <span class="mt-auto pt-2 text-xs text-morph-400/70">Buka →</span>
            </a>
        @endforeach
    </div>
</x-layouts.admin>
