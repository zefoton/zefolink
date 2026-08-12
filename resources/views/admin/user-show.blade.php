<x-layouts.admin title="Detail Pengguna">
    <div class="mb-4"><a href="{{ route('admin.users') }}" class="btn-secondary">← Kembali</a></div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card lg:col-span-1">
            <div class="flex items-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-morph-900/40 text-xl font-bold text-morph-300 border border-morph-700">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-100">{{ $user->name }}</p>
                    <span class="badge {{ $user->isAdmin() ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-gray-700 text-gray-300' }} uppercase">{{ $user->role }}</span>
                    <span class="badge {{ $user->is_active ? 'bg-green-900/40 text-green-300 border border-green-700' : 'bg-red-900/40 text-red-300 border border-red-700' }} uppercase ml-2">{{ $user->is_active ? 'Aktif' : 'Ditangguhkan' }}</span>
                </div>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-400">Email</dt><dd class="text-gray-200">{{ $user->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Username</dt><dd class="font-mono text-gray-300">&#64;{{ $user->username ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Shortlinks</dt><dd class="text-gray-200">{{ $user->shortlinks_count }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Biolink</dt><dd class="text-gray-200">{{ $user->biolink?->username ? '@'.$user->biolink->username : '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Bergabung</dt><dd class="text-gray-200">{{ $user->created_at->format('d M Y') }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Jumlah Login</dt><dd class="text-gray-200">{{ number_format($user->login_count) }}</dd></div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Terakhir Login</dt>
                    <dd class="text-gray-200">{{ $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Belum pernah' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-400">Status Aktivitas</dt>
                    <dd>
                        <span class="badge {{ match ($user->activityStatus()) {
                            'active' => 'bg-green-900/40 text-green-300 border border-green-700',
                            'idle' => 'bg-yellow-900/40 text-yellow-300 border border-yellow-700',
                            'dormant' => 'bg-red-900/40 text-red-300 border border-red-700',
                            default => 'bg-gray-700 text-gray-300',
                        } }}">{{ $user->activityLabel() }}</span>
                    </dd>
                </div>
                @if ($user->last_login_ip)
                    <div class="flex justify-between"><dt class="text-gray-400">IP Terakhir</dt><dd class="font-mono text-xs text-gray-300">{{ $user->last_login_ip }}</dd></div>
                @endif
            </dl>

            <form method="POST" action="{{ route('admin.users.toggle-role', $user) }}" class="mt-4">
                @csrf
                <button class="btn-secondary w-full">Jadikan {{ $user->isAdmin() ? 'User Biasa' : 'Admin' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}" class="mt-2" onsubmit="return confirm('{{ $user->is_active ? 'Tangguhkan' : 'Aktifkan' }} akun {{ $user->name }}?');">
                @csrf
                <button type="submit" class="btn-secondary w-full">{{ $user->is_active ? 'Tangguhkan Akun' : 'Aktifkan Akun' }}</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="organic-card">
                <h2 class="mb-3 font-semibold text-nature-800 dark:text-bio-100">Shortlink Pengguna</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Kode</th><th class="py-2">Tujuan</th><th class="py-2 text-right">Klik</th></tr></thead>
                        <tbody class="divide-y divide-gray-700">
                            @forelse ($shortlinks as $l)
                                <tr class="transition-all duration-300 hover:bg-gray-800/50">
                                    <td class="py-2 font-mono text-morph-400">{{ $l->shortUrl() }}</td>
                                    <td class="max-w-xs truncate py-2 text-gray-400">{{ $l->original_url }}</td>
                                    <td class="py-2 text-right text-gray-200">{{ $l->click_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-gray-400">Belum ada shortlink.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="organic-card border border-red-800" x-data="{ open: false }">
                <h2 class="mb-1 font-semibold text-red-400">Zona Bahaya</h2>
                <p class="mb-3 text-sm text-gray-400">Hapus akun ini karena melanggar Ketentuan Layanan. Semua shortlink & biolink miliknya ikut terhapus permanen.</p>
                <button @click="open = !open" class="btn-danger">Hapus Akun</button>
                <form x-show="open" x-cloak method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-4 space-y-3">
                    @csrf @method('DELETE')
                    <div>
                        <label class="label">Alasan penghapusan (wajib)</label>
                        <textarea name="reason" rows="2" required placeholder="Contoh: menyebarkan link phishing / melanggar poin 4 Ketentuan Layanan" class="input"></textarea>
                    </div>
                    <button type="button" class="btn-danger"
                            @click="confirmDialog({ title: 'Hapus akun permanen?', message: 'Akun {{ $user->email }} beserta semua shortlink & biolink-nya akan dihapus permanen dan tidak bisa dikembalikan.', danger: true, callback: () => $el.closest('form').submit() })">Konfirmasi Hapus Permanen</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>