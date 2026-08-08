<p class="mb-4">Batas dibuat <strong class="text-gray-200">longgar tapi tetap ada</strong> — cukup untuk pemakaian normal (termasuk beberapa orang di balik satu IP kantor), namun tetap menahan penyalahgunaan otomatis.</p>

<div class="mb-4 overflow-x-auto">
<table class="min-w-full text-xs">
    <thead><tr class="text-left uppercase text-gray-400"><th class="py-2 pr-4">Endpoint</th><th class="py-2 pr-4">Batas</th><th class="py-2 pr-4">Definisi</th></tr></thead>
    <tbody class="divide-y divide-gray-700">
        <tr><td class="py-2 pr-4 font-mono">POST /register</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> (routes/auth.php)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">POST /login</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> (routes/auth.php) + RateLimiter per-login di <code class="code">LoginRequest</code></td></tr>
        <tr><td class="py-2 pr-4 font-mono">GET /username/check</td><td>60 / menit</td><td><code class="code">throttle:60,1</code> — dipanggil saat mengetik di form daftar</td></tr>
        <tr><td class="py-2 pr-4 font-mono">POST /shorten</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> (routes/web.php)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">GET /s/check</td><td>60 / menit</td><td><code class="code">throttle:60,1</code> — cek ketersediaan kode kustom</td></tr>
        <tr><td class="py-2 pr-4 font-mono">POST /report</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> (routes/web.php)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">POST /report/bug</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> (routes/web.php)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">POST /{code}</td><td>30 / menit</td><td><code class="code">throttle:30,1</code> — membuka link berpassword</td></tr>
        <tr><td class="py-2 pr-4 font-mono">Reset password</td><td>15 / menit</td><td><code class="code">throttle:15,1</code> (routes/auth.php)</td></tr>
    </tbody>
</table>
</div>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Lapisan tambahan</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><strong class="text-gray-200">Per-login:</strong> 10 percobaan gagal per menit per kombinasi login+IP di <code class="code">LoginRequest</code> — melindungi satu akun dari tebakan password tanpa mengganggu pengguna lain di IP yang sama.</li>
    <li><strong class="text-gray-200">Pemendek anonim:</strong> 60 link per jam per IP di <code class="code">PublicShortlinkController</code>. Melebihi batas akan diarahkan untuk mendaftar akun gratis.</li>
</ul>

<p>Login menerima <strong class="text-gray-200">email ATAU username</strong> (case-insensitive, pencocokan <code class="code">LOWER(username)</code>).</p>
