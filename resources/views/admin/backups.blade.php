<x-layouts.admin title="Backup Database">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold">Backup Database</h2>
            <p class="text-sm text-gray-400">Kelola dump PostgreSQL: buat manual, unduh, pulihkan, atau hapus.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.backup') }}" class="btn-secondary text-sm"><x-icon name="download" class="h-4 w-4" /> Unduh Dump Segar</a>
            <form method="POST" action="{{ route('admin.backups.create') }}">
                @csrf
                <button type="submit" class="btn-secondary text-sm"><x-icon name="plus" class="h-4 w-4" /> Buat Backup Sekarang</button>
            </form>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="organic-card lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wide text-gray-400">
                            <th class="px-4 py-3">File</th>
                            <th class="px-4 py-3">Ukuran</th>
                            <th class="px-4 py-3">Dibuat</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        @forelse ($files as $file)
                            <tr class="transition-all duration-300 hover:bg-gray-800/50">
                                <td class="px-4 py-3">
                                    <span class="font-mono text-morph-400">{{ $file['name'] }}</span>
                                    <span class="badge ml-1 {{ $file['gzipped'] ? 'bg-nature-900/40 text-nature-300 border border-nature-700' : 'bg-gray-700 text-gray-300' }}">{{ $file['gzipped'] ? 'gzip' : 'raw' }}</span>
                                </td>
                                <td class="px-4 py-3">{{ $file['size_h'] }}</td>
                                <td class="px-4 py-3">{{ $file['mtime']->format('d M Y H:i') }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.backups.download', $file['name']) }}" class="text-morph-400 hover:text-morph-300 transition-colors" title="Unduh"><x-icon name="download" class="h-4 w-4" /></a>
                                        <button type="button" data-restore="{{ $file['name'] }}" class="text-nature-400 hover:text-nature-300 transition-colors" title="Pulihkan"><x-icon name="rotate-cw" class="h-4 w-4" /></button>
                                        <button type="button" data-delete="{{ $file['name'] }}" class="text-red-400 hover:text-red-300 transition-colors" title="Hapus"><x-icon name="trash" class="h-4 w-4" /></button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-10 text-center text-gray-400">
                                    Belum ada file backup. Buat backup pertama lewat tombol di atas,
                                    atau gunakan skrip otomatis <code class="font-mono">./backup.sh</code>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="space-y-4">
            <div class="organic-card">
                <h3 class="font-semibold text-bio-100"><x-icon name="upload" class="inline h-4 w-4" /> Unggah Backup</h3>
                <p class="mt-1 text-xs leading-relaxed text-gray-400">
                    Unggah file backup yang kamu unduh sebelumnya. Di panel web hanya boleh format
                    <code class="font-mono">.gz</code> (sesuai yang diunduh). Format lain gunakan CLI:
                    <code class="font-mono">php artisan beznlink:restore &lt;file&gt;</code>.
                </p>
                <form method="POST" action="{{ route('admin.backups.upload') }}" enctype="multipart/form-data" class="mt-3 space-y-2">
                    @csrf
                    <input type="file" name="backup" accept=".gz" required class="block w-full text-xs text-gray-400 file:mr-3 file:rounded-lg file:border-0 file:bg-morph-600 file:px-3 file:py-2 file:text-xs file:font-medium file:text-white hover:file:bg-morph-500">
                    <x-input-error :messages="$errors->get('backup')" class="mt-1" />
                    <button type="submit" class="btn-secondary w-full text-sm"><x-icon name="upload" class="h-4 w-4" /> Unggah</button>
                </form>
            </div>
            <div class="organic-card">
                <h3 class="font-semibold text-bio-100"><x-icon name="shield" class="inline h-4 w-4" /> Informasi</h3>
                <ul class="mt-3 space-y-2 text-sm text-gray-400">
                    <li class="flex gap-2"><x-icon name="clock" class="mt-0.5 h-4 w-4 shrink-0" /> Backup otomatis harian berjalan di container <code class="font-mono">backup</code> (setiap 02:00) dan tersimpan di direktori ini.</li>
                    <li class="flex gap-2"><x-icon name="file-text" class="mt-0.5 h-4 w-4 shrink-0" /> File tersimpan di <code class="font-mono">storage/app/backups</code> yang juga terlihat oleh <code class="font-mono">./restore.sh</code>.</li>
                    <li class="flex gap-2"><x-icon name="rotate-cw" class="mt-0.5 h-4 w-4 shrink-0" /> Sebelum restore, backup pengaman <code class="font-mono">pre-restore-*.dump</code> dibuat otomatis.</li>
                    <li class="flex gap-2"><x-icon name="eye" class="mt-0.5 h-4 w-4 shrink-0" /> Restore memakai <code class="font-mono">pg_restore --clean --if-exists</code> — seluruh data saat ini akan diganti.</li>
                </ul>
            </div>
            <div class="organic-card">
                <h3 class="font-semibold text-bio-100"><x-icon name="terminal" class="inline h-4 w-4" /> Lewat CLI</h3>
                <pre class="mt-3 overflow-x-auto rounded-lg bg-gray-900 p-3 text-xs text-gray-300 font-mono">./backup.sh          # buat dump
./restore.sh file.dump.gz
php artisan beznlink:restore /path/bebas.dump.gz   # CLI: semua format</pre>
                <p class="mt-2 text-xs text-gray-500">
                    CLI menerima format apa pun (nama file bebas) asal isinya dump database mysrc.me yang valid
                    (format custom <code class="font-mono">pg_dump</code>) — diverifikasi otomatis sebelum restore.
                </p>
            </div>
        </div>
    </div>

    <form id="restore-form" method="POST" action="{{ route('admin.backups.restore') }}" class="hidden">
        @csrf
        <input type="hidden" name="file" value="">
        <input type="hidden" name="confirm" value="">
    </form>
    <form id="delete-form" method="POST" class="hidden">
        @csrf
        @method('DELETE')
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const restoreForm = document.getElementById('restore-form');
            const deleteForm = document.getElementById('delete-form');

            document.querySelectorAll('[data-restore]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const name = btn.dataset.restore;
                    confirmDialog({
                        title: 'Pulihkan database?',
                        message: 'Seluruh data saat ini akan diganti dengan isi ' + name + '. Sebuah backup pengaman akan dibuat otomatis sebelum restore dimulai.',
                        danger: true,
                        confirmText: 'Pulihkan Sekarang',
                        inputLabel: 'Ketik nama file untuk konfirmasi',
                        inputPlaceholder: name,
                        inputRequired: true,
                        callback: (value) => {
                            if (value !== name) {
                                alert('Nama file tidak cocok — restore dibatalkan.');
                                return;
                            }
                            restoreForm.querySelector('input[name="file"]').value = name;
                            restoreForm.querySelector('input[name="confirm"]').value = name;
                            restoreForm.submit();
                        },
                    });
                });
            });

            document.querySelectorAll('[data-delete]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const name = btn.dataset.delete;
                    confirmDialog({
                        title: 'Hapus backup?',
                        message: 'File ' + name + ' akan dihapus permanen.',
                        danger: true,
                        confirmText: 'Hapus',
                        callback: () => {
                            deleteForm.action = '{{ route("admin.backups.delete", "__FILE__") }}'.replace('__FILE__', encodeURIComponent(name));
                            deleteForm.submit();
                        },
                    });
                });
            });
        });
    </script>
</x-layouts.admin>
