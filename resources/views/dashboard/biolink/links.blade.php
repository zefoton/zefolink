<x-layouts.dashboard title="Kelola Link Biolink">
    <div x-data class="mx-auto max-w-2xl space-y-6">
        <div class="card">
            <h2 class="mb-4 font-semibold">Tambah Konten Baru</h2>
            <form method="POST" action="{{ route('biolink.items.store') }}" class="space-y-4">
                @csrf
                @include('dashboard.biolink._item_form', ['item' => null])
                <div class="flex justify-end">
                    <button class="btn-primary"><x-icon name="plus" /> Tambah</button>
                </div>
                <x-input-error :messages="$errors->all()" class="mt-1" />
            </form>
        </div>

        <div class="card">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-semibold">Konten Kamu <span class="text-sm text-ink-400">({{ $items->count() }})</span></h2>
                <a href="{{ route('biolink.preview') }}" class="btn-secondary"><x-icon name="eye" /> Preview</a>
            </div>

            <p class="mb-3 text-xs text-ink-400"><x-icon name="drag" class="inline h-4 w-4" /> Seret untuk mengubah urutan.</p>

            <ul id="linkList" class="space-y-2">
                @forelse ($items as $item)
                    <li data-id="{{ $item->id }}" class="rounded-xl border border-ink-700 bg-ink-900/60">
                        <div class="flex flex-col gap-2 p-3 sm:flex-row sm:items-center">
                            <div class="flex items-center gap-2">
                                <span class="drag-handle cursor-grab text-ink-400"><x-icon name="drag" /></span>
                                <span class="text-xl" style="color: {{ $item->icon_color }}">
                                    <x-icon :name="$item->icon ?: $item->typeIcon()" class="h-5 w-5" />
                                </span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-medium {{ $item->is_visible ? '' : 'opacity-40' }}">
                                    {{ $item->title }}
                                </p>
                                <p class="truncate text-xs text-ink-400">
                                    {{ $item->typeLabel() }}{{ $item->type !== 'contact' && $item->url ? ' · '.$item->url : '' }}
                                </p>
                            </div>
                            <span class="badge bg-ink-700 text-ink-200 mt-1 sm:mt-0">
                                {{ $item->click_count }} klik
                            </span>
                            <div class="flex items-center gap-1 mt-1 sm:mt-0 sm:ml-2">
                                <button type="button"
                                        @click="$el.closest('li').querySelector('.edit-panel').classList.toggle('hidden')"
                                        class="rounded-lg p-1.5 text-ink-400 transition-colors duration-fast hover:bg-ink-800"
                                        title="Edit">
                                    <x-icon name="edit" class="h-4 w-4" />
                                </button>
                                <form method="POST" action="{{ route('biolink.items.toggle', $item) }}">
                                    @csrf
                                    <button title="{{ $item->is_visible ? 'Sembunyikan' : 'Tampilkan' }}"
                                            class="rounded-lg p-1.5 text-ink-400 transition-colors duration-fast hover:bg-ink-800">
                                        <x-icon name="eye"
                                                class="h-4 w-4 {{ $item->is_visible ? 'text-blue-400' : 'text-ink-500' }}" />
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('biolink.items.destroy', $item) }}" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                            class="rounded-lg p-1.5 text-ink-400 transition-colors duration-fast hover:bg-red-500/10 hover:text-red-400"
                                            title="Hapus"
                                            @click="confirmDialog({ title: 'Hapus link?', message: 'Konten {{ $item->title }} akan dihapus dari biolink kamu.', danger: true, callback: () => $el.closest('form').submit() })">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="edit-panel hidden border-t border-ink-700 p-4">
                            <form method="POST" action="{{ route('biolink.items.update', $item) }}" class="space-y-4">
                                @csrf @method('PUT')
                                @include('dashboard.biolink._item_form', ['item' => $item])
                                <div class="flex justify-end gap-2">
                                    <button type="button" class="btn-secondary"
                                            @click="$el.closest('.edit-panel').classList.add('hidden')">Batal</button>
                                    <button class="btn-primary"><x-icon name="check" /> Simpan</button>
                                </div>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-ink-400">Belum ada konten. Tambahkan di atas.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <script>
        window.itemForm = (type, icon = '') => ({
            type,
            icon: icon || '',
            iconPickerOpen: false,
            iconSearch: '',
            selectIcon(name) {
                this.icon = name;
                this.iconPickerOpen = false;
                this.iconSearch = '';
            },
        });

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
