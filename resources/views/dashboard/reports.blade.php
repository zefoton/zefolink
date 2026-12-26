<x-layouts.dashboard title="Laporan">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-5">
        {{-- Form buat laporan --}}
        <div class="lg:col-span-2">
            <div class="organic-card">
                <h2 class="mb-1 font-semibold text-ink-100">Buat Laporan</h2>
                <p class="mb-4 text-sm text-ink-400">
                    Laporkan tautan yang mencurigakan atau melanggar ketentuan. Status laporan akan diproses tim kami.
                </p>

                @if (session('status'))
                    <div class="mb-4 rounded-xl border border-emerald-700/60 bg-emerald-900/20 px-4 py-3 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('reports.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label class="label">URL / Link yang dilaporkan <span class="text-red-500">*</span></label>
                        <input type="text" name="reported_url" value="{{ old('reported_url') }}" required
                               placeholder="mysrc.me/xxxx atau @username" class="input font-mono">
                        <x-input-error :messages="$errors->get('reported_url')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">Kategori <span class="text-red-500">*</span></label>
                        <select name="category" class="input">
                            @foreach (['spam' => 'Spam', 'phishing' => 'Phishing / Penipuan', 'malware' => 'Malware / Virus', 'abuse' => 'Pelecehan / Kekerasan', 'copyright' => 'Pelanggaran Hak Cipta', 'other' => 'Lainnya'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('category') === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category')" class="mt-1" />
                    </div>

                    <div>
                        <label class="label">Detail laporan <span class="text-red-500">*</span></label>
                        <textarea name="message" rows="4" required minlength="10"
                                  placeholder="Jelaskan pelanggaran yang kamu temukan…" class="input">{{ old('message') }}</textarea>
                        <x-input-error :messages="$errors->get('message')" class="mt-1" />
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            <x-icon name="flag" class="h-4 w-4" /> Kirim Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Daftar laporan + progres --}}
        <div class="lg:col-span-3">
            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="badge bg-ink-700 px-3 py-1.5 text-ink-200">Semua ({{ $reports->total() }})</span>
                <span class="badge bg-amber-900/20 px-3 py-1.5 text-amber-300 border border-amber-700/60">Open ({{ $counts['open'] }})</span>
                <span class="badge bg-blue-900/20 px-3 py-1.5 text-blue-300 border border-blue-700/60">Review ({{ $counts['reviewing'] }})</span>
                <span class="badge bg-emerald-900/20 px-3 py-1.5 text-emerald-300 border border-emerald-700/60">Solved ({{ $counts['resolved'] }})</span>
            </div>

            <div class="space-y-4">
                @forelse ($reports as $report)
                    @php
                        $steps = ['open', 'reviewing', 'resolved'];
                        $index = array_search($report->status, $steps);
                        $labels = ['open' => 'Open', 'reviewing' => 'Review', 'resolved' => 'Solved'];
                        $colors = ['open' => 'bg-amber-500', 'reviewing' => 'bg-blue-500', 'resolved' => 'bg-emerald-500'];
                    @endphp
                    <div class="organic-card">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="badge bg-ink-700 font-mono text-ink-200">#{{ $report->id }}</span>
                                @if ($report->type === 'bug')
                                    <span class="badge bg-blue-900/20 text-blue-300 border border-blue-700/60 uppercase">
                                        <x-icon name="bug" class="inline h-3 w-3" /> Bug
                                    </span>
                                @endif
                                <span class="badge {{ in_array($report->category, ['phishing', 'malware']) ? 'bg-red-900/20 text-red-300 border border-red-700/60' : 'bg-amber-900/20 text-amber-300 border border-amber-700/60' }} uppercase">
                                    {{ $report->category }}
                                </span>
                            </div>
                            <span class="text-xs text-ink-400">
                                Diajukan {{ $report->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <p class="mt-3 truncate font-mono text-sm text-ice-300">{{ $report->reported_url }}</p>
                        <p class="mt-2 whitespace-pre-wrap text-sm text-ink-200">{{ $report->message }}</p>

                        {{-- Progres status: Open → Review → Solved --}}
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
                                                {{ $state === 'done' ? 'border-emerald-500 bg-emerald-500 text-white' : ($state === 'current' ? 'border-blue-500 bg-blue-500 text-white shadow-morph' : 'border-ink-600 bg-ink-800 text-ink-400') }}">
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
                    </div>
                @empty
                    <div class="organic-card text-center text-sm text-ink-400">
                        <x-icon name="flag" class="mx-auto h-8 w-8 text-ink-600" />
                        <p class="mt-2">Belum ada laporan. Buat laporan pertama kamu di kolom sebelah kiri.</p>
                    </div>
                @endforelse

                <div class="pt-2">
                    {{ $reports->links() }}
                </div>
            </div>
        </div>
    </div>
</x-layouts.dashboard>
