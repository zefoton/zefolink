<x-layouts.admin title="Kelola Pengguna">
    <div class="organic-card">
        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, username…" class="input flex-1">
            <button class="btn-morph">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                        <th class="px-3 py-3">Pengguna</th>
                        <th class="px-3 py-3 hidden sm:table-cell">Username</th>
                        <th class="px-3 py-3">Role</th>
                        <th class="px-3 py-3 hidden md:table-cell">Links</th>
                        <th class="px-3 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-700">
                    @forelse ($users as $u)
                        <tr class="text-sm transition-all duration-300 hover:bg-gray-800/50">
                            <td class="px-3 py-3">
                                <a href="{{ route('admin.users.show', $u) }}" class="font-medium text-gray-200 hover:text-morph-400 transition-colors">{{ $u->name }}</a>
                                <p class="text-xs text-gray-400">{{ $u->email }}</p>
                            </td>
                            <td class="px-3 py-3 hidden font-mono text-gray-400 sm:table-cell">&#64;{{ $u->username ?? '—' }}</td>
                            <td class="px-3 py-3">
                                <span class="badge {{ $u->isAdmin() ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-gray-700 text-gray-300' }} uppercase">{{ $u->role }}</span>
                            </td>
                            <td class="px-3 py-3 hidden md:table-cell text-gray-300">{{ $u->shortlinks_count }}</td>
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $u) }}" class="btn-secondary px-2 py-1 text-xs">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-10 text-center text-gray-400">Tidak ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-layouts.admin>