@extends('public._layout', [
    'title' => 'Laporkan Penyalahgunaan — mysrc.me',
    'description' => 'Laporkan tautan mysrc.me yang melanggar ketentuan: spam, phishing, malware, atau pelanggaran hak cipta. Setiap laporan ditinjau tim moderasi.',
])

@section('content')
<section class="mx-auto max-w-xl px-4 py-16">
    <h1 class="text-3xl font-medium tracking-tightest text-ink-50">Laporkan Penyalahgunaan</h1>
    <p class="mt-2 text-ink-400">
        Menemukan tautan yang melanggar <a href="{{ route('terms') }}" class="text-ice-300 hover:underline">Ketentuan Layanan</a>?
        Laporkan di sini. Laporan dikirim ke tim kami di <a href="mailto:support@beznproject.com" class="text-ice-300 hover:underline">support@beznproject.com</a>.
    </p>
    <p class="mt-1 text-xs text-ink-400">
        Mengalami masalah teknis / error? Gunakan halaman
        <a href="{{ route('report.bug') }}" class="text-ice-300 hover:underline">Laporkan Bug/Error</a>.
    </p>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-700/60 bg-emerald-900/20 px-4 py-3 text-sm text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8 mt-6">
        <form method="POST" action="{{ route('report.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">URL / Link yang dilaporkan <span class="text-red-500">*</span></label>
                <input type="text" name="reported_url" value="{{ old('reported_url') }}" required placeholder="mysrc.me/xxxx atau @username" class="input font-mono">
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
                <label class="label">Email kamu <span class="text-xs font-normal text-ink-400">(opsional, untuk tindak lanjut)</span></label>
                <input type="email" name="reporter_email" value="{{ old('reporter_email', auth()->user()?->email) }}" placeholder="kamu@email.com" class="input">
                <x-input-error :messages="$errors->get('reporter_email')" class="mt-1" />
            </div>

            <div>
                <label class="label">Detail laporan <span class="text-red-500">*</span></label>
                <textarea name="message" rows="4" required placeholder="Jelaskan pelanggaran yang kamu temukan…" class="input">{{ old('message') }}</textarea>
                <x-input-error :messages="$errors->get('message')" class="mt-1" />
            </div>

            <div>
                <x-turnstile />
                <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
            </div>

            <div class="flex justify-end">
                <button class="btn-primary">Kirim Laporan</button>
            </div>
        </form>
    </div>
</section>
@endsection
