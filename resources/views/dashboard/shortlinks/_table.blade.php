@php($paginate = $paginate ?? true)

<div x-data class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-700">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                <th class="px-3 py-3">Short Link</th>
                <th class="px-3 py-3 hidden md:table-cell">Tujuan</th>
                <th class="px-3 py-3">Clicks</th>
                <th class="px-3 py-3">Status</th>
                <th class="px-3 py-3">QR</th>
                <th class="px-3 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            @forelse ($shortlinks as $link)
                <tr class="text-sm transition-all duration-300 hover:bg-gray-800/50">
                    <td class="px-3 py-3">
                        <div x-data="{ copied: false }" class="flex items-center gap-2">
                            <a href="{{ $link->shortUrl() }}" target="_blank" class="inline-flex min-w-0 max-w-[220px] items-baseline gap-1 font-mono text-sm font-medium text-morph-400 hover:text-morph-300 transition-colors sm:max-w-xs">
                                <span class="truncate text-gray-400">{{ $link->baseUrl() }}/</span>
                                <span class="shrink-0">{{ $link->short_code }}</span>
                            </a>
                            <button type="button" @click="copyToClipboard('{{ $link->shortUrl() }}').then(ok => { if (ok) { copied = true; setTimeout(() => copied = false, 1500); } })"
                                    class="text-gray-500 hover:text-morph-400 transition-colors" title="Salin link">
                                <x-icon name="copy" class="h-4 w-4" />
                            </button>
                            <span x-show="copied" x-cloak class="text-xs text-green-400">tersalin!</span>
                        </div>
                        @if ($link->custom_name)
                            <p class="text-xs text-gray-500">{{ $link->custom_name }}</p>
                        @endif
                    </td>
                    <td class="px-3 py-3 hidden max-w-xs truncate text-gray-400 md:table-cell">{{ $link->original_url }}</td>
                    <td class="px-3 py-3 font-semibold text-gray-200">{{ number_format($link->click_count) }}</td>
                    <td class="px-3 py-3">
                        @if (! $link->is_active)
                            <span class="badge bg-gray-700 text-gray-300">Nonaktif</span>
                        @elseif ($link->isExpired())
                            <span class="badge bg-amber-900/40 text-amber-300 border border-amber-700">Kadaluarsa</span>
                        @else
                            <span class="badge bg-green-900/40 text-green-300 border border-green-700">Aktif</span>
                        @endif
                        @if ($link->isProtected())
                            <span class="badge bg-morph-900/40 text-morph-300 border border-morph-700"><x-icon name="lock" class="h-3 w-3" /></span>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        @if ($link->qr_code)
                            <a href="{{ $link->qr_code }}" download="{{ $link->short_code }}-qr.svg" title="Download QR {{ $link->short_code }}" class="inline-block rounded-lg bg-white p-1 transition-transform hover:scale-105">
                                <img src="{{ $link->qr_code }}" alt="QR {{ $link->short_code }}" class="h-9 w-9 rounded">
                            </a>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('shortlinks.analytics', $link) }}" class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-700 hover:text-morph-400 transition-colors" title="Analytics"><x-icon name="chart" class="h-4 w-4" /></a>
                            <a href="{{ route('shortlinks.edit', $link) }}" class="rounded-lg p-1.5 text-gray-500 hover:bg-gray-700 hover:text-morph-400 transition-colors" title="Edit"><x-icon name="edit" class="h-4 w-4" /></a>
                            <form method="POST" action="{{ route('shortlinks.destroy', $link) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="rounded-lg p-1.5 text-gray-500 hover:bg-red-900/20 hover:text-red-400 transition-colors"
                                        title="Hapus"
                                        @click="confirmDialog({ title: 'Hapus shortlink?', message: 'Shortlink /{{ $link->short_code }} akan dihapus permanen beserta statistik kliknya.', danger: true, callback: () => $el.closest('form').submit() })">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-3 py-10 text-center text-sm text-gray-500">
                        Belum ada shortlink. <a href="{{ route('shortlinks.create') }}" class="text-morph-400 hover:text-morph-300 font-medium transition-colors underline underline-offset-4 decoration-morph-500/50 hover:decoration-morph-400">Buat yang pertama</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($paginate && $shortlinks instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4">{{ $shortlinks->links() }}</div>
@endif