<h3 class="mb-2 font-semibold text-bio-100">Persyaratan</h3>
<p class="mb-4">Setup membutuhkan instance PostgreSQL yang bisa dijangkau (mis. container <code class="code">zefoton-pgtest</code> port <code class="code">55432</code> untuk tes, lihat <code class="code">phpunit.xml</code>). Tidak ada SQLite.</p>

<h3 class="mb-2 font-semibold text-bio-100">Langkah</h3>
<pre class="code-block">composer install --ignore-platform-req=ext-fileinfo
npm install
cp .env.example .env        # bila .env.example tidak ada, buat .env manual
php artisan key:generate
php artisan migrate --seed   # DatabaseSeeder (SettingSeeder/AdminSeeder manual)
php artisan storage:link
npm run build
php artisan serve</pre>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Seeder opsional</h3>
<pre class="code-block">php artisan db:seed --class=Database\Seeders\SettingSeeder
php artisan db:seed --class=Database\Seeders\AdminSeeder</pre>
