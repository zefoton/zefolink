<x-layouts.dashboard title="Preview Biolink">
    <div class="mx-auto max-w-2xl">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('biolink.edit') }}" class="btn-secondary">
                <x-icon name="arrow-left" /> Kembali
            </a>
            <div x-data="{ copied: false }" class="flex items-center gap-2">
                <code class="code text-sm truncate max-w-[160px] sm:max-w-xs">{{ $biolink->publicUrl() }}</code>
                <button @click="navigator.clipboard.writeText('{{ $biolink->publicUrl() }}'); copied = true; setTimeout(() => copied=false,1500)"
                        class="text-ink-400 transition-colors duration-fast hover:text-ice-300">
                    <x-icon name="copy" class="h-4 w-4" />
                </button>
                <span x-show="copied" x-cloak class="text-xs text-blue-300">tersalin!</span>
            </div>
            <a href="{{ $biolink->publicUrl() }}" target="_blank" class="btn-secondary">
                <x-icon name="external" /> Buka
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border-4 border-ink-800 shadow-soft">
            @include('public._biolink_render', ['biolink' => $biolink, 'preview' => true])
        </div>
    </div>
</x-layouts.dashboard>
