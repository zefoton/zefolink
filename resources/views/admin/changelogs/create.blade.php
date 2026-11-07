<x-layouts.admin title="Tambah Catatan Rilis">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.changelogs.index') }}" class="text-xs text-ink-400 hover:text-ink-200 inline-flex items-center gap-1 mb-2 transition-colors">
                    <span>← Kembali ke Daftar</span>
                </a>
                <h1 class="text-2xl font-semibold text-ink-100">Tambah Catatan Rilis</h1>
                <p class="text-sm text-ink-400 mt-1">Buat pengumuman versi baru sistem untuk ditampilkan kepada publik.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.changelogs.store') }}">
            @include('admin.changelogs._form')
        </form>
    </div>
</x-layouts.admin>
