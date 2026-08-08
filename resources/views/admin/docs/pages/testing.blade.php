<pre class="code-block">composer test                        # config:clear + php artisan test
php artisan test                     # suite penuh (PostgreSQL)
php artisan test --filter=Name       # satu class</pre>

<ul class="mb-4 mt-4 list-disc space-y-1 pl-5">
    <li>Suite hijau di PostgreSQL (<code class="code">phpunit.xml</code>) — SQLite sudah dihapus (kode, config, test, docs).</li>
    <li><code class="code">phpunit.xml</code> butuh Postgres yang bisa dijangkau dengan DB <code class="code">beznlink_test</code> (mis. <code class="code">docker run -d -p 55432:5432 -e POSTGRES_USER=beznlink -e POSTGRES_PASSWORD=testpass -e POSTGRES_DB=beznlink_test -e POSTGRES_INITDB_ARGS='encoding=UTF8 locale=C' postgres:17-alpine</code>) dan ekstensi <code class="code">pdo_pgsql</code> di host.</li>
    <li><code class="code">phpunit.xml</code> menonaktifkan Turnstile (<code class="code">TURNSTILE_ENABLED=false</code>) dan menetapkan DB ke PostgreSQL. Jangan ubah tanpa alasan.</li>
    <li>Tidak ada Pest (meski terdaftar di <code class="code">allow-plugins</code>); gunakan PHPUnit style.</li>
</ul>
