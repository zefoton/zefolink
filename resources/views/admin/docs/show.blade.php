<x-layouts.admin :title="$meta['title']">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.docs') }}" class="text-sm text-morph-400 hover:text-morph-300 transition-colors"><x-icon name="arrow-left" class="inline h-4 w-4" /> Semua topik</a>
            <h2 class="mt-1 text-lg font-semibold">{{ $meta['title'] }}</h2>
            <p class="text-sm text-gray-400">{{ $meta['desc'] }}</p>
        </div>
        <a href="{{ route('admin.docs') }}" class="btn-secondary text-sm"><x-icon name="list" class="h-4 w-4" /> Daftar Topik</a>
    </div>

    <div class="mt-6 organic-card p-5 sm:p-8">
        <div class="dev-docs-prose max-w-3xl text-sm leading-relaxed text-gray-300">
            @include('admin.docs.pages.'.$page)
        </div>
    </div>
</x-layouts.admin>
