<h3 class="mb-2 font-semibold text-bio-100">Skrip backup</h3>
<p class="mb-2"><code class="code">./backup.sh</code> (manual/on-demand): <code class="code">pg_dump -Fc</code> via container <code class="code">db</code>, lalu gzip → <code class="code">backups/beznlink-YYYYMMDD-HHMMSS.dump.gz</code>. Menyimpan <code class="code">BACKUP_KEEP</code> terakhir (default 14).</p>
<p class="mb-2">Autobackup harian (service <code class="code">backup</code>): <code class="code">docker/php/backup-loop.sh</code> — <code class="code">pg_dump -Fc</code> tiap <code class="code">BACKUP_AT</code> (default <code class="code">02:00</code>), simpan ke volume <code class="code">beznlink_backups</code> + mirror ke <code class="code">./backups/</code> di host. <code class="code">BACKUP_ON_START=true</code> untuk backup langsung saat container mulai.</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Restore</h3>
<p class="mb-2"><code class="code">./restore.sh &lt;file.dump.gz&gt;</code> — membuat backup pengaman dulu, stop app/worker/scheduler, <code class="code">pg_restore --clean --if-exists</code>, lalu start lagi. Dari panel admin, restore juga membuat backup pengaman <code class="code">pre-restore-*.dump</code> otomatis.</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Unggah backup</h3>
<p class="mb-2"><strong class="text-gray-200">Web</strong> (<code class="code">/admin/backups</code>): form unggah terbatas pada format <code class="code">.gz</code> (sesuai file yang diunduh dari panel). File diverifikasi magic bytes <code class="code">PGDMP</code> sebelum disimpan.</p>
<p class="mb-2"><strong class="text-gray-200">CLI</strong> (<code class="code">php artisan beznlink:restore &lt;file&gt;</code>): menerima <strong class="text-gray-200">semua nama file</strong> (.dump, .dump.gz, atau bebas) selama isinya benar-benar dump database mysrc - Zefolink yang valid (format custom <code class="code">pg_dump</code>, magic <code class="code">PGDMP</code> — dicek setelah membuka gzip bila perlu). Membuat backup pengaman otomatis, lalu <code class="code">pg_restore --clean --if-exists</code>. Opsi <code class="code">--yes</code> untuk tanpa konfirmasi. Logika yang sama dipakai web &amp; CLI (<code class="code">App\Services\DatabaseRestoreService</code>).</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Primary Keys UUID (ordered, UUIDv7-style)</h3>
<p class="mb-2">Semua tabel aplikasi (<code class="code">users</code>, <code class="code">shortlinks</code>, <code class="code">biolinks</code>, <code class="code">biolink_items</code>, <code class="code">clicks</code>, <code class="code">domains</code>, <code class="code">reports</code>, <code class="code">settings</code>, <code class="code">site_visits</code>) memakai <strong class="text-gray-200">ordered UUID</strong> — kolom <code class="code">id</code> dan FK bertipe <code class="code">uuid</code>. Tabel framework tetap default.</p>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li>Sumber: trait <code class="code">app/Models/Concerns/UsesOrderedUuids.php</code> = <code class="code">HasUuids</code> + <code class="code">Str::orderedUuid()</code> (kronologis). <strong class="text-red-300">Jangan cast id ke int.</strong></li>
    <li>Basis legacy masih bigint? Migrasi in-place: <code class="code">php artisan beznlink:convert-ids-to-uuid --dry-run</code> lalu jalankan tanpa <code class="code">--dry-run</code>. Idempotent &amp; transaksional.</li>
</ul>

<p class="text-xs text-gray-500">Catatan privasi: IP dianonimkan sebelum disimpan; GeoIP hanya memetakan localhost/private → "ID / Localhost" (privacy-first).</p>
