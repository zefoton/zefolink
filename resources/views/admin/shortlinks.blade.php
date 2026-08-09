<x-layouts.admin title="Semua Shortlink">
    <div class="organic-card">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" class="flex flex-1 gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau URL…" class="input flex-1">
                <button class="btn-primary">Cari</button>
            </form>
            <a href="{{ route('admin.shortlinks.create') }}" class="btn-secondary whitespace-nowrap">Tambah Shortlink</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                        <th class="px-3 py-3">Kode</th>
                        <th class="px-3 py-3 hidden md:table-cell">Tujuan</th>
                        <th class="px-3 py-3">Pemilik</th>
                        <th class="px-3 py-3">Klik</th>
                        <th class="px-3 py-3">QR</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse ($shortlinks as $l)
                        <tr class="text-sm transition-all duration-300 hover:bg-gray-800/50">
                            <td class="px-3 py-3"><a href="{{ $l->shortUrl() }}" target="_blank" class="font-mono text-morph-400 hover:text-morph-300 transition-colors">/{{ $l->short_code }}</a></td>
                            <td class="px-3 py-3 hidden max-w-xs truncate text-gray-400 md:table-cell">{{ $l->original_url }}</td>
                            <td class="px-3 py-3 text-gray-400">{{ $l->user?->email ?? '—' }}</td>
                            <td class="px-3 py-3 font-semibold text-gray-200">{{ $l->click_count }}</td>
                            <td class="px-3 py-3">
                                @if ($l->qr_code)
                                    <a href="{{ $l->qr_code }}" download="{{ $l->short_code }}-qr.svg" title="Download QR {{ $l->short_code }}" class="inline-block rounded-lg bg-white p-1 transition-transform hover:scale-105">
                                        <img src="{{ $l->qr_code }}" alt="QR {{ $l->short_code }}" class="h-9 w-9 rounded">
                                    </a>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.shortlinks.edit', $l) }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-morph-900/30 hover:text-morph-300 transition-colors" title="Edit">
                                        <x-icon name="edit" class="h-4 w-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.shortlinks.destroy', $l) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="button" class="rounded-lg p-1.5 text-gray-500 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus"
                                                @click="confirmDialog({ title: 'Hapus shortlink?', message: 'Shortlink /{{ $l->short_code }} milik {{ $l->user?->email ?? 'anonim' }} akan dihapus permanen.', danger: true, callback: () => $el.closest('form').submit() })"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-3 py-10 text-center text-gray-400">Tidak ada shortlink.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $shortlinks->links() }}</div>
    </div>
</x-layouts.admin>