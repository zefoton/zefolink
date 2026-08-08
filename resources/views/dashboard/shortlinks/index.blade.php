<x-layouts.dashboard title="Shortlinks">
    <div class="card">
        <form method="GET" class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, URL, atau nama…" class="input pl-3">
            </div>
            <select name="sort" class="input sm:w-48" x-data @change="$el.form.submit()">
                <option value="newest" @selected(request('sort')==='newest')>Terbaru</option>
                <option value="oldest" @selected(request('sort')==='oldest')>Terlama</option>
                <option value="most" @selected(request('sort')==='most')>Paling banyak klik</option>
                <option value="least" @selected(request('sort')==='least')>Paling sedikit klik</option>
            </select>
            <button class="btn-secondary">Cari</button>
            <a href="{{ route('shortlinks.create') }}" class="btn-primary"><x-icon name="plus" /> Buat Link</a>
        </form>

        @include('dashboard.shortlinks._table', ['shortlinks' => $shortlinks])
    </div>
</x-layouts.dashboard>
