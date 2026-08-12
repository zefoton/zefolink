<p class="mb-4"><code class="code">SiteSettings::baseUrl()</code> (app/Support/SiteSettings.php) menentukan base URL dengan prioritas:</p>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li>Custom domain terverifikasi milik link (<code class="code">domain_id</code>).</li>
    <li>Domain sistem utama (<code class="code">is_primary</code> + <code class="code">is_verified</code> + <code class="code">user_id IS NULL</code>).</li>
    <li><code class="code">settings</code> key <code class="code">base_url</code> (edit di <code class="code">/admin/settings</code>).</li>
    <li><code class="code">config('shortlink.base_url')</code> → <code class="code">SHORTLINK_BASE_URL</code> env → <code class="code">APP_URL</code>.</li>
</ol>

<p class="mb-2">Admin mengelola <strong class="text-gray-200">domain sistem</strong> di <code class="code">/admin/domains</code> (hanya <code class="code">user_id IS NULL</code>). <strong class="text-gray-200">Domain milik user</strong> (hasil Req Domain yang disetujui) dikelola di <code class="code">/admin/domain-requests</code> (sidebar "Domain User") — list domain user + edit inline + tombol Review request. <code class="code">/dashboard/domains</code> admin-only (legacy). Domain sistem terverifikasi bisa dipilih semua user saat membuat shortlink (dropdown "Domain"); user yang punya request disetujui bisa memakai domainnya sendiri.</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Verifikasi DNS (CNAME + TXT)</h3>
<p class="mb-2">Domain milik user diverifikasi lewat dua record yang dicek <strong class="text-gray-200">langsung ke DNS publik</strong> (<code class="code">Domain::dnsStatus()</code> / <code class="code">allDnsRecordsValid()</code>):</p>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li><strong class="text-gray-200">CNAME</strong> — <code class="code">host</code> → <code class="code">Domain::cnameTarget()</code> (host polos dari base URL, atau <code class="code">SHORTLINK_CNAME_TARGET</code> bila diisi).</li>
    <li><strong class="text-gray-200">TXT</strong> — <code class="code">host</code> → token kepemilikan <code class="code">expectedTxt()</code>, format <code class="code">beznlink-verify-</code> + 40 karakter acak.</li>
</ol>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Custom Domain & Error 1014 (CNAME Cross-User Banned)</h3>
<p class="mb-2">Error <strong class="text-red-300">1014</strong> muncul dari Cloudflare saat hostname di-<em>proxy</em> (Cloudflare <strong class="text-red-300">Proxied / awan oranye</strong>) dan CNAME-nya menunjuk ke hostname akun Cloudflare <strong class="text-gray-200">lain</strong>. Karena <code class="code">bezn.me</code> di-proxy Cloudflare, CNAME <code class="code">links.brand.com → bezn.me</code> yang di-proxy di akun user akan diblokir.</p>
<ul class="mb-2 list-disc space-y-1 pl-5">
    <li>Record CNAME &amp; TXT di Cloudflare wajib <strong class="text-gray-200">DNS only (awan abu-abu)</strong>, bukan Proxied (awan oranye).</li>
    <li>Target CNAME = hostname polos (<code class="code">bezn.me</code>), <strong class="text-gray-200">tanpa</strong> <code class="code">http://</code>/<code class="code">https://</code>. Record TXT tidak pernah di-proxy (tanpa pilihan awan / protokol).</li>
    <li>Pilihan "HTTP/HTTPS" di panel DNS hanya untuk record <em>URL Redirect/Forward</em> — untuk CNAME/TXT tidak dipilih.</li>
    <li>Chain DNS harus berakhir di <strong class="text-gray-200">origin</strong>, bukan edge CDN: set alias DNS-only (mis. A <code class="code">origin.bezn.me → IP-ORIGIN</code>, awan abu-abu), isi <strong class="text-gray-200">"Domain Verifikasi"</strong> di <code class="code">/admin/domains</code> (atau <code class="code">SHORTLINK_CNAME_TARGET=origin.bezn.me</code> lalu <code class="code">config:clear</code>), dan pastikan nginx origin menerima Host apa pun (Docker sudah <code class="code">server_name _</code>; di belakang panel, buat default vhost <code class="code">server_name _</code> → <code class="code">127.0.0.1:9090</code>).</li>
</ul>
<p class="mb-2">Panduan per-langkah untuk user: <code class="code">_dns-guide.blade.php</code>. HTTPS di custom domain dikelola pemilik domain sendiri; aplikasi melayani HTTP di origin.</p>
