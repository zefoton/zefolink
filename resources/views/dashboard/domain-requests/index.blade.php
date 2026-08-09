<x-layouts.dashboard title="Req Domain">
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-xl font-medium tracking-tightest text-ink-50">Req Domain</h1>
                <p class="mt-1 text-sm text-ink-400">
                    Pakai domain sendiri untuk shortlink &amp; biolink kamu. Ajukan, donasi, lalu verifikasi DNS — tanpa ribet.
                </p>
            </div>
            <a href="{{ route('domain-requests.create') }}" class="btn-primary shrink-0">
                <x-icon name="plus" class="h-4 w-4" /> Ajukan Domain
            </a>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <span class="badge bg-ink-700 px-3 py-1.5 text-ink-200">Semua ({{ $requests->total() }})</span>
            <span class="badge bg-amber-900/20 border border-amber-700/60 px-3 py-1.5 text-amber-300">Menunggu ({{ $counts['pending'] }})</span>
            <span class="badge bg-blue-900/20 border border-blue-700/60 px-3 py-1.5 text-blue-300">Disetujui ({{ $counts['accepted'] }})</span>
            <span class="badge bg-emerald-900/20 border border-emerald-700/60 px-3 py-1.5 text-emerald-300">Terverifikasi ({{ $counts['verified'] }})</span>
            <span class="badge bg-red-900/20 border border-red-700/60 px-3 py-1.5 text-red-300">Ditolak ({{ $counts['declined'] }})</span>
        </div>

        <div class="space-y-4">
            @forelse ($requests as $request)
                @php
                    $declined = $request->isDeclined();
                    $steps = ['pending', 'accepted', 'verified'];
                    $index = array_search($request->status, $steps);
                    $labels = ['pending' => 'Menunggu', 'accepted' => 'Disetujui', 'verified' => 'Terverifikasi'];
                    $colors = ['pending' => 'bg-amber-500', 'accepted' => 'bg-blue-500', 'verified' => 'bg-emerald-500'];
                @endphp
                <div class="organic-card">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge bg-ink-700 font-mono text-ink-200">{{ $request->requested_host }}</span>
                            <span class="badge bg-ink-800 text-ink-300">{{ $request->targetLabel() }}</span>
                        </div>
                        <span class="text-xs text-ink-400">Diajukan {{ $request->created_at->diffForHumans() }}</span>
                    </div>

                    @if ($declined)
                        <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                            <span class="badge bg-red-900/20 border border-red-700/60 text-red-300">
                                <x-icon name="x" class="inline h-3.5 w-3.5" /> Ditolak
                            </span>
                            <a href="{{ route('domain-requests.show', $request) }}" class="btn-secondary text-sm">Lihat Detail</a>
                        </div>
                    @else
                        <div class="mt-5">
                            <div class="flex items-center">
                                @foreach ($steps as $i => $step)
                                    @php
                                        $state = $i < $index ? 'done' : ($i === $index ? 'current' : 'todo');
                                    @endphp
                                    <div class="flex flex-1 flex-col items-center">
                                        <div class="flex w-full items-center">
                                            <div class="h-1 flex-1 rounded-full {{ $i === 0 ? 'bg-transparent' : ($i <= $index ? 'bg-emerald-500' : 'bg-ink-700') }}"></div>
                                            <div class="flex h-8 w-8 items-center justify-center rounded-full border-2 text-xs font-bold transition-all duration-fast
                                                {{ $state === 'done' ? 'border-emerald-500 bg-emerald-500 text-white' : ($state === 'current' ? 'border-blue-500 bg-blue-500 text-white' : 'border-ink-600 bg-ink-800 text-ink-400') }}">
                                                @if ($state === 'done')
                                                    <x-icon name="check" class="h-4 w-4" />
                                                @else
                                                    {{ $i + 1 }}
                                                @endif
                                            </div>
                                            <div class="h-1 flex-1 rounded-full {{ $i === count($steps) - 1 ? 'bg-transparent' : ($i < $index ? 'bg-emerald-500' : 'bg-ink-700') }}"></div>
                                        </div>
                                        <span class="mt-1.5 text-xs font-medium {{ $state === 'current' ? 'text-blue-400' : ($state === 'done' ? 'text-emerald-400' : 'text-ink-400') }}">
                                            {{ $labels[$step] }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-4 flex flex-wrap items-center justify-end gap-2">
                            @if ($request->isAccepted() && $request->domain)
                                <a href="{{ route('domain-requests.show', $request) }}" class="btn-secondary text-sm">
                                    <x-icon name="globe" class="h-4 w-4" /> Verifikasi DNS
                                </a>
                            @else
                                <a href="{{ route('domain-requests.show', $request) }}" class="btn-secondary text-sm">Lihat Detail</a>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="organic-card text-center text-sm text-ink-400">
                    <x-icon name="globe" class="mx-auto h-8 w-8 text-ink-600" />
                    <p class="mt-2">Belum ada request domain. Ajukan domain pertama kamu.</p>
                    <a href="{{ route('domain-requests.create') }}" class="btn-primary mt-4">Ajukan Domain</a>
                </div>
            @endforelse

            <div class="pt-2">
                {{ $requests->links() }}
            </div>
        </div>
    </div>
</x-layouts.dashboard>
