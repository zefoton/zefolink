<x-layouts.dashboard title="Kelola Link Biolink">
    <div class="mx-auto max-w-2xl space-y-6">
        <div class="card">
            <h2 class="mb-4 font-semibold">Tambah Link Baru</h2>
            <form method="POST" action="{{ route('biolink.items.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Judul</label>
                        <input type="text" name="title" required placeholder="Instagram Saya" class="input">
                    </div>
                    <div>
                        <label class="label">URL</label>
                        <input type="url" name="url" required placeholder="https://instagram.com/…" class="input font-mono text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label">Icon (opsional)</label>
                        <input type="text" name="icon" maxlength="50" placeholder="Camera" class="input">
                    </div>
                    <div>
                        <label class="label">Warna Icon</label>
                        <input type="color" name="icon_color" value="#6366f1" class="h-10 w-full rounded-lg border-gray-300 dark:border-gray-600">
                    </div>
                </div>
                <div class="flex justify-end">
                    <button class="btn-primary"><x-icon name="plus" /> Tambah</button>
                </div>
                <x-input-error :messages="$errors->all()" class="mt-1" />
            </form>
        </div>

        <div class="card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold">Link Kamu <span class="text-sm text-gray-400">({{ $items->count() }})</span></h2>
                <a href="{{ route('biolink.preview') }}" class="btn-secondary"><x-icon name="eye" /> Preview</a>
            </div>

            <p class="mb-3 text-xs text-gray-400"><x-icon name="drag" class="inline h-4 w-4" /> Seret untuk mengubah urutan.</p>

            <ul id="linkList" class="space-y-2">
                @forelse ($items as $item)
                    <li data-id="{{ $item->id }}" class="flex items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-900/40">
                        <span class="drag-handle cursor-grab text-gray-400"><x-icon name="drag" /></span>
                         @if ($item->icon)
                             <span class="text-xl" style="color: {{ $item->icon_color }}">{!! $item->icon !!}</span>
                         @else
                             <span class="text-xl" style="color: {{ $item->icon_color }}"><x-icon name="link" class="h-5 w-5 inline" /></span>
                         @endif
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-medium {{ $item->is_visible ? '' : 'opacity-40' }}">{{ $item->title }}</p>
                            <p class="truncate text-xs text-gray-400">{{ $item->url }}</p>
                        </div>
                        <span class="badge bg-gray-100 text-gray-500 dark:bg-gray-700 dark:text-gray-300">{{ $item->click_count }} klik</span>
                        <form method="POST" action="{{ route('biolink.items.toggle', $item) }}">
                            @csrf
                            <button title="{{ $item->is_visible ? 'Sembunyikan' : 'Tampilkan' }}" class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-200 dark:hover:bg-gray-700"><x-icon name="eye" class="h-4 w-4 {{ $item->is_visible ? 'text-green-500' : '' }}" /></button>
                        </form>
                        <form method="POST" action="{{ route('biolink.items.destroy', $item) }}" onsubmit="return confirm('Hapus link ini?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg p-1.5 text-gray-400 hover:bg-gray-200 hover:text-red-600 dark:hover:bg-gray-700"><x-icon name="trash" class="h-4 w-4" /></button>
                        </form>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-gray-400">Belum ada link. Tambahkan di atas.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('linkList');
            if (!list || !window.Sortable) return;
            Sortable.create(list, {
                handle: '.drag-handle',
                animation: 150,
                onEnd() {
                    const order = [...list.querySelectorAll('li[data-id]')].map(li => li.dataset.id);
                    axios.post('{{ route('biolink.reorder') }}', { order });
                },
            });
        });
    </script>
</x-layouts.dashboard>
