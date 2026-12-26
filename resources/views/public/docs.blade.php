@extends('public._layout', [
    'title' => 'Dokumentasi - mysrc - Zefolink',
    'description' => 'Panduan lengkap mysrc - Zefolink: cara pemasangan self-host dari GitHub, shortlink, kode kustom, proteksi password, QR code, halaman biolink, dan analitik klik.',
])

@php
    $base = \App\Support\SiteSettings::baseHost();
    $anonMonths = \App\Support\SiteSettings::anonymousTtlMonths();
    $githubUrl = \App\Support\SiteSettings::githubUrl() ?: 'https://github.com/zefoton/zefolink';
    $repoSlug = preg_replace('#\.git$#', '', basename(rtrim($githubUrl, '/'))) ?: 'zefolink';
@endphp

@section('content')
<section class="mx-auto max-w-[1200px] px-6 py-16">
    <div class="grid grid-cols-1 gap-10 lg:grid-cols-[240px_1fr]">

        {{-- Sidebar TOC --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <p class="mb-3 text-[11px] font-semibold uppercase tracking-[0.14em] text-[var(--zf-dim)]">Daftar Isi</p>
            <nav class="space-y-1 text-sm">
                @foreach ([
                    'apa-itu' => 'Apa itu mysrc - Zefolink',
                    'pemasangan' => 'Cara Pemasangan (Self-Host)',
                    'turnstile-admin' => 'Turnstile & GitHub di Admin',
                    'tanpa-login' => 'Pakai tanpa login',
                    'dengan-akun' => 'Fitur setelah login',
                    'shortlink' => 'Membuat shortlink',
                    'password' => 'Password & kadaluarsa',
                    'analytics' => 'Analytics',
                    'biolink' => 'Biolink',
                    'qr' => 'QR code',
                    'bantuan' => 'Bantuan & lupa password',
                    'faq' => 'FAQ',
                ] as $id => $label)
                    <a href="#{{ $id }}" class="block rounded-xl px-3 py-1.5 text-xs text-[var(--zf-muted)] transition-colors hover:bg-[var(--zf-subtle)] hover:text-white">{{ $label }}</a>
                @endforeach
            </nav>

            <div class="mt-6 space-y-2 border-t border-[var(--zf-divider)] pt-4">
                <a href="{{ config('shortlink.donate_url', 'https://zefoton.com/donate-id') }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center gap-2 rounded-xl border border-[#00B67A]/30 bg-[#00B67A]/10 px-3 py-2 text-xs font-semibold text-[#34D399] transition hover:bg-[#00B67A]/20 hover:text-white">
                    <x-icon name="heart" class="h-3.5 w-3.5 shrink-0" />
                    Donasi Komputasi
                </a>
                @if (\App\Support\SiteSettings::githubUrl())
                    <a href="{{ \App\Support\SiteSettings::githubUrl() }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-2 rounded-xl border border-[#3B5BFF]/30 bg-[#3B5BFF]/10 px-3 py-2 text-xs font-semibold text-[#9EB2FF] transition hover:bg-[#3B5BFF]/20 hover:text-white">
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/>
                        </svg>
                        GitHub
                    </a>
                @endif
            </div>
        </aside>

        {{-- Content --}}
        <div class="space-y-14 max-w-[760px]">
            <div>
                <p class="zf-eyebrow">Dokumentasi Resmi</p>
                <h1 class="mt-3 font-display text-[34px] font-bold tracking-[-0.03em] text-white sm:text-[44px]">Dokumentasi</h1>
                <p class="mt-3 text-[16px] leading-[1.6] text-[var(--zf-muted)]">
                    Panduan penggunaan dan pemasangan mandiri {{ $siteName }} oleh Zefoton Technologies.
                </p>
            </div>

            <section id="apa-itu">
                <h2 class="font-display text-2xl font-bold text-white">Apa itu {{ $siteName }}?</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    {{ $siteName }} adalah platform <strong>shortlink</strong> dan <strong>biolink</strong> open-source dengan
                    <strong>analitik privasi-first</strong>. Anda dapat langsung memakainya atau memasangnya sendiri di server VPS
                    menggunakan Docker dan PostgreSQL 17.
                </p>
            </section>

            <section id="pemasangan">
                <h2 class="font-display text-2xl font-bold text-white">Cara Pemasangan (Self-Host)</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Pastikan server Anda sudah memiliki <strong>Git</strong>, <strong>Docker</strong>, dan <strong>Docker Compose</strong>.
                    URL repository aktif yang diatur di panel admin saat ini:
                    <a href="{{ $githubUrl }}" target="_blank" rel="noopener noreferrer" class="text-[#9EB2FF] underline underline-offset-4 hover:text-white font-mono text-xs break-all">{{ $githubUrl }}</a>.
                </p>

                <div class="mt-5 space-y-4">
                    <div class="rounded-[18px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#9EB2FF]">1. Clone Repository</p>
                        <pre class="mt-3 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#E0E7FF]"><code>git clone {{ $githubUrl }}
cd {{ $repoSlug }}</code></pre>
                    </div>

                    <div class="rounded-[18px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#9EB2FF]">2. Siapkan Environment</p>
                        <pre class="mt-3 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#E0E7FF]"><code>cp .env.docker.example .env.docker
nano .env.docker</code></pre>
                        <p class="mt-3 text-xs leading-relaxed text-[var(--zf-muted)]">
                            Isi minimal: <code class="code">DB_PASSWORD</code>, <code class="code">ADMIN_EMAIL</code>, dan <code class="code">ADMIN_PASSWORD</code>.
                            Untuk kemudahan instalasi awal, biarkan <code class="code">TURNSTILE_ENABLED=false</code>.
                        </p>
                    </div>

                    <div class="rounded-[18px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#9EB2FF]">3. Jalankan dengan Docker Compose</p>
                        <pre class="mt-3 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#E0E7FF]"><code>docker compose --env-file .env.docker up -d --build
docker compose --env-file .env.docker ps</code></pre>
                        <p class="mt-3 text-xs leading-relaxed text-[var(--zf-muted)]">
                            Secara default aplikasi aktif di port <code class="code">9090</code> (akses via <code class="code">http://IP-SERVER:9090</code>).
                            Untuk menjalankan langsung di port 80 tanpa reverse proxy, gunakan <code class="code">PORT=80 ./start.sh</code>.
                        </p>
                    </div>

                    <div class="rounded-[18px] border border-[var(--zf-border)] bg-[var(--zf-surface)] p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-[#9EB2FF]">4. Update &amp; Backup</p>
                        <pre class="mt-3 overflow-x-auto font-mono text-[12px] leading-relaxed text-[#E0E7FF]"><code># Backup database manual ke folder ./backups/
./backup.sh

# Restore dari file backup
./restore.sh backups/nama-file.dump.gz</code></pre>
                    </div>
                </div>
            </section>

            <section id="turnstile-admin">
                <h2 class="font-display text-2xl font-bold text-white">Pengaturan GitHub &amp; Cloudflare Turnstile</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Masuk ke <strong>Console Admin &rarr; Pengaturan</strong> (<code class="code">/admin/settings</code>) untuk mengatur:
                </p>
                <ul class="mt-3 list-disc space-y-2 pl-5 text-[15px] text-[var(--zf-prose)]">
                    <li><strong>URL Repository GitHub:</strong> otomatis tampil di navbar, beranda, dan halaman dokumentasi ini.</li>
                    <li><strong>Cloudflare Turnstile:</strong> default <strong>nonaktif</strong>. Anda dapat mengaktifkan toggle on/off serta mengisi <em>Site Key</em> dan <em>Secret Key</em> kapan saja tanpa mengedit file <code class="code">.env</code>.</li>
                    <li><strong>Mail Server (SMTP):</strong> mendukung Brevo, Mailgun, SMTP kustom, atau mode log lokal.</li>
                </ul>
            </section>

            <section id="tanpa-login">
                <h2 class="font-display text-2xl font-bold text-white">Pakai tanpa login</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Anda tidak wajib mendaftar untuk memperpendek tautan. Langsung dari
                    <a href="{{ route('home') }}" class="text-[#9EB2FF] underline underline-offset-4 hover:text-white">beranda</a>:
                </p>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-[15px] text-[var(--zf-prose)]">
                    <li>Tempel URL panjang di kolom input utama.</li>
                    <li>(Opsional) isi langsung kolom slug kustom di bawahnya.</li>
                    <li>Klik <strong>Perpendek Link</strong> untuk mendapatkan tautan singkat dan QR code.</li>
                </ol>
                <div class="mt-4 rounded-[16px] border border-[#F6B94E]/30 bg-[#F6B94E]/10 p-4 text-sm text-[#FDE68A]">
                    <strong>Catatan:</strong> tautan anonim otomatis kadaluarsa setelah <strong>{{ $anonMonths }} bulan</strong>.
                    <a href="{{ route('register') }}" class="font-semibold underline underline-offset-4">Daftar gratis</a> untuk tautan permanen, password, dan analitik.
                </div>
            </section>

            <section id="dengan-akun">
                <h2 class="font-display text-2xl font-bold text-white">Fitur setelah login</h2>
                <ul class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['infinity', 'Link permanen', 'Tidak kadaluarsa otomatis.'],
                        ['lock', 'Password', 'Kunci link dengan kata sandi.'],
                        ['clock', 'Atur kadaluarsa', 'Tentukan sendiri kapan link nonaktif.'],
                        ['chart', 'Analytics lengkap', 'Klik harian, perangkat, dan referrer.'],
                        ['edit', 'Kelola & edit', 'Ubah tujuan atau hapus kapan saja.'],
                        ['star', 'Biolink', 'Halaman '.$base.'/@username ala Linktree.'],
                    ] as [$icon, $t, $d])
                        <li class="flex gap-3 rounded-[16px] border border-[var(--zf-border)] bg-[var(--zf-card)] p-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-[10px] bg-[#3B5BFF]/15 text-[#9EB2FF]">
                                <x-icon :name="$icon" class="h-4 w-4" />
                            </span>
                            <span>
                                <strong class="block text-sm text-white">{{ $t }}</strong>
                                <span class="text-xs text-[var(--zf-muted)]">{{ $d }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section id="shortlink">
                <h2 class="font-display text-2xl font-bold text-white">Membuat shortlink (dashboard)</h2>
                <ol class="mt-3 list-decimal space-y-2 pl-5 text-[15px] text-[var(--zf-prose)]">
                    <li>Buka <a href="{{ route('dashboard') }}" class="text-[#9EB2FF] underline underline-offset-4 hover:text-white">Dashboard</a> &rarr; <strong>Shortlinks</strong> &rarr; <strong>Buat Shortlink</strong>.</li>
                    <li>Isi URL tujuan (wajib) dan slug kustom (opsional, cek ketersediaan otomatis).</li>
                    <li>Atur kata sandi dan tanggal kadaluarsa bila diperlukan.</li>
                    <li>Simpan untuk langsung memperoleh shortlink dan QR code SVG.</li>
                </ol>
            </section>

            <section id="password">
                <h2 class="font-display text-2xl font-bold text-white">Password &amp; kadaluarsa</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    <strong>Password:</strong> pengunjung wajib memasukkan kata sandi sebelum diarahkan ke URL tujuan.
                    <strong>Kadaluarsa:</strong> setelah waktu yang ditentukan lewat, tautan menampilkan halaman informasi kadaluarsa.
                </p>
            </section>

            <section id="analytics">
                <h2 class="font-display text-2xl font-bold text-white">Analytics</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Setiap klik direkam dengan alamat IP yang dianonimkan. Lihat tren harian, perangkat, browser, OS, negara, referrer, dan distribusi jam langsung di menu <strong>Analytics</strong>.
                </p>
            </section>

            <section id="biolink">
                <h2 class="font-display text-2xl font-bold text-white">Biolink</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Klaim halaman <code class="code">{{ $base }}/@username</code> untuk mengumpulkan seluruh tautan profil Anda dalam satu halaman responsif dengan dukungan drag &amp; drop dan tema gelap/terang.
                </p>
            </section>

            <section id="qr">
                <h2 class="font-display text-2xl font-bold text-white">QR code</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Setiap shortlink otomatis menghasilkan QR code berformat SVG yang tajam untuk dicetak maupun dibagikan secara digital.
                </p>
            </section>

            <section id="bantuan">
                <h2 class="font-display text-2xl font-bold text-white">Bantuan &amp; lupa password</h2>
                <p class="mt-3 text-[15px] leading-[1.7] text-[var(--zf-prose)]">
                    Hubungi tim melalui <a href="{{ route('contact') }}" class="text-[#9EB2FF] underline underline-offset-4 hover:text-white">halaman kontak</a>
                    atau email <code class="code">support@zefoton.com</code> dengan menyebutkan email akun Anda untuk bantuan reset password.
                </p>
            </section>

            <section id="faq">
                <h2 class="font-display text-2xl font-bold text-white">FAQ</h2>
                <div class="mt-4 space-y-3">
                    @foreach ([
                        ['Berapa lama link anonim bertahan?', $anonMonths.' bulan sejak dibuat. Daftar akun gratis untuk link permanen.'],
                        ['Apakah benar-benar gratis dan open-source?', 'Ya. Seluruh fitur inti gratis dan dapat di-host mandiri di server Anda.'],
                        ['Bagaimana privasi pengunjung?', 'Alamat IP dianonimkan sebelum disimpan ke database.'],
                        ['Bisa dukung biaya server?', 'Bisa melalui donasi sukarela di https://zefoton.com/donate-id.'],
                    ] as [$q, $a])
                        <details class="rounded-[16px] border border-[var(--zf-border)] bg-[var(--zf-card)] p-4">
                            <summary class="cursor-pointer font-semibold text-white">{{ $q }}</summary>
                            <p class="mt-2 text-sm leading-relaxed text-[var(--zf-muted)]">{{ $a }}</p>
                        </details>
                    @endforeach
                </div>
            </section>

            <div class="rounded-[24px] border border-[#3B5BFF]/30 bg-gradient-to-br from-[#0022CC] to-[#00188F] p-8 text-center">
                <h2 class="font-display text-xl font-bold text-white">Bantu dukung biaya komputasi</h2>
                <p class="mt-2 text-sm text-white/80">Donasi sukarela menjaga layanan ini tetap cepat, bebas iklan, dan open-source.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-3">
                    <a href="https://zefoton.com/donate-id" target="_blank" rel="noopener noreferrer" class="btn-ok px-6 py-2.5">Donasi Komputasi</a>
                    <a href="{{ route('home') }}" class="rounded-full border border-white/25 bg-white/10 px-6 py-2.5 text-sm font-medium text-white hover:bg-white/20">Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
