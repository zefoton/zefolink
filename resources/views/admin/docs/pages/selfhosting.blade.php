<h3 class="mb-2 font-semibold text-bio-100">VPS atau shared hosting?</h3>
<p class="mb-4"><strong class="text-gray-200">Gunakan VPS, bukan shared hosting.</strong> BeznLink butuh Docker + PostgreSQL + queue worker + scheduler — semua butuh akses root. Shared hosting umumnya hanya menyediakan PHP/MySQL via FTP dan tidak mendukung Docker container, <code class="code">queue:work</code> jangka panjang, maupun PostgreSQL.</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Spesifikasi VPS minimum</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><strong class="text-gray-200">CPU:</strong> 1 vCPU (2 vCPU disarankan — ada 6 container).</li>
    <li><strong class="text-gray-200">RAM:</strong> 1 GB bebas (2 GB disarankan).</li>
    <li><strong class="text-gray-200">Disk:</strong> 10 GB (SSD disarankan; volume <code class="code">beznlink_pgdata</code> tumbuh seiring klik).</li>
    <li><strong class="text-gray-200">OS:</strong> Linux (Debian/Ubuntu paling mudah), amd64/arm64.</li>
    <li><strong class="text-gray-200">Firewall:</strong> buka port yang dipakai (lihat di bawah) + port 22 (SSH).</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Port default</h3>
<div class="mb-4 overflow-x-auto">
<table class="min-w-full text-xs">
    <thead><tr class="text-left uppercase text-gray-400"><th class="py-2 pr-4">Port</th><th class="py-2 pr-4">Pemakai</th><th class="py-2 pr-4">Keterangan</th></tr></thead>
    <tbody class="divide-y divide-gray-700">
        <tr><td class="py-2 pr-4 font-mono">9090</td><td>nginx → host</td><td>Port utama aplikasi (<code class="code">PORT</code> di <code class="code">.env.docker</code>)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">80</td><td>nginx → host</td><td>Bila memakai <code class="code">PORT=80</code> (publik langsung)</td></tr>
        <tr><td class="py-2 pr-4 font-mono">5432</td><td>Postgres container</td><td><strong class="text-red-300">Tidak diekspos ke host</strong> — jangan buka ke publik</td></tr>
        <tr><td class="py-2 pr-4 font-mono">22</td><td>SSH</td><td>Akses server</td></tr>
    </tbody>
</table>
</div>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Env-first untuk domain / base URL</h3>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li>Set <code class="code">APP_URL</code> (dan opsional <code class="code">SHORTLINK_BASE_URL</code>) di <code class="code">.env.docker</code>.</li>
    <li><code class="code">./stop.sh && ./start.sh</code> → migrasi + <strong class="text-gray-200">SettingSeeder</strong> otomatis membuat domain sistem + <code class="code">base_url</code> dari <code class="code">APP_URL</code>.</li>
    <li>Cek/ubah di <code class="code">/admin/domains</code> dan <code class="code">/admin/settings</code> bila perlu — panel admin adalah sumber kebenaran utama setelah berjalan.</li>
</ol>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Username setelah akun dihapus</h3>
<p class="mb-2"><strong class="text-gray-200">Username hanya hidup di satu kolom:</strong> <code class="code">users.username</code> (unik, dicocokkan case-insensitive). Halaman biolink <code class="code">/@username</code> mengikuti kolom itu — tabel <code class="code">biolinks</code> sudah tidak punya kolom username sendiri, jadi keduanya mustahil berbeda.</p>
<p class="mb-2">Menghapus akun menjalankan <code class="code">App\Services\AccountEraser</code>: biolink beserta itemnya, shortlink, custom domain, seluruh analitik klik, dan file foto profil di disk ikut terhapus — sehingga username langsung bebas dipakai lagi. Bila masih ada biolink yatim dari database legacy:</p>
<pre class="code-block">php artisan beznlink:cleanup-orphaned-biolinks            # hapus biolink yatim
php artisan beznlink:cleanup-orphaned-biolinks --dry-run  # cek dulu</pre>
