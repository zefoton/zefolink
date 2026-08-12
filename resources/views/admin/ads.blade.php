<x-layouts.admin title="Kelola Iklan">
    <div class="organic-card">
        <h2 class="mb-4 font-semibold text-gray-100">Iklan Halaman Pengalihan (Splash)</h2>
        <p class="mb-4 text-sm text-gray-400">Script iklan Google AdSense ditampilkan <strong class="text-gray-200">hanya</strong> di halaman pengalihan shortlink. Halaman lain tidak memuat iklan.</p>

        <form method="POST" action="{{ route('admin.ads.update') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div>
                    <label class="label">Status</label>
                    <select name="is_active" class="input">
                        <option value="1" {{ ($ad && $ad->is_active) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (! $ad || ! $ad->is_active) ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="label">Script Google AdSense (meta tag)</label>
                <p class="mb-2 text-xs text-gray-500">Hanya mendukung script Google AdSense. Jangan tambahkan tag lain selain script AdSense yang diberikan Google.</p>
                <textarea name="script" rows="4" class="input font-mono text-xs" placeholder='<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-XXXX" crossorigin="anonymous"></script>' required>{{ $ad ? $ad->script : '' }}</textarea>
                <x-input-error :messages="$errors->get('script')" class="mt-1" />
            </div>

            <div class="flex gap-2">
                <button type="submit" class="btn-primary">Simpan</button>
            </div>
        </form>
    </div>

    <div class="mt-6 organic-card">
        <h3 class="mb-3 font-semibold text-gray-100">Analitik Iklan</h3>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-input border border-ink-700 bg-ink-900 p-4">
                <p class="text-xs text-gray-400">Tampilan (Impressions)</p>
                <p class="text-2xl font-semibold text-gray-200">{{ number_format($ad->impressions ?? 0) }}</p>
            </div>
            <div class="rounded-input border border-ink-700 bg-ink-900 p-4">
                <p class="text-xs text-gray-400">Klik</p>
                <p class="text-2xl font-semibold text-gray-200">{{ number_format($ad->clicks ?? 0) }}</p>
            </div>
            <div class="rounded-input border border-ink-700 bg-ink-900 p-4">
                <p class="text-xs text-gray-400">Terakhir Tampil</p>
                <p class="text-sm text-gray-200">{{ ($ad && $ad->last_impression_at) ? $ad->last_impression_at->diffForHumans() : 'Belum ada' }}</p>
            </div>
        </div>
    </div>

    <div class="mt-6 organic-card">
        <h3 class="mb-3 font-semibold text-gray-100">Cara Membuat Akun Google AdSense</h3>
        <ol class="list-decimal space-y-2 pl-5 text-sm text-gray-300">
            <li>Buka <a href="https://adsense.google.com" target="_blank" rel="noopener noreferrer" class="text-morph-300 underline decoration-morph-300/30 underline-offset-4">https://adsense.google.com</a> dan masuk dengan akun Google.</li>
            <li>Klik <strong class="text-gray-200">Daftar</strong> dan isi data situs/web Anda (URL situs, negara, bahasa).</li>
            <li>Verifikasi identitas dan alamat pembayaran (data pribadi + NPWP/W-8 jika diperlukan).</li>
            <li>Hubungkan situs ke AdSense dengan menambahkan <strong class="text-gray-200">kode snippet</strong> ke halaman situs, atau menunggu review otomatis Google.</li>
            <li>Tunggu proses review Google (bisa beberapa hari sampai beberapa minggu).</li>
            <li>Setelah disetujui, buat <strong class="text-gray-200">Unit Iklan</strong> di dashboard AdSense (tipi "Display" / "In-feed" / "In-article" sesuai kebutuhan).</li>
            <li>Salin <strong class="text-gray-200">script snippet</strong> yang diberikan Google (biasanya diawali <code class="code">&lt;script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-..."&gt;&lt;/script&gt;</code>).</li>
            <li>Tempelkan script tersebut ke textarea di halaman ini, aktifkan, lalu simpan.</li>
            <li>Iklan akan muncul di halaman pengalihan shortlink sesuai format yang dipilih di AdSense.</li>
        </ol>
        <p class="mt-3 text-xs text-gray-500">Catatan: Google menetapkan kebijakan sendiri. Pastikan konten situs memenuhi syarat AdSense agar akun tidak ditolak.</p>
    </div>
</x-layouts.admin>
