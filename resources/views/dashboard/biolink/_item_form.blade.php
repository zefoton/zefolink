@php
    $item = $item ?? null;
    $type = old('type', $item->type ?? 'link');
    $content = is_array($item->content ?? null) ? $item->content : [];
    $iconGroups = config('icons.groups');
@endphp

<div x-data="itemForm(@js($type), @js($content['images'] ?? []), @js(old('icon', $item->icon ?? '')))" class="space-y-4">
    <div>
        <label class="label">Tipe Konten</label>
        <select name="type" x-model="type" class="input">
            <option value="link">Link Card</option>
            <option value="social">Tombol Sosial Media</option>
            <option value="video">Video Embed</option>
            <option value="gallery">Galeri Gambar</option>
            <option value="contact">Kontak</option>
            <option value="product">Product Showcase</option>
            <option value="donate">Tombol Donasi</option>
        </select>
    </div>

    <div>
        <label class="label">Judul</label>
        <input type="text" name="title" required maxlength="255" value="{{ old('title', $item->title ?? '') }}" placeholder="Judul konten…" class="input">
    </div>

    {{-- Link card --}}
    <div x-show="type === 'link'" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="label">URL</label>
            <input type="url" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="https://…" class="input">
        </div>
        <div>
            <label class="label">Icon (opsional)</label>
            <input type="hidden" name="icon" x-model="icon" :value="icon">
            <div class="relative">
                <button type="button" @click="iconPickerOpen = !iconPickerOpen"
                        class="flex w-full items-center gap-2 rounded-lg border border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-800">
                    <span x-show="!icon" class="text-sm text-gray-400"><x-icon name="search" class="h-4 w-4 inline" /> Pilih icon…</span>
                    @foreach ($iconGroups as $group => $icons)
                        @foreach ($icons as $name)
                            <span x-show="icon === '{{ $name }}'" class="text-xl">
                                <x-icon :name="$name" class="h-5 w-5 inline" />
                            </span>
                        @endforeach
                    @endforeach
                    <span class="ml-auto text-gray-400"><x-icon name="chevron-down" class="h-4 w-4" /></span>
                </button>

                <div x-show="iconPickerOpen" @click.outside="iconPickerOpen = false"
                     class="absolute z-20 mt-2 w-72 rounded-xl border border-gray-200 bg-white p-3 shadow-xl dark:border-gray-700 dark:bg-gray-900">
                    <input type="search" x-model="iconSearch" placeholder="Cari icon…" class="input mb-3">
                    <div class="max-h-56 space-y-3 overflow-y-auto pr-1">
                        @foreach ($iconGroups as $group => $icons)
                            <div>
                                <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $group }}</p>
                                <div class="grid grid-cols-6 gap-1">
                                    @foreach ($icons as $name)
                                        <button type="button" title="{{ $name }}" @click="selectIcon('{{ $name }}')"
                                                x-show="iconSearch === '' || '{{ $name }}'.includes(iconSearch.toLowerCase())"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg p-1 text-gray-600 hover:bg-indigo-50 hover:text-indigo-600 dark:text-gray-300 dark:hover:bg-indigo-500/10"
                                                :class="icon === '{{ $name }}' ? 'bg-indigo-50 text-indigo-600 ring-2 ring-indigo-400 dark:bg-indigo-500/10 dark:text-indigo-400' : ''">
                                            <x-icon :name="$name" class="h-5 w-5" />
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div>
            <label class="label">Warna Icon</label>
            <input type="color" name="icon_color" value="{{ old('icon_color', $item->icon_color ?? '#6366f1') }}" class="h-10 w-full rounded-lg border-gray-300 dark:border-gray-600">
        </div>
    </div>

    {{-- Social media button --}}
    <div x-show="type === 'social'" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="label">Platform</label>
            <select name="platform" class="input">
                @foreach (config('icons.brands') as $p)
                    <option value="{{ $p }}" @selected(old('platform', $content['platform'] ?? '') === $p)>{{ ucfirst($p) }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <label class="label">URL Profil</label>
            <input type="url" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="https://instagram.com/…" class="input">
        </div>
    </div>

    {{-- Video embed --}}
    <div x-show="type === 'video'">
        <label class="label">URL Video (YouTube / Vimeo / TikTok)</label>
        <input type="url" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="https://www.youtube.com/watch?v=…" class="input">
        <p class="mt-1 text-xs text-gray-400">Ditampilkan sebagai embed (iframe) di halaman biolink kamu.</p>
    </div>

    {{-- Image gallery --}}
    <div x-show="type === 'gallery'">
        <label class="label">Gambar (URL)</label>
        <template x-for="(img, i) in images" :key="i">
            <div class="mb-2 flex gap-2">
                <input type="url" :name="`images[${i}]`" x-model="images[i]" placeholder="https://…" class="input">
                <button type="button" @click="images.splice(i, 1)" class="btn-secondary shrink-0"><x-icon name="x" class="h-4 w-4" /></button>
            </div>
        </template>
        <button type="button" @click="images.push('')" class="btn-secondary"><x-icon name="plus" class="h-4 w-4" /> Tambah Gambar</button>
    </div>

    {{-- Contact --}}
    <div x-show="type === 'contact'" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="label">Email</label>
            <input type="email" name="contact_email" value="{{ old('contact_email', $content['email'] ?? '') }}" placeholder="nama@email.com" class="input">
        </div>
        <div>
            <label class="label">Telepon</label>
            <input type="text" name="contact_phone" value="{{ old('contact_phone', $content['phone'] ?? '') }}" placeholder="+62 812 3456 7890" class="input">
        </div>
        <div>
            <label class="label">WhatsApp</label>
            <input type="text" name="contact_whatsapp" value="{{ old('contact_whatsapp', $content['whatsapp'] ?? '') }}" placeholder="6281234567890" class="input">
        </div>
        <div>
            <label class="label">Alamat</label>
            <input type="text" name="contact_address" value="{{ old('contact_address', $content['address'] ?? '') }}" placeholder="Kota / alamat" class="input">
        </div>
    </div>

    {{-- Product showcase --}}
    <div x-show="type === 'product'" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
            <label class="label">URL Produk</label>
            <input type="url" name="url" value="{{ old('url', $item->url ?? '') }}" placeholder="https://tokopedia.com/…" class="input">
        </div>
        <div class="sm:col-span-2">
            <label class="label">URL Gambar Produk</label>
            <input type="url" name="product_image" value="{{ old('product_image', $content['image'] ?? '') }}" placeholder="https://…" class="input">
        </div>
        <div>
            <label class="label">Harga</label>
            <input type="number" name="product_price" min="0" step="0.01" value="{{ old('product_price', $content['price'] ?? '') }}" placeholder="99000" class="input">
        </div>
        <div>
            <label class="label">Mata Uang</label>
            <input type="text" name="product_currency" maxlength="3" value="{{ old('product_currency', $content['currency'] ?? 'IDR') }}" placeholder="IDR" class="input uppercase">
        </div>
    </div>

    {{-- Donate --}}
    <div x-show="type === 'donate'">
        <label class="label">URL Donasi</label>
        <input type="url" name="url" value="{{ old('url', $item->url ?? config('shortlink.donate_url')) }}" placeholder="{{ config('shortlink.donate_url') }}" class="input">
    </div>
</div>
