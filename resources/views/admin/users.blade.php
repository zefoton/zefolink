<x-layouts.admin title="Kelola Pengguna">
    <div class="organic-card">
        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" class="flex flex-1 flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, username…" class="input flex-1">
                <select name="sort" class="input w-auto" onchange="this.form.submit()">
                    <option value="newest" @selected($sort === 'newest' || ! $sort)>Terbaru</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
                    <option value="most_logins" @selected($sort === 'most_logins')>Paling sering login</option>
                    <option value="least_logins" @selected($sort === 'least_logins')>Paling jarang login</option>
                    <option value="recent_login" @selected($sort === 'recent_login')>Login terbaru</option>
                    <option value="stale_login" @selected($sort === 'stale_login')>Paling lama tidak login</option>
                    <option value="most_links" @selected($sort === 'most_links')>Link terbanyak</option>
                </select>
                <button class="btn-primary">Cari</button>
            </form>
            <div class="flex gap-2">
                <a href="{{ route('admin.users.activity') }}" class="btn-secondary"><x-icon name="activity" /> Aktivitas</a>
                <a href="{{ route('admin.users.create') }}" class="btn-primary"><x-icon name="user-plus" /> Tambah</a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-700">
                <thead>
                    <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                        <th class="px-3 py-3">Pengguna</th>
                        <th class="px-3 py-3 hidden sm:table-cell">Username</th>
                        <th class="px-3 py-3">Role</th>
                        <th class="px-3 py-3 hidden md:table-cell">Links</th>
                        <th class="px-3 py-3 hidden lg:table-cell">Login</th>
                        <th class="px-3 py-3 hidden lg:table-cell">Terakhir Login</th>
                        <th class="px-3 py-3">Status</th>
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
                            <td class="px-3 py-3 hidden lg:table-cell text-gray-300">{{ number_format($u->login_count) }}</td>
                            <td class="px-3 py-3 hidden lg:table-cell">
                                @if ($u->last_login_at)
                                    <span class="text-gray-300">{{ $u->last_login_at->diffForHumans() }}</span>
                                @else
                                    <span class="text-gray-500">Belum pernah</span>
                                @endif
                            </td>
                            <td class="px-3 py-3">
                                <span class="badge {{ $u->is_active ? 'bg-green-900/40 text-green-300 border border-green-700' : 'bg-red-900/40 text-red-300 border border-red-700' }}">{{ $u->is_active ? 'Aktif' : 'Ditangguhkan' }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.show', $u) }}" class="btn-secondary px-2 py-1 text-xs">Detail</a>
                                    <a href="{{ route('admin.users.edit', $u) }}" class="btn-secondary px-2 py-1 text-xs">Edit</a>
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}" class="inline" onsubmit="return confirm('{{ $u->is_active ? 'Tangguhkan' : 'Aktifkan' }} akun {{ $u->name }}?');">
                                        @csrf
                                        <button type="submit" class="rounded-lg p-1.5 {{ $u->is_active ? 'text-yellow-400 hover:bg-yellow-900/20' : 'text-green-400 hover:bg-green-900/20' }} transition-colors" title="{{ $u->is_active ? 'Tangguhkan' : 'Aktifkan' }}">
                                            <x-icon name="{{ $u->is_active ? 'lock' : 'unlock' }}" class="h-4 w-4" />
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="reason" value="">
                                        <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus"
                                                @click="confirmDialog({
                                                    title: 'Hapus akun {{ $u->name }}?',
                                                    message: 'Semua shortlink & biolink milik {{ $u->email }} akan terhapus permanen.',
                                                    danger: true,
                                                    inputLabel: 'Alasan penghapusan (wajib)',
                                                    inputPlaceholder: 'Contoh: menyebarkan link phishing',
                                                    inputRequired: true,
                                                    callback: (reason) => {
                                                        $el.closest('form').querySelector('input[name=reason]').value = reason;
                                                        $el.closest('form').submit();
                                                    }
                                                })"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-3 py-10 text-center text-gray-400">Tidak ada pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $users->links() }}</div>
    </div>
</x-layouts.admin>