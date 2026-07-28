<x-layouts.admin title="Detail Pengguna">
    <div class="mb-4"><a href="{{ route('admin.users') }}" class="btn-secondary">← Kembali</a></div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="card lg:col-span-1">
            <div class="flex items-center gap-3">
                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-100 text-xl font-bold text-brand-700 dark:bg-brand-900 dark:text-brand-200">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold">{{ $user->name }}</p>
                    <span class="badge {{ $user->isAdmin() ? 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-300' : 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-300' }} uppercase">{{ $user->role }}</span>
                </div>
            </div>
            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-gray-400">Email</dt><dd>{{ $user->email }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Username</dt><dd class="font-mono">&#64;{{ $user->username ?? '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Plan</dt><dd class="uppercase">{{ $user->plan }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Shortlinks</dt><dd>{{ $user->shortlinks_count }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Biolink</dt><dd>{{ $user->biolink?->username ? '@'.$user->biolink->username : '—' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Bergabung</dt><dd>{{ $user->created_at->format('d M Y') }}</dd></div>
            </dl>

            <form method="POST" action="{{ route('admin.users.toggle-role', $user) }}" class="mt-4">
                @csrf
                <button class="btn-secondary w-full">Jadikan {{ $user->isAdmin() ? 'User Biasa' : 'Admin' }}</button>
            </form>
        </div>

        <div class="lg:col-span-2 space-y-6">
            <div class="card">
                <h2 class="mb-3 font-semibold">Shortlink Pengguna</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead><tr class="text-left text-xs uppercase text-gray-400"><th class="py-2">Kode</th><th class="py-2">Tujuan</th><th class="py-2 text-right">Klik</th></tr></thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse ($shortlinks as $l)
                                <tr>
                                    <td class="py-2 font-mono text-brand-600">/{{ $l->short_code }}</td>
                                    <td class="max-w-xs truncate py-2 text-gray-500">{{ $l->original_url }}</td>
                                    <td class="py-2 text-right">{{ $l->click_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-gray-400">Belum ada shortlink.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border border-red-200 dark:border-red-800" x-data="{ open: false }">
                <h2 class="mb-1 font-semibold text-red-600">Zona Bahaya</h2>
                <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">Hapus akun ini karena melanggar Ketentuan Layanan. Semua shortlink & biolink miliknya ikut terhapus permanen.</p>
                <button @click="open = !open" class="btn-danger">Hapus Akun</button>
                <form x-show="open" x-cloak method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-4 space-y-3" onsubmit="return confirm('Hapus akun {{ $user->email }} secara permanen?')">
                    @csrf @method('DELETE')
                    <div>
                        <label class="label">Alasan penghapusan (wajib)</label>
                        <textarea name="reason" rows="2" required placeholder="Contoh: menyebarkan link phishing / melanggar poin 4 Ketentuan Layanan" class="input"></textarea>
                    </div>
                    <button class="btn-danger">Konfirmasi Hapus Permanen</button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.admin>
