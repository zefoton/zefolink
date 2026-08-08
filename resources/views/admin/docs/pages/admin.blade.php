<h3 class="mb-2 font-semibold text-bio-100">AdminSeeder</h3>
<p class="mb-2"><code class="code">database/seeders/AdminSeeder.php</code> membuat/memperbarui akun admin dari env:</p>
<pre class="code-block">ADMIN_NAME="Nama Admin"
ADMIN_EMAIL=admin@beznproject.com
ADMIN_USERNAME=admin       # opsional: username eksplisit, terpisah dari email
ADMIN_PASSWORD="password-kuat-..."</pre>
<ul class="mb-4 mt-4 list-disc space-y-1 pl-5">
    <li>Idempotent: dibuat/update berdasar email; role dipaksa <code class="code">admin</code>.</li>
    <li><strong class="text-gray-200">Username tidak pernah diturunkan dari email</strong> — dua entitas berbeda. Username hanya dipakai bila <code class="code">ADMIN_USERNAME</code> diisi; bila kosong, admin dibuat tanpa username/biolink.</li>
    <li>Bila <code class="code">ADMIN_PASSWORD</code> kosong → seeder di-skip (aman untuk staging awal).</li>
    <li>Dipanggil otomatis oleh <code class="code">start.sh</code> dan <code class="code">docker/php/entrypoint.sh</code> setelah migrasi + SettingSeeder.</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Gate login/registrasi (EnsureAdminConfigured)</h3>
<p class="mb-2">Selama <code class="code">ADMIN_EMAIL</code> <strong class="text-gray-200">atau</strong> <code class="code">ADMIN_PASSWORD</code> kosong di env, <code class="code">/login</code> dan <code class="code">/register</code> (GET &amp; POST) menjawab <strong class="text-red-300">HTTP 503</strong> ("Login &amp; pendaftaran belum aktif"). Semua yang lain tetap normal. Setelah keduanya diisi, jalankan <code class="code">php artisan config:clear</code> (atau <code class="code">./stop.sh && ./start.sh</code>).</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Fallback (lupa isi ADMIN_* di env)</h3>
<pre class="code-block"># Angkat user yang sudah ada menjadi admin (username tetap dipakai):
php artisan beznlink:make-admin user@example.com

# Atau buat akun admin baru (username WAJIB eksplisit):
php artisan beznlink:make-admin admin@beznproject.com \
  --username=admin --name="Admin" --password="rahasia-kuat"</pre>
<p class="mt-4">Semua pendaftaran publik tetap ber-role <code class="code">user</code>; hanya promosi oleh admin (panel <code class="code">/admin</code>) atau command di atas yang menghasilkan role <code class="code">admin</code>.</p>
