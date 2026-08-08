<h3 class="mb-2 font-semibold text-bio-100">Deploy dengan start.sh</h3>
<p class="mb-2">Server baru (menginstal Docker + compose plugin otomatis, sekali dengan sudo):</p>
<pre class="code-block">git clone git@gitlab.com:bezn.project/beznlink.git
cd beznlink
./start.sh 9090
# lalu isi ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET di .env.docker
# dan jalankan ulang: ./stop.sh && ./start.sh</pre>
<ul class="mb-4 mt-4 list-disc space-y-1 pl-5">
    <li><code class="code">--build</code>: paksa rebuild image.</li>
    <li><code class="code">--fresh</code>: reset total — hapus volume (termasuk DATABASE), dengan konfirmasi <code class="code">ya</code> + backup pengaman otomatis.</li>
    <li>Publik tanpa reverse proxy: <code class="code">PORT=80 ./start.sh</code>.</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Deploy dengan Docker (produksi)</h3>
<pre class="code-block">cp .env.docker.example .env.docker   # isi ADMIN_EMAIL, ADMIN_PASSWORD, TURNSTILE_SECRET
docker compose up -d --build
# akses: http://localhost:9090 (PORT dari .env.docker, default 9090)</pre>
<ul class="mb-4 mt-4 list-disc space-y-1 pl-5">
    <li>Service: <code class="code">db</code> (PostgreSQL 17), <code class="code">app</code> (php-fpm, migrasi + SettingSeeder + AdminSeeder hanya bila <code class="code">RUN_SETUP=true</code>), <code class="code">nginx</code> (port <code class="code">9090:80</code>), <code class="code">worker</code> (queue:work), <code class="code">scheduler</code> (schedule:work), <code class="code">backup</code> (autobackup harian).</li>
    <li>Volume: <code class="code">beznlink_pgdata</code> (DB), <code class="code">beznlink_storage</code> (upload/log/APP_KEY/aset build), <code class="code">beznlink_backups</code> (dump). <code class="code">docker compose down</code> aman.</li>
    <li>nginx memakai <code class="code">resolver 127.0.0.11</code> + <code class="code">set $upstream_app</code> agar selalu menunjuk container <code class="code">app</code> yang hidup.</li>
</ul>
