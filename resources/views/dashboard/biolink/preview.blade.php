<x-layouts.dashboard title="Preview Biolink">
    <div class="mx-auto max-w-md">
        <div class="mb-4 flex items-center justify-between">
            <a href="{{ route('biolink.edit') }}" class="btn-secondary"><x-icon name="arrow-left" /> Kembali</a>
            <div x-data="{ copied: false }" class="flex items-center gap-2">
                <code class="rounded bg-gray-100 px-2 py-1 font-mono text-sm text-brand-600 dark:bg-gray-700">{{ $biolink->publicUrl() }}</code>
                <button @click="navigator.clipboard.writeText('{{ $biolink->publicUrl() }}'); copied = true; setTimeout(() => copied=false,1500)" class="text-gray-400 hover:text-brand-600"><x-icon name="copy" class="h-4 w-4" /></button>
                <span x-show="copied" x-cloak class="text-xs text-green-500">tersalin!</span>
            </div>
            <a href="{{ $biolink->publicUrl() }}" target="_blank" class="btn-secondary"><x-icon name="external" /> Buka</a>
        </div>

        <div class="overflow-hidden rounded-3xl border-8 border-gray-800 shadow-2xl dark:border-gray-600">
            @include('public._biolink_render', ['biolink' => $biolink, 'preview' => true])
        </div>
    </div>
</x-layouts.dashboard>
