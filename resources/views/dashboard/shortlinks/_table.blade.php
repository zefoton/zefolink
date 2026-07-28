@php($paginate = $paginate ?? true)

<div x-data class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                <th class="px-3 py-3">Short Link</th>
                <th class="px-3 py-3 hidden md:table-cell">Tujuan</th>
                <th class="px-3 py-3">Clicks</th>
                <th class="px-3 py-3">Status</th>
                <th class="px-3 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            @forelse ($shortlinks as $link)
                <tr class="text-sm">
                    <td class="px-3 py-3">
                        <div x-data="{ copied: false }" class="flex items-center gap-2">
                            <a href="{{ $link->shortUrl() }}" target="_blank" class="font-mono font-medium text-brand-600 hover:underline">/{{ $link->short_code }}</a>
                            <button @click="navigator.clipboard.writeText('{{ $link->shortUrl() }}'); copied = true; setTimeout(() => copied = false, 1500)"
                                    class="text-gray-400 hover:text-brand-600" title="Copy">
                                <x-icon name="copy" class="h-4 w-4" />
                            </button>
                            <span x-show="copied" x-cloak class="text-xs text-green-500">tersalin!</span>
                        </div>
                        @if ($link->custom_name)
                            <p class="text-xs text-gray-400">{{ $link->custom_name }}</p>
                        @endif
                    </td>
                    <td class="px-3 py-3 hidden max-w-xs truncate text-gray-500 md:table-cell">{{ $link->original_url }}</td>
                    <td class="px-3 py-3 font-semibold">{{ number_format($link->click_count) }}</td>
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
                            <a href="{{ route('shortlinks.analytics', $link) }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-700" title="Analytics"><x-icon name="chart" class="h-4 w-4" /></a>
                            <a href="{{ route('shortlinks.edit', $link) }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-700" title="Edit"><x-icon name="edit" class="h-4 w-4" /></a>
                            <form method="POST" action="{{ route('shortlinks.destroy', $link) }}" onsubmit="return confirm('Hapus shortlink ini?')">
                                @csrf @method('DELETE')
                                <button class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-red-600 dark:hover:bg-gray-700" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-3 py-10 text-center text-sm text-gray-400">
                        Belum ada shortlink. <a href="{{ route('shortlinks.create') }}" class="text-brand-600 hover:underline">Buat yang pertama</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($paginate && $shortlinks instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4">{{ $shortlinks->links() }}</div>
@endif
