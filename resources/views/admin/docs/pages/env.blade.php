<p class="mb-4">Daftar lengkap ada di <code class="code">.env.example</code>. Variabel penting:</p>

<div class="mb-4 overflow-x-auto">
<table class="min-w-full text-xs">
    <thead><tr class="text-left uppercase text-gray-400"><th class="py-2 pr-4">Variabel</th><th class="py-2 pr-4">Keterangan</th></tr></thead>
    <tbody class="divide-y divide-gray-700">
        <tr><td class="py-2 pr-4 font-mono">APP_URL</td><td>Hanya fallback terakhir; base URL sebenarnya dari panel admin (<code class="code">SiteSettings</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">APP_TIMEZONE</td><td>Zona waktu Laravel (<code class="code">Asia/Jakarta</code>). Di Docker jam OS container juga di-set WIB (<code class="code">TZ</code> + <code class="code">tzdata</code>) agar jadwal <code class="code">BACKUP_AT</code> tidak meleset</td></tr>
        <tr><td class="py-2 pr-4 font-mono">SHORTLINK_BASE_URL</td><td>Fallback <code class="code">config('shortlink.base_url')</code></td></tr>
        <tr><td class="py-2 pr-4 font-mono">DB_CONNECTION</td><td><code class="code">pgsql</code> di Docker (<code class="code">.env.docker</code>) dan dev/test — satu-satunya driver</td></tr>
        <tr><td class="py-2 pr-4 font-mono">DB_HOST</td><td>Nama service Postgres di compose (<code class="code">db</code>), port <code class="code">5432</code></td></tr>
        <tr><td class="py-2 pr-4 font-mono">DB_PASSWORD</td><td><strong class="text-red-300">Wajib</strong> di <code class="code">.env.docker</code> — compose menolak start bila kosong (auto-generate via <code class="code">start.sh</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">TURNSTILE_ENABLED</td><td>Aktifkan Turnstile (<code class="code">false</code> di <code class="code">phpunit.xml</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">TURNSTILE_SITE_KEY</td><td>Site key publik widget</td></tr>
        <tr><td class="py-2 pr-4 font-mono">TURNSTILE_SECRET</td><td>Secret verifikasi; <strong class="text-red-300">jangan pernah di-commit</strong></td></tr>
        <tr><td class="py-2 pr-4 font-mono">ADMIN_NAME</td><td>Nama akun admin awal (AdminSeeder)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">ADMIN_EMAIL</td><td>Email akun admin awal</td></tr>
        <tr><td class="py-2 pr-4 font-mono">ADMIN_USERNAME</td><td>Username eksplisit admin — <strong class="text-gray-200">terpisah dari email</strong>, tidak pernah diturunkan dari email. Kosong = admin tanpa username/biolink</td></tr>
        <tr><td class="py-2 pr-4 font-mono">ADMIN_PASSWORD</td><td>Password admin awal; <strong class="text-red-300">kosong = seeder di-skip + login/register 503</strong></td></tr>
        <tr><td class="py-2 pr-4 font-mono">MAIL_MAILER</td><td><code class="code">log</code> / <code class="code">smtp</code> — pengiriman email; <code class="code">log</code> untuk dev</td></tr>
        <tr><td class="py-2 pr-4 font-mono">SHORTLINK_AUTO_VERIFY_DOMAINS</td><td>Auto-verifikasi custom domain tanpa DNS TXT</td></tr>
        <tr><td class="py-2 pr-4 font-mono">SHORTLINK_CNAME_TARGET</td><td>Host target CNAME custom domain user (tanpa skema). Isi bila domain utama di belakang Cloudflare/CDN agar bebas Error 1014 — kosong = host dari base URL</td></tr>
        <tr><td class="py-2 pr-4 font-mono">BACKUP_AT</td><td>Jadwal autobackup harian (jam container, default <code class="code">02:00</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">BACKUP_KEEP</td><td>Jumlah dump terakhir yang dipertahankan (default <code class="code">14</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">PORT</td><td>Port host nginx (Docker, default <code class="code">9090</code>)</td></tr>
    </tbody>
</table>
</div>

<p class="text-xs text-gray-500">TTL tautan anonim (90 hari) dikunci di <code class="code">config/shortlink.php</code>, tidak bisa diubah runtime.</p>
