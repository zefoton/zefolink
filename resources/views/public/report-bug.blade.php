@extends('public._layout', [
    'title' => 'Laporkan Bug/Error — mysrc.me',
    'description' => 'Laporkan bug atau error yang kamu temukan di mysrc.me: shortlink, biolink, analitik, dashboard, login, atau QR code. Laporan masuk ke antrean tim kami.',
])

@section('content')
<section class="mx-auto max-w-xl px-4 py-16">
    <h1 class="text-3xl font-medium tracking-tightest text-ink-50">Laporkan Bug / Error</h1>
    <p class="mt-2 text-ink-400">
        Menemukan masalah teknis di {{ $siteName }}? Ceritakan di sini. Laporan dikirim ke tim kami di
        <a href="mailto:support@beznproject.com" class="text-ice-300 hover:underline">support@beznproject.com</a>
        dan ditindaklanjuti dari panel admin.
    </p>
    <p class="mt-1 text-xs text-ink-400">
        Mencari tautan berbahaya / pelanggaran? Gunakan halaman
        <a href="{{ route('report') }}" class="text-ice-300 hover:underline">Laporkan Penyalahgunaan</a>.
    </p>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-700/60 bg-emerald-900/20 px-4 py-3 text-sm text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-xl border border-ink-800 bg-ink-900 p-6 sm:p-8 mt-6">
        <form method="POST" action="{{ route('report.bug.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="label">Halaman / URL bermasalah <span class="text-xs font-normal text-ink-400">(opsional)</span></label>
                <input type="text" name="reported_url" value="{{ old('reported_url') }}" placeholder="mysrc.me/xxxx, /@username, dashboard/analytics…" class="input font-mono">
                <x-input-error :messages="$errors->get('reported_url')" class="mt-1" />
            </div>

            <div>
                <label class="label">Bagian yang bermasalah <span class="text-red-500">*</span></label>
                <select name="category" class="input">
                    @foreach (\App\Models\Report::BUG_CATEGORIES as $val => $lbl)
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
                <label class="label">Detail masalah <span class="text-red-500">*</span></label>
                <textarea name="message" rows="4" required minlength="10" placeholder="Apa yang kamu lakukan, apa yang terjadi, dan apa yang seharusnya terjadi?" class="input">{{ old('message') }}</textarea>
                <x-input-error :messages="$errors->get('message')" class="mt-1" />
            </div>

            <div>
                <x-turnstile />
                <x-input-error :messages="$errors->get('cf-turnstile-response')" class="mt-1" />
            </div>

            <div class="flex justify-end">
                <button class="btn-primary">Kirim Laporan Bug</button>
            </div>
        </form>
    </div>
</section>
@endsection
