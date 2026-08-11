@php
    $name = $domain->dnsName();
    $target = $domain->cnameTarget();
    $txt = $domain->expectedTxt();
    $guideText = "PANDUAN VERIFIKASI DNS — {$domain->host}\n"
        . "CNAME + TXT untuk {$domain->host}\n"
        . "\n"
        . "1. Masuk ke akun penyedia DNS domain {$domain->host} (mis. Cloudflare, Niagahoster, Namecheap, Hostinger), lalu login dengan akun pemilik domain.\n"
        . "2. Pilih domain {$domain->host}, lalu buka menu DNS Management / DNS Records / Zone DNS.\n"
        . "3. Tambahkan record CNAME:\n"
        . "   Type     : CNAME\n"
        . "   Name/Host: {$name}\n"
        . "   Value/Target: {$target}\n"
        . "   CATATAN: target cukup hostname polos — TANPA http:// atau https://. Untuk domain utama (apex) di belakang Cloudflare, CNAME otomatis di-flatten menjadi record A — itu normal dan tetap diperiksa lewat cek langsung ke server.\n"
        . "4. Tambahkan record TXT (bukti kepemilikan):\n"
        . "   Type     : TXT\n"
        . "   Name/Host: {$name}\n"
        . "   Value/Content: {$txt}\n"
        . "   CATATAN: salin token apa adanya (huruf kecil semua, tanpa tanda kutip, tanpa titik di akhir). TXT tidak pernah diproxy — tidak ada pilihan awan, tidak ada protokol.\n"
        . "5. Tunggu DNS menyebar (beberapa menit sampai 24 jam), lalu kembali ke halaman Req Domain di dashboard dan klik tombol verifikasi (tombol muncul setelah domain terdeteksi sampai ke server dan TXT valid).\n"
        . "\n"
        . "Ringkasan:\n"
        . "   Domain : {$domain->host}\n"
        . "   CNAME  : {$name} → {$target}\n"
        . "   TXT    : {$name} → \"{$txt}\"";
@endphp

<div class="dns-guide space-y-4 rounded-card border border-ink-700 bg-ink-900 p-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h3 class="font-semibold text-ink-50">Panduan Verifikasi DNS</h3>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Lengkapi record CNAME + TXT di bawah di panel DNS penyedia domain kamu. Setelah disimpan, DNS perlu
                waktu menyebar (beberapa menit sampai 24 jam). Verifikasi dianggap berhasil saat sistem mendeteksi
                domain sudah benar-benar sampai ke server BeznLink dan TXT kepemilikan valid.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2" x-data="{ copied: '' }">
            <button type="button"
                    @click="copyToClipboard(@js($guideText)); copied = 'guide'; setTimeout(() => copied = '', 2000)"
                    class="btn-secondary shrink-0 text-sm">
                <span x-show="copied !== 'guide'"><x-icon name="copy" class="h-4 w-4" /> Salin Teks</span>
                <span x-show="copied === 'guide'" x-cloak class="text-emerald-300"><x-icon name="check" class="h-4 w-4" /> Tersalin</span>
            </button>
            <button type="button" onclick="window.print()"
                    class="btn-secondary shrink-0 text-sm print:hidden">
                <x-icon name="file-down" class="h-4 w-4" /> Cetak / Simpan PDF
            </button>
        </div>
    </div>

    {{-- Step 1 — login provider --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">1</span>
        <div class="text-sm text-ink-300">
            <p class="font-medium text-ink-100">Masuk ke akun penyedia DNS domain kamu</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Buka situs tempat kamu mendaftar/mengelola DNS domain <code class="code">{{ $domain->host }}</code>
                (mis. Cloudflare, Niagahoster, Namecheap, Hostinger, atau registrar lain), lalu login dengan akun
                pemilik domain.
            </p>
        </div>
    </div>

    {{-- Step 2 — open DNS management --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">2</span>
        <div class="text-sm text-ink-300">
            <p class="font-medium text-ink-100">Buka menu pengelolaan DNS domain</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Pilih domain <code class="code">{{ $domain->host }}</code> lalu cari menu
                <strong class="text-ink-200">DNS Management / DNS Records / Zone DNS</strong>.
            </p>
        </div>
    </div>

    {{-- Step 3 — CNAME --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">3</span>
        <div class="min-w-0 flex-1 text-sm text-ink-300">
            <p class="font-medium text-ink-100">Tambahkan record <span class="text-ice-300">CNAME</span></p>
            <p class="mt-1 text-xs text-ink-400">Klik "Add Record" / "Tambah Record", lalu isi:</p>
            <div class="mt-3 space-y-2" x-data="{ copied: '' }">
                <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                    <div class="min-w-0">
                        <p class="text-xs text-ink-500">Name / Host (Type: CNAME)</p>
                        <p class="truncate font-mono text-sm text-ice-300">{{ $name }}</p>
                    </div>
                    <button type="button"
                            @click="copyToClipboard('{{ $name }}'); copied = 'cname-name'; setTimeout(() => copied = '', 1500)"
                            class="btn-secondary shrink-0 text-xs">
                        <span x-show="copied !== 'cname-name'"><x-icon name="copy" class="h-3.5 w-3.5 inline" /> Salin</span>
                        <span x-show="copied === 'cname-name'" x-cloak class="text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5 inline" /> Tersalin</span>
                    </button>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                    <div class="min-w-0">
                        <p class="text-xs text-ink-500">Value / Target / Content</p>
                        <p class="truncate font-mono text-sm text-ice-300">{{ $target }}</p>
                    </div>
                    <button type="button"
                            @click="copyToClipboard('{{ $target }}'); copied = 'cname-target'; setTimeout(() => copied = '', 1500)"
                            class="btn-secondary shrink-0 text-xs">
                        <span x-show="copied !== 'cname-target'"><x-icon name="copy" class="h-3.5 w-3.5 inline" /> Salin</span>
                        <span x-show="copied === 'cname-target'" x-cloak class="text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5 inline" /> Tersalin</span>
                    </button>
                </div>
            </div>
            @if ($name === '@')
                <p class="mt-2 rounded-input bg-amber-500/10 px-3 py-2 text-xs leading-relaxed text-amber-200 shadow-[inset_0_0_0_1px_rgba(245,158,11,0.25)]">
                    Domain kamu adalah domain utama (apex). Sebagian penyedia DNS (termasuk Cloudflare) sudah
                    mendukung CNAME di root lewat <strong class="text-amber-100">CNAME flattening / ALIAS</strong> —
                    record CNAME kamu otomatis diubah menjadi record A saat disajikan ke internet. Itu normal:
                    verifikasi tetap jalan karena kami memeriksa langsung apakah domain sudah benar-benar sampai ke
                    server BeznLink. Bila penyedia kamu tidak mendukungnya, gunakan subdomain seperti
                    <code class="code">links.{{ $domain->host }}</code>.
                </p>
            @endif

            <div class="mt-2 rounded-input bg-ice-500/10 px-3 py-2 text-xs leading-relaxed text-ice-200 shadow-[inset_0_0_0_1px_rgba(125,211,252,0.3)]">
                <p class="font-semibold text-ice-100">Target adalah hostname polos — tanpa <code class="code">http://</code> atau <code class="code">https://</code></p>
                <p class="mt-1">
                    Isi kolom Target/Value dengan <code class="code">{{ $target }}</code> saja. Beberapa panel DNS menampilkan
                    pilihan <strong class="text-ice-50">HTTP / HTTPS</strong> saat menyimpan record — pilihan itu khusus
                    record bertipe <em>URL Redirect / Forward</em>, bukan untuk CNAME/TXT. Untuk CNAME jangan memilih
                    protokol apa pun dan jangan menambahkan <code class="code">https://</code> di depan target; kalau panel
                    menambahkannya otomatis, hapus kembali.
                </p>
            </div>
        </div>
    </div>

    {{-- Step 4 — TXT --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">4</span>
        <div class="min-w-0 flex-1 text-sm text-ink-300">
            <p class="font-medium text-ink-100">Tambahkan record <span class="text-ice-300">TXT</span> (bukti kepemilikan)</p>
            <p class="mt-1 text-xs text-ink-400">Masih di halaman yang sama, tambah record kedua:</p>
            <div class="mt-3 space-y-2" x-data="{ copied: '' }">
                <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                    <div class="min-w-0">
                        <p class="text-xs text-ink-500">Name / Host (Type: TXT)</p>
                        <p class="truncate font-mono text-sm text-ice-300">{{ $name }}</p>
                    </div>
                    <button type="button"
                            @click="copyToClipboard('{{ $name }}'); copied = 'txt-name'; setTimeout(() => copied = '', 1500)"
                            class="btn-secondary shrink-0 text-xs">
                        <span x-show="copied !== 'txt-name'"><x-icon name="copy" class="h-3.5 w-3.5 inline" /> Salin</span>
                        <span x-show="copied === 'txt-name'" x-cloak class="text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5 inline" /> Tersalin</span>
                    </button>
                </div>
                <div class="flex items-center justify-between gap-3 rounded-input border border-ink-700 bg-ink-800 px-3 py-2">
                    <div class="min-w-0">
                        <p class="text-xs text-ink-500">Value / Content</p>
                        <p class="break-all font-mono text-sm text-ice-300">{{ $domain->expectedTxt() }}</p>
                    </div>
                    <button type="button"
                            @click="copyToClipboard('{{ $domain->expectedTxt() }}'); copied = 'txt-value'; setTimeout(() => copied = '', 1500)"
                            class="btn-secondary shrink-0 text-xs">
                        <span x-show="copied !== 'txt-value'"><x-icon name="copy" class="h-3.5 w-3.5 inline" /> Salin</span>
                        <span x-show="copied === 'txt-value'" x-cloak class="text-emerald-300"><x-icon name="check" class="h-3.5 w-3.5 inline" /> Tersalin</span>
                    </button>
                </div>
            </div>
            <p class="mt-2 text-xs leading-relaxed text-ink-400">
                Salin token persis apa adanya — huruf kecil semua, tanpa tanda kutip, tanpa titik di akhir.
                Token selalu diawali <code class="code">beznlink-verify-</code>. Record TXT tidak pernah di-proxy,
                jadi tidak ada pilihan awan (oranye/abu-abu) dan tidak ada pilihan HTTP/HTTPS untuk record ini.
            </p>
        </div>
    </div>

    {{-- Step 5 — wait --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">5</span>
        <div class="text-sm text-ink-300">
            <p class="font-medium text-ink-100">Tunggu DNS menyebar, lalu verifikasi</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Propagasi DNS bisa butuh beberapa menit sampai 24 jam. Kembali ke halaman ini dan klik
                <strong class="text-ink-200">Cek Ulang Status</strong>, lalu tombol verifikasi muncul saat domain
                terdeteksi sampai ke server dan TXT valid.
            </p>
        </div>
    </div>

    {{-- Step 6 — stuck? contact support --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">6</span>
        <div class="text-sm text-ink-300">
            <p class="font-medium text-ink-100">Domain sudah jalan tapi tetap belum terdeteksi?</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Pastikan record TXT disalin utuh (huruf kecil semua, tanpa tanda kutip). Kalau domain sudah bisa
                dibuka normal tapi status tetap belum terdeteksi setelah menunggu, hubungi kami lewat halaman
                <a href="{{ route('contact') }}" class="font-medium text-ice-300 underline decoration-ice-300/30 underline-offset-4">kontak</a>
                — sertakan nama domain dan screenshot status DNS.
            </p>
        </div>
    </div>
</div>
