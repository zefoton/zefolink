<x-layouts.admin title="Laporan Pengguna">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Type filter: abuse vs bug --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports', ['type' => '', 'status' => request('status')]) }}"
               class="badge {{ $type === '' ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                Semua ({{ array_sum($typeCounts) }})
            </a>
            <a href="{{ route('admin.reports', ['type' => 'abuse', 'status' => request('status')]) }}"
               class="badge {{ $type === 'abuse' ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                Penyalahgunaan ({{ $typeCounts['abuse'] }})
            </a>
            <a href="{{ route('admin.reports', ['type' => 'bug', 'status' => request('status')]) }}"
               class="badge {{ $type === 'bug' ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                Bug/Error ({{ $typeCounts['bug'] }})
            </a>
        </div>

        {{-- Status filter --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports', ['type' => $type, 'status' => '']) }}"
               class="badge {{ ! request('status') ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                Semua status ({{ array_sum($counts) }})
            </a>
            @foreach (['open', 'reviewing', 'resolved'] as $status)
                <a href="{{ route('admin.reports', ['type' => $type, 'status' => $status]) }}"
                   class="badge {{ request('status') === $status ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                    {{ ucfirst($status) }} ({{ $counts[$status] }})
                </a>
            @endforeach
        </div>

        {{-- Report list --}}
        <div class="space-y-3">
            @forelse ($reports as $report)
                <div class="organic-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge bg-gray-700 text-gray-300 font-mono">#{{ $report->id }}</span>
                                <span class="badge {{ $report->type === 'bug' ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : 'bg-gray-800 text-gray-300 border border-gray-600' }} uppercase">
                                    {{ $report->type }}
                                </span>
                                <span class="badge {{ $report->category === 'phishing' || $report->category === 'malware' ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-amber-900/40 text-amber-300 border border-amber-700' }} uppercase">
                                    {{ $report->category }}
                                </span>
                                <span class="badge {{ $report->status === 'resolved' ? 'bg-green-900/40 text-green-300 border border-green-700' : ($report->status === 'reviewing' ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : 'bg-gray-700 text-gray-300') }}">
                                    {{ $report->status }}
                                </span>
                            </div>
                            @if ($report->reported_url)
                                <p class="mt-2 truncate font-mono text-sm text-morph-300">{{ $report->reported_url }}</p>
                            @endif
                            <p class="mt-1 text-xs text-gray-400">
                                Pelapor: {{ $report->reporter_email ?? 'anonim' }} ·
                                {{ $report->created_at->diffForHumans() }}
                            </p>
                            <p class="mt-2 whitespace-pre-wrap text-sm text-gray-300">{{ $report->message }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="flex items-center gap-2">
                                @csrf @method('PUT')
                                <select name="status" class="input text-sm py-1.5">
                                    @foreach (['open', 'reviewing', 'resolved'] as $status)
                                        <option value="{{ $status }}" @selected($report->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn-secondary text-sm">Simpan</button>
                            </form>
                            <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="button" class="rounded-lg p-1.5 text-gray-400 hover:bg-red-900/20 hover:text-red-400 transition-colors" title="Hapus"
                                        @click="confirmDialog({ title: 'Hapus laporan?', message: 'Laporan ini akan dihapus permanen.', danger: true, callback: () => $el.closest('form').submit() })">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="organic-card text-center text-sm text-gray-400">
                    Tidak ada laporan.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
