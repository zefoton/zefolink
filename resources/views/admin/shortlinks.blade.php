<x-layouts.admin title="Semua Shortlink">
    <div class="card">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode atau URL…" class="input flex-1">
            <button class="btn-primary">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                        <th class="px-3 py-3">Kode</th>
                        <th class="px-3 py-3 hidden md:table-cell">Tujuan</th>
                        <th class="px-3 py-3">Pemilik</th>
                        <th class="px-3 py-3">Klik</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($shortlinks as $l)
                        <tr class="text-sm">
                            <td class="px-3 py-3"><a href="{{ $l->shortUrl() }}" target="_blank" class="font-mono text-brand-600 hover:underline">/{{ $l->short_code }}</a></td>
                            <td class="px-3 py-3 hidden max-w-xs truncate text-gray-500 md:table-cell">{{ $l->original_url }}</td>
                            <td class="px-3 py-3 text-gray-500">{{ $l->user?->email ?? '—' }}</td>
                            <td class="px-3 py-3 font-semibold">{{ $l->click_count }}</td>
                            <td class="px-3 py-3 text-right">
                                <form method="POST" action="{{ route('admin.shortlinks.destroy', $l) }}" onsubmit="return confirm('Hapus shortlink ini?')">
                                    @csrf @method('DELETE')
                                    <button class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-100 hover:text-red-600 dark:hover:bg-gray-700" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-10 text-center text-gray-400">Tidak ada shortlink.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $shortlinks->links() }}</div>
    </div>
</x-layouts.admin>
