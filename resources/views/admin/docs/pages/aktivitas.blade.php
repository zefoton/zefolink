<div class="mb-6 rounded-lg border border-morph-700 bg-morph-900/20 p-4">
    <p class="text-sm text-morph-200"><strong>Catatan rilis v1.4.0–1.4.1:</strong> selain stempel <code class="code">last_login_at</code> di tabel user, jejak login kini juga direkam di tabel <code class="code">login_logs</code> dan <code class="code">activity_logs</code> (listener <code class="code">App\Listeners\WriteLoginLog</code>, <code class="code">WriteFailedLoginLog</code>, <code class="code">WriteLogoutLog</code> + <code class="code">ActivityLogger</code>). Semua log ini ditampilkan di <code class="code">/admin/logs</code> (4 tab) dan dihapus otomatis setelah <strong>14 hari</strong> oleh <code class="code">zefolink:prune-logs</code>.</p>
</div>

<h3 class="mb-2 font-semibold text-bio-100">Apa yang Dicatat</h3>
<p class="mb-4">Setiap login yang <em>berhasil</em> memicu <code class="code">App\Listeners\RecordLoginActivity</code> (mendengarkan event <code class="code">Illuminate\Auth\Events\Login</code>). Login gagal tidak mencatat apa pun.</p>

<div class="mb-6 overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-700 text-sm">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                <th class="px-3 py-2">Kolom</th>
                <th class="px-3 py-2">Isi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            <tr><td class="px-3 py-2"><code class="code">last_login_at</code></td><td class="px-3 py-2 text-gray-400">Waktu login terakhir (yaitu sesi saat ini).</td></tr>
            <tr><td class="px-3 py-2"><code class="code">previous_login_at</code></td><td class="px-3 py-2 text-gray-400">Waktu login sebelumnya — inilah yang berguna bagi pengguna untuk mendeteksi akses asing.</td></tr>
            <tr><td class="px-3 py-2"><code class="code">login_count</code></td><td class="px-3 py-2 text-gray-400">Total login seumur akun.</td></tr>
            <tr><td class="px-3 py-2"><code class="code">last_login_ip</code></td><td class="px-3 py-2 text-gray-400">IP <strong class="text-gray-200">yang sudah dianonimkan</strong> (oktet terakhir dinolkan).</td></tr>
        </tbody>
    </table>
</div>

<div class="mb-6 rounded-lg border border-green-700 bg-green-900/20 p-4">
    <p class="text-sm text-green-200"><strong>Privasi:</strong> IP login melewati <code class="code">App\Support\IpAnonymizer</code>, helper yang sama dengan analitik klik. <code class="code">203.0.113.45</code> disimpan sebagai <code class="code">203.0.113.0</code>. IP mentah tidak pernah menyentuh database.</p>
</div>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Status Aktivitas</h3>
<p class="mb-3">Dihitung dari <code class="code">last_login_at</code> oleh <code class="code">User::activityStatus()</code>:</p>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><strong class="text-green-300">Aktif</strong> — login dalam 7 hari terakhir.</li>
    <li><strong class="text-yellow-300">Jarang</strong> — login dalam 30 hari terakhir.</li>
    <li><strong class="text-red-300">Dorman</strong> — lebih dari 30 hari tidak login.</li>
    <li><strong class="text-gray-300">Belum pernah login</strong> — akun terdaftar tapi tidak pernah masuk.</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Di Mana Melihatnya</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><strong class="text-gray-200">Admin → Aktivitas Pengguna</strong> (<code class="code">/admin/users/activity</code>) — lima papan peringkat: paling sering login, paling jarang, login terbaru, dorman, dan belum pernah login. Ditambah kartu ringkasan aktif 7/30 hari.</li>
    <li><strong class="text-gray-200">Admin → Pengguna</strong> — kolom jumlah login &amp; terakhir login, dengan dropdown pengurutan (paling sering / paling jarang / paling lama tidak login / link terbanyak).</li>
    <li><strong class="text-gray-200">Admin → detail pengguna</strong> — jumlah login, waktu terakhir, badge status, dan IP terakhir.</li>
    <li><strong class="text-gray-200">Pengguna → Pengaturan Profil</strong> — kartu "Aktivitas Akun": login sebelumnya, login saat ini, total login, dan IP terakhir.</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Catatan Keamanan</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li>Parameter <code class="code">?sort=</code> pada daftar pengguna divalidasi lewat daftar putih (<code class="code">AdminController::USER_SORTS</code>) — nilai sembarang tidak pernah sampai ke query builder.</li>
    <li>Listener memakai <code class="code">saveQuietly()</code> agar stempel login tidak memicu event model lain.</li>
    <li>Halaman aktivitas dijaga middleware <code class="code">admin</code>; pengguna biasa menerima 403.</li>
</ul>
