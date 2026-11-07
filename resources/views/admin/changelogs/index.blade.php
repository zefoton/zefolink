<x-layouts.admin title="Catatan Rilis (Changelog)">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-ink-100">Catatan Rilis (Changelog)</h1>
                <p class="text-sm text-ink-400 mt-1">Kelola riwayat versi, pengumuman rilis fitur, dan perbaikan sistem yang ditampilkan di halaman publik <code>/changelog</code>.</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('changelog') }}" target="_blank" class="btn-secondary inline-flex items-center gap-1.5 text-sm">
                    <x-icon name="external" class="h-4 w-4" />
                    <span>Lihat di Web</span>
                </a>
                <a href="{{ route('admin.changelogs.create') }}" class="btn-primary inline-flex items-center gap-1.5 text-sm">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Catatan Rilis</span>
                </a>
            </div>
        </div>

        <div class="organic-card p-4 sm:p-6">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-4">
                <form method="GET" action="{{ route('admin.changelogs.index') }}" class="w-full sm:w-80">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari versi atau ringkasan..." class="input pr-9 w-full text-sm">
                        @if(request('search'))
                            <a href="{{ route('admin.changelogs.index') }}" class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-400 hover:text-ink-200">
                                <x-icon name="trash" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                </form>
                <div class="text-xs text-ink-400">
                    Total: <strong class="text-ink-200">{{ $changelogs->total() }}</strong> rilis tercatat
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-ink-800 text-xs uppercase tracking-wider text-ink-400">
                            <th class="py-3 px-4">Versi</th>
                            <th class="py-3 px-4">Tanggal Rilis</th>
                            <th class="py-3 px-4">Badge</th>
                            <th class="py-3 px-4">Perubahan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-800">
                        @forelse ($changelogs as $item)
                            <tr class="hover:bg-ink-800/40 transition-colors">
                                <td class="py-3.5 px-4 font-semibold text-ink-100">
                                    <div class="flex items-center gap-2">
                                        <span>{{ $item->version }}</span>
                                    </div>
                                    @if ($item->summary)
                                        <p class="text-xs font-normal text-ink-400 truncate max-w-xs mt-0.5">{{ $item->summary }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-ink-300 font-mono text-xs">
                                    {{ $item->release_date?->translatedFormat('d F Y') ?? $item->release_date?->format('Y-m-d') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($item->badge)
                                        <span class="inline-flex items-center rounded-chip bg-ice-300/12 border border-ice-300/20 px-2.5 py-0.5 text-xs font-medium text-ice-300">
                                            {{ $item->badge }}
                                        </span>
                                    @else
                                        <span class="text-xs text-ink-500">—</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-xs text-ink-300">
                                    {{ count($item->changes ?? []) }} poin
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($item->is_published)
                                        <span class="inline-flex items-center gap-1 rounded bg-success/10 border border-success/20 px-2 py-0.5 text-xs font-medium text-success">
                                            <span class="h-1.5 w-1.5 rounded-full bg-success"></span>
                                            Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 rounded bg-ink-700/50 border border-ink-600 px-2 py-0.5 text-xs font-medium text-ink-400">
                                            <span class="h-1.5 w-1.5 rounded-full bg-ink-400"></span>
                                            Draft
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.changelogs.edit', $item) }}" class="btn-ghost text-xs p-1.5 text-ink-300 hover:text-ink-100" title="Edit">
                                            <x-icon name="edit" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.changelogs.destroy', $item) }}" onsubmit="return confirm('Hapus catatan rilis {{ $item->version }}? Tindakan ini tidak dapat dibatalkan.');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-ghost text-xs p-1.5 text-danger/80 hover:text-danger" title="Hapus">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-ink-400">
                                    <x-icon name="tag" class="h-10 w-10 mx-auto text-ink-600 mb-2" />
                                    <p class="font-medium text-ink-300">Belum ada catatan rilis</p>
                                    <p class="text-xs text-ink-500 mt-1">Klik tombol "Tambah Catatan Rilis" untuk membuat rilis baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($changelogs->hasPages())
                <div class="mt-4 border-t border-ink-800 pt-4">
                    {{ $changelogs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
