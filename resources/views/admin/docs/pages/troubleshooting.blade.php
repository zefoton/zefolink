<div class="mb-4 overflow-x-auto">
<table class="min-w-full text-xs">
    <thead><tr class="text-left uppercase text-gray-400"><th class="py-2 pr-4">Gejala</th><th class="py-2 pr-4">Penyebab / Solusi</th></tr></thead>
    <tbody class="divide-y divide-gray-700">
        <tr><td class="py-2 pr-4"><code class="code">The environment file is invalid</code></td><td>Nilai <code class="code">.env</code> mengandung spasi tak ber-tanda kutip → bungkus dengan <code class="code">"…"</code></td></tr>
        <tr><td class="py-2 pr-4">Login ditolak padahal password benar</td><td>Turnstile enabled + token gagal/absent. Cek <code class="code">TURNSTILE_SECRET</code>, muat ulang halaman</td></tr>
        <tr><td class="py-2 pr-4"><code class="code">/login</code> &amp; <code class="code">/register</code> menampilkan 503</td><td><code class="code">ADMIN_EMAIL</code>/<code class="code">ADMIN_PASSWORD</code> kosong di <code class="code">.env.docker</code> → isi keduanya, lalu <code class="code">./stop.sh && ./start.sh</code></td></tr>
        <tr><td class="py-2 pr-4">Test hijau di lokal tapi submit form gagal</td><td><code class="code">TURNSTILE_ENABLED=true</code> &amp; <code class="code">TURNSTILE_SECRET</code> kosong → fail-closed. Isi secret di <code class="code">.env</code></td></tr>
        <tr><td class="py-2 pr-4">Halaman lama (cache)</td><td><code class="code">php artisan optimize:clear</code> (config/route/view cache)</td></tr>
        <tr><td class="py-2 pr-4">Link anonim tidak terekam</td><td>TTL anonim sudah lewat; buat ulang</td></tr>
        <tr><td class="py-2 pr-4"><code class="code">/admin</code> menolak user</td><td>Role bukan <code class="code">admin</code>. Jalankan AdminSeeder dengan env yang benar atau <code class="code">beznlink:make-admin</code></td></tr>
        <tr><td class="py-2 pr-4">Backup tidak jalan</td><td>Cek service <code class="code">db</code> berjalan dan <code class="code">.env.docker</code> punya <code class="code">DB_PASSWORD</code></td></tr>
        <tr><td class="py-2 pr-4">Postgres tidak bisa start</td><td><code class="code">DB_PASSWORD</code> kosong — compose menolak (interpolasi error)</td></tr>
        <tr><td class="py-2 pr-4">Port 9090 bentrok</td><td>Ubah <code class="code">PORT</code> di <code class="code">.env.docker</code> lalu <code class="code">./stop.sh && ./start.sh</code></td></tr>
        <tr><td class="py-2 pr-4"><code class="code">https://mysrc.me</code> → 521 dari Cloudflare</td><td>Origin tidak terjangkau. Pastikan Docker jalan, nginx listen 80/443, dan firewall mengizinkan port tsb</td></tr>
        <tr><td class="py-2 pr-4">Form ter-submit ke <code class="code">http://…</code> padahal di <code class="code">https://</code></td><td><code class="code">X-Forwarded-Proto</code> hilang di chain proxy. Aktifkan <em>Always Use HTTPS</em> di Cloudflare</td></tr>
        <tr><td class="py-2 pr-4">Setelah pindah server semua session user ter-logout</td><td>Wajar: <code class="code">APP_KEY</code> baru dibuat di <code class="code">storage/.app_key</code> server baru</td></tr>
    </tbody>
</table>
</div>
