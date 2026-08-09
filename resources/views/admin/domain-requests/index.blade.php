@php use App\Models\DomainRequest; @endphp
<x-layouts.admin title="Req Domain (Custom Domain)">
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-lg bg-green-900/40 p-3 text-sm text-green-300 border border-green-700">
                {{ session('status') }}
            </div>
        @endif

        {{-- Status filter --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.domain-requests', ['status' => '']) }}"
               class="badge {{ $status === '' ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                Semua ({{ array_sum($counts) }})
            </a>
            @foreach (DomainRequest::STATUSES as $value)
                <a href="{{ route('admin.domain-requests', ['status' => $value]) }}"
                   class="badge {{ $status === $value ? 'bg-morph-600 text-white' : 'bg-gray-700 text-gray-300' }} px-3 py-1.5">
                    {{ $value }} ({{ $counts[$value] }})
                </a>
            @endforeach
        </div>

        {{-- Request list --}}
        <div class="space-y-3">
            @forelse ($requests as $domainRequest)
                <div class="organic-card">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge bg-gray-800 text-gray-300 border border-gray-600 font-mono">{{ $domainRequest->requested_host }}</span>
                                <span class="badge {{ $domainRequest->targetsBiolink() ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : 'bg-gray-700 text-gray-300' }}">
                                    {{ $domainRequest->targetLabel() }}
                                </span>
                                <span class="badge {{ $domainRequest->status === 'verified' ? 'bg-green-900/40 text-green-300 border border-green-700' : ($domainRequest->status === 'accepted' ? 'bg-blue-900/40 text-blue-300 border border-blue-700' : ($domainRequest->status === 'declined' ? 'bg-red-900/40 text-red-300 border border-red-700' : 'bg-amber-900/40 text-amber-300 border border-amber-700')) }}">
                                    {{ $domainRequest->statusLabel() }}
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-gray-400">
                                {{ $domainRequest->full_name }} ({{ $domainRequest->user?->username ?? '—' }})
                                · {{ $domainRequest->email }} · {{ $domainRequest->phone }}
                                · Diajukan {{ $domainRequest->created_at->diffForHumans() }}
                            </p>
                            @if ($domainRequest->purpose)
                                <p class="mt-2 truncate text-sm text-gray-300">Tujuan: {{ $domainRequest->purpose }}</p>
                            @endif
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('admin.domain-requests.show', $domainRequest) }}" class="btn-secondary text-sm">Review</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="organic-card text-center text-sm text-gray-400">
                    Belum ada request custom domain.
                </div>
            @endforelse

            <div class="pt-2">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
