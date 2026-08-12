<h3 class="mb-2 font-semibold text-bio-100">Stack</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><strong class="text-gray-200">Laravel 13</strong> (PHP 8.4+), Breeze untuk auth.</li>
    <li><strong class="text-gray-200">Frontend:</strong> Blade + Tailwind CSS (dark mode paksa), Alpine.js, Chart.js, SortableJS.</li>
    <li><strong class="text-gray-200">Database:</strong> PostgreSQL 17 (Docker, volume <code class="code">beznlink_pgdata</code>) — satu-satunya DB. SQLite sudah dihapus total.</li>
    <li><strong class="text-gray-200">Routing:</strong> semua route aplikasi di <code class="code">routes/web.php</code>; route auth Breeze di <code class="code">routes/auth.php</code> (di-require di akhir web.php). Route publik resolusi (<code class="code">/{code}</code>, <code class="code">/@username</code>) diletakkan paling akhir dengan constraint regex <code class="code">[A-Za-z0-9_-]+</code>.</li>
    <li><strong class="text-gray-200">Middleware admin:</strong> alias <code class="code">admin</code> di <code class="code">bootstrap/app.php</code> (<code class="code">EnsureUserIsAdmin</code>).</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Alur request publik (shortlink)</h3>
<pre class="code-block">GET /{code}
  → RedirectController::resolve()
    1. Cocokkan custom domain terverifikasi dari host request.
    2. Jatuh ke domain_id IS NULL (domain utama).
    3. Fallback pencocokan global agar link tak pernah 404.
  → catat Click (ClickTracker) → redirect 302 ke URL target.</pre>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Struktur direktori</h3>
<ul class="mb-4 list-disc space-y-1 pl-5">
    <li><code class="code">app/Services/</code> — <code class="code">ShortcodeGenerator</code>, <code class="code">ClickTracker</code>, <code class="code">AnalyticsService</code>, <code class="code">AnalyticsExportService</code>, <code class="code">QRCodeGenerator</code>, <code class="code">GeoipService</code>, <code class="code">TurnstileService</code>, <code class="code">AccountEraser</code>.</li>
    <li><code class="code">app/Support/</code> — <code class="code">SiteSettings</code> (base URL, nama app, tagline; di-cache), <code class="code">IpAnonymizer</code>, <code class="code">ReservedPaths</code>. TTL anonim dikunci 90 hari.</li>
    <li><code class="code">app/Http/Controllers/</code> — <code class="code">RedirectController</code>, <code class="code">ShortlinkController</code>, <code class="code">BiolinkController</code>, <code class="code">ReportController</code>, <code class="code">AdminController</code>, dll.</li>
    <li><code class="code">app/Listeners/</code> — <code class="code">RecordLoginActivity</code> (stempel aktivitas login).</li>
    <li><code class="code">app/Models/</code> — <code class="code">User</code>, <code class="code">Shortlink</code>, <code class="code">Biolink</code>, <code class="code">BiolinkItem</code>, <code class="code">Click</code>, <code class="code">Domain</code>, <code class="code">Report</code>, <code class="code">Setting</code>, <code class="code">SiteVisit</code>.</li>
    <li><code class="code">config/shortlink.php</code> — fallback base URL, TTL anonim, paket custom domain, auto-verify.</li>
    <li><code class="code">database/seeders/</code> — <code class="code">DatabaseSeeder</code> (tanpa data contoh), <code class="code">SettingSeeder</code> (branding saja), <code class="code">AdminSeeder</code>, <code class="code">DemoSeeder</code> (opsional, lokal).</li>
    <li><code class="code">docs-dev/</code> — dokumentasi pengembang (sumber halaman ini).</li>
</ul>

<p class="mb-4">Tree view lengkap beserta tabel teknologi per lapisan ada di halaman <a href="{{ route('admin.docs.show', 'struktur') }}" class="text-morph-400 hover:text-morph-300 transition-colors">Struktur Kode &amp; Teknologi</a>.</p>
