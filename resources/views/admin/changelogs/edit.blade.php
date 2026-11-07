<x-layouts.admin title="Edit Catatan Rilis {{ $changelog->version }}">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.changelogs.index') }}" class="text-xs text-ink-400 hover:text-ink-200 inline-flex items-center gap-1 mb-2 transition-colors">
                    <span>← Kembali ke Daftar</span>
                </a>
                <h1 class="text-2xl font-semibold text-ink-100">Edit Catatan Rilis {{ $changelog->version }}</h1>
                <p class="text-sm text-ink-400 mt-1">Perbarui rincian pembaruan, tanggal, atau poin fitur versi ini.</p>
            </div>
            <a href="{{ route('changelog') }}" target="_blank" class="btn-secondary text-xs inline-flex items-center gap-1.5">
                <x-icon name="external" class="h-4 w-4" />
                <span>Lihat di Web</span>
            </a>
        </div>

        <form method="POST" action="{{ route('admin.changelogs.update', $changelog) }}">
            @method('PUT')
            @include('admin.changelogs._form')
        </form>
    </div>
</x-layouts.admin>
