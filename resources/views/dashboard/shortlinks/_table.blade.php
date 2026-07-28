@php($paginate = $paginate ?? true)

<div x-data class="overflow-x-auto">
    <table class="min-w-full divide-y divide-nature-200/60 dark:divide-gray-700">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-nature-400 dark:text-bio-400">
                <th class="px-3 py-3">Short Link</th>
                <th class="px-3 py-3 hidden md:table-cell">Tujuan</th>
                <th class="px-3 py-3">Clicks</th>
                <th class="px-3 py-3">Status</th>
                <th class="px-3 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-nature-100/60 dark:divide-gray-700">
            @forelse ($shortlinks as $link)
                <tr class="text-sm transition-all duration-300 hover:bg-nature-50/50 dark:hover:bg-gray-800/50">
                    <td class="px-3 py-3">
                        <div x-data="{ copied: false }" class="flex items-center gap-2">
                            <a href="{{ $link->shortUrl() }}" target="_blank" class="font-mono font-medium text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-bio-100 transition-colors">/{{ $link->short_code }}</a>
                            <button @click="navigator.clipboard.writeText('{{ $link->shortUrl() }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                    class="text-nature-400 hover:text-nature-600 dark:hover:text-bio-300 transition-colors" title="Copy">
                                <x-icon name="copy" class="h-4 w-4" />
                            </button>
                            <span x-show="copied" x-cloak class="text-xs text-green-600 dark:text-green-400">tersalin!</span>
                        </div>
                        @if ($link->custom_name)
                            <p class="text-xs text-nature-500/70 dark:text-bio-400/70">{{ $link->custom_name }}</p>
                        @endif
                    </td>
                    <td class="px-3 py-3 hidden max-w-xs truncate text-nature-600 dark:text-bio-300 md:table-cell">{{ $link->original_url }}</td>
                    <td class="px-3 py-3 font-semibold text-nature-800 dark:text-bio-100">{{ number_format($link->click_count) }}</td>
                    <td class="px-3 py-3">
                        @if (! $link->is_active)
                            <span class="badge bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300">Nonaktif</span>
                        @elseif ($link->isExpired())
                            <span class="badge bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300">Kadaluarsa</span>
                        @else
                            <span class="badge bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-300">Aktif</span>
                        @endif
                        @if ($link->isProtected())
                            <span class="badge bg-brand-100 text-brand-700 dark:bg-brand-900/40 dark:text-brand-300"><x-icon name="lock" class="h-3 w-3" /></span>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('shortlinks.analytics', $link) }}" class="rounded-lg p-1.5 text-nature-400 hover:bg-nature-50 hover:text-nature-600 dark:hover:bg-gray-800 transition-colors" title="Analytics"><x-icon name="chart" class="h-4 w-4" /></a>
                            <a href="{{ route('shortlinks.edit', $link) }}" class="rounded-lg p-1.5 text-nature-400 hover:bg-nature-50 hover:text-nature-600 dark:hover:bg-gray-800 transition-colors" title="Edit"><x-icon name="edit" class="h-4 w-4" /></a>
                            <form method="POST" action="{{ route('shortlinks.destroy', $link) }}" onsubmit="return confirm('Hapus shortlink ini?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg p-1.5 text-nature-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/20 transition-colors" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-10 text-center text-sm text-nature-500/70 dark:text-bio-400/70">
                        Belum ada shortlink. <a href="{{ route('shortlinks.create') }}" class="text-nature-600 hover:text-nature-800 dark:text-bio-300 dark:hover:text-bio-100 font-medium transition-colors underline underline-offset-4 decoration-nature-300/50 hover:decoration-nature-500">Buat yang pertama</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($paginate && $shortlinks instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4">{{ $shortlinks->links() }}</div>
@endif
