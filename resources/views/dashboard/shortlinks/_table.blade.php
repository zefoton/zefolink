@php($paginate = $paginate ?? true)

<div x-data class="overflow-x-auto">
    <table class="min-w-full divide-y divide-ink-800">
        <thead>
            <tr class="table-head text-left text-xs uppercase tracking-wider">
                <th class="px-3 py-3 font-medium">Short Link</th>
                <th class="hidden px-3 py-3 font-medium md:table-cell">Tujuan</th>
                <th class="px-3 py-3 font-medium">Clicks</th>
                <th class="px-3 py-3 font-medium">Status</th>
                <th class="px-3 py-3 font-medium">QR</th>
                <th class="px-3 py-3 text-right font-medium">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-ink-800">
            @forelse ($shortlinks as $link)
                <tr class="text-sm transition-colors duration-fast hover:bg-ink-800/60">
                    <td class="px-3 py-3">
                        <div x-data="{ copied: false }" class="flex items-center gap-2">
                            <a href="{{ $link->shortUrl() }}" target="_blank"
                               class="inline-flex min-w-0 max-w-[220px] items-baseline gap-1 font-mono text-sm font-medium text-ice-300 transition-colors duration-fast hover:text-ice-200 sm:max-w-xs">
                                <span class="truncate text-ink-400">{{ $link->baseUrl() }}/</span>
                                <span class="shrink-0">{{ $link->short_code }}</span>
                            </a>
                            <button type="button"
                                    @click="copyToClipboard('{{ $link->shortUrl() }}').then(ok => { if (ok) { copied = true; setTimeout(() => copied = false, 1500); } })"
                                    class="text-ink-500 transition-colors duration-fast hover:text-ink-200" title="Salin link">
                                <x-icon name="copy" class="h-4 w-4" />
                            </button>
                            <span x-show="copied" x-cloak class="text-xs text-blue-300">tersalin!</span>
                        </div>
                        @if ($link->custom_name)
                            <p class="text-xs text-ink-500">{{ $link->custom_name }}</p>
                        @endif
                    </td>
                    <td class="hidden max-w-xs truncate px-3 py-3 text-ink-400 md:table-cell">{{ $link->original_url }}</td>
                    <td class="px-3 py-3 font-semibold text-ink-100">{{ number_format($link->click_count) }}</td>
                    <td class="px-3 py-3">
                        @if (! $link->is_active)
                            <span class="badge">Nonaktif</span>
                        @elseif ($link->isExpired())
                            <span class="badge badge-warning">Kadaluarsa</span>
                        @else
                            <span class="badge badge-info">Aktif</span>
                        @endif
                        @if ($link->isProtected())
                            <span class="badge badge-accent"><x-icon name="lock" class="h-3 w-3" /></span>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        @if ($link->qr_code)
                            <a href="{{ $link->qr_code }}" download="{{ $link->short_code }}-qr.svg"
                               title="Download QR {{ $link->short_code }}"
                               class="inline-block rounded-chip bg-white p-1 transition-transform duration-fast hover:scale-105">
                                <img src="{{ $link->qr_code }}" alt="QR {{ $link->short_code }}" class="h-9 w-9 rounded-chip">
                            </a>
                        @endif
                    </td>
                    <td class="px-3 py-3">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('shortlinks.analytics', $link) }}"
                               class="rounded-input p-1.5 text-ink-500 transition-colors duration-fast hover:bg-ink-700 hover:text-blue-300"
                               title="Analytics">
                                <x-icon name="chart" class="h-4 w-4" />
                            </a>
                            <a href="{{ route('shortlinks.edit', $link) }}"
                               class="rounded-input p-1.5 text-ink-500 transition-colors duration-fast hover:bg-ink-700 hover:text-blue-300"
                               title="Edit">
                                <x-icon name="edit" class="h-4 w-4" />
                            </a>
                            <form method="POST" action="{{ route('shortlinks.destroy', $link) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="button"
                                        class="rounded-input p-1.5 text-ink-500 transition-colors duration-fast hover:bg-red-500/10 hover:text-red-300"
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
                    <td colspan="6" class="px-3 py-10 text-center text-sm text-ink-500">
                        Belum ada shortlink. <a href="{{ route('shortlinks.create') }}"
                                               class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4 transition-colors duration-fast hover:text-ice-200">
                            Buat yang pertama</a>.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($paginate && $shortlinks instanceof \Illuminate\Contracts\Pagination\Paginator)
    <div class="mt-4">{{ $shortlinks->links() }}</div>
@endif
