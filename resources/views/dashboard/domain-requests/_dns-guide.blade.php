@php
    $name = $domain->dnsName();
    $target = $mainDomain;
@endphp

<div class="space-y-4 rounded-card border border-ink-700 bg-ink-900 p-5">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h3 class="font-semibold text-ink-50">Panduan Verifikasi DNS</h3>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Lengkapi dua record di bawah di panel DNS penyedia domain kamu. Setelah disimpan, DNS perlu waktu
                menyebar (beberapa menit sampai 24 jam) sebelum bisa diverifikasi.
            </p>
        </div>
        <button type="button" onclick="window.print()"
                class="btn-secondary shrink-0 text-sm">
            <x-icon name="file-down" class="h-4 w-4" /> Cetak / Simpan PDF
        </button>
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
                    Domain kamu adalah domain utama (apex). Bila penyedia tidak mendukung CNAME di root,
                    gunakan <strong class="text-amber-300">A record</strong> dengan alamat IP server
                    <code class="code">{{ $target }}</code> — atau sarankan subdomain seperti
                    <code class="code">links.{{ $domain->host }}</code>.
                </p>
            @endif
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
        </div>
    </div>

    {{-- Step 5 — wait --}}
    <div class="flex gap-3">
        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-ice-300 text-sm font-bold text-ink-950">5</span>
        <div class="text-sm text-ink-300">
            <p class="font-medium text-ink-100">Tunggu DNS menyebar</p>
            <p class="mt-1 text-xs leading-relaxed text-ink-400">
                Propagasi DNS bisa butuh beberapa menit sampai 24 jam. Cek ulang record yang sudah tersimpan
                sebelum memverifikasi.
            </p>
        </div>
    </div>
</div>
