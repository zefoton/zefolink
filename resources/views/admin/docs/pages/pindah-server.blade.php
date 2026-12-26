<p class="mb-4">Karena seluruh stack hidup di Docker + volume <code class="code">beznlink_*</code>, migrasi antar-server cukup: <strong class="text-gray-200">clone → start.sh → restore backup</strong>.</p>

<ol class="mb-4 list-decimal space-y-2 pl-5">
    <li><strong class="text-gray-200">Di server lama — backup:</strong> <code class="code">./backup.sh</code> → hasil di <code class="code">backups/beznlink-&lt;stamp&gt;.dump.gz</code>.</li>
    <li><strong class="text-gray-200">Salin ke server baru:</strong>
        <pre class="code-block">scp backups/beznlink-&lt;stamp&gt;.dump.gz user@IP-BARU:/srv/beznlink/backups/</pre>
    </li>
    <li><strong class="text-gray-200">Di server baru — clone + env:</strong>
        <pre class="code-block">git clone git@gitlab.com:bezn.project/beznlink.git
cd beznlink
cp .env.docker.example .env.docker
# isi minimal: ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET, APP_URL
# opsional: PORT=80 agar langsung publik tanpa reverse proxy</pre>
    </li>
    <li><strong class="text-gray-200">Start:</strong> <code class="code">./start.sh</code> — menginstal Docker bila belum ada, membuat DB baru, migrasi + SettingSeeder + AdminSeeder. Harus jalan penuh sekali <strong class="text-gray-200">sebelum</strong> restore agar skema sudah dibuat.</li>
    <li><strong class="text-gray-200">Restore data:</strong>
        <pre class="code-block">./restore.sh backups/beznlink-&lt;stamp&gt;.dump.gz</pre>
        Skrip membuat backup pengaman dulu, stop app/worker/scheduler, <code class="code">pg_restore --clean --if-exists</code>, lalu start lagi.
    </li>
    <li><strong class="text-gray-200">DNS/Cloudflare:</strong> pindahkan record <code class="code">mysrc.me A</code> ke IP server baru. Verifikasi:
        <pre class="code-block">curl -sI https://mysrc.me/up          # → 200
curl -sI https://mysrc.me/login       # → 200</pre>
    </li>
</ol>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Catatan migrasi</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><code class="code">APP_KEY</code> dibuat otomatis di <code class="code">storage/.app_key</code> pada boot pertama server baru (session lama invalid — wajar).</li>
    <li><code class="code">base_url</code>, nama app, tagline ikut terbawa (tersimpan di tabel <code class="code">settings</code>, bukan <code class="code">.env</code>).</li>
    <li><code class="code">DB_PASSWORD</code> baru tidak masalah — data direstore dari dump, bukan dari env.</li>
    <li>Kredensial Turnstile/Admin tidak ikut terbawa git; isi ulang di <code class="code">.env.docker</code> server baru.</li>
</ul>
