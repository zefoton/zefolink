<h3 class="mb-2 font-semibold text-bio-100">Ringkasan Teknologi</h3>
<p class="mb-4">Satu tabel untuk seluruh lapisan aplikasi — dari browser sampai disk.</p>

<div class="mb-6 overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-700 text-sm">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-400">
                <th class="px-3 py-2">Lapisan</th>
                <th class="px-3 py-2">Teknologi</th>
                <th class="px-3 py-2">Catatan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-700">
            <tr><td class="px-3 py-2 text-gray-300">Bahasa</td><td class="px-3 py-2"><code class="code">PHP 8.4</code></td><td class="px-3 py-2 text-gray-400">Minimum <code class="code">^8.3</code>; image runtime memakai 8.4.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Backend</td><td class="px-3 py-2"><code class="code">Laravel 13</code></td><td class="px-3 py-2 text-gray-400">MVC + Eloquent ORM, auth dari Breeze.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Template</td><td class="px-3 py-2"><code class="code">Blade</code></td><td class="px-3 py-2 text-gray-400">Server-side rendering, komponen di <code class="code">resources/views/components/</code>.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">CSS</td><td class="px-3 py-2"><code class="code">Tailwind CSS 3</code></td><td class="px-3 py-2 text-gray-400">Dark mode dipaksa; plugin forms + typography.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">JS</td><td class="px-3 py-2"><code class="code">Alpine.js 3</code></td><td class="px-3 py-2 text-gray-400">Interaktivitas ringan tanpa SPA.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Grafik</td><td class="px-3 py-2"><code class="code">Chart.js 4</code></td><td class="px-3 py-2 text-gray-400">Analitik klik & kunjungan.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Drag &amp; drop</td><td class="px-3 py-2"><code class="code">SortableJS</code></td><td class="px-3 py-2 text-gray-400">Urutan item biolink.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Bundler</td><td class="px-3 py-2"><code class="code">Vite 5</code></td><td class="px-3 py-2 text-gray-400"><code class="code">npm run build</code> → <code class="code">public/build/</code>.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Database</td><td class="px-3 py-2"><code class="code">PostgreSQL 17</code></td><td class="px-3 py-2 text-gray-400">Satu-satunya DB. Primary key UUID (urut, gaya v7).</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Web server</td><td class="px-3 py-2"><code class="code">Nginx</code> + <code class="code">php-fpm</code></td><td class="px-3 py-2 text-gray-400">Dua container terpisah.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Container</td><td class="px-3 py-2"><code class="code">Docker Compose</code></td><td class="px-3 py-2 text-gray-400">6 service; port host default <code class="code">9090</code>.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">QR</td><td class="px-3 py-2"><code class="code">simple-qrcode</code></td><td class="px-3 py-2 text-gray-400">SVG dibuat on-the-fly, tidak disimpan ke disk.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">PDF</td><td class="px-3 py-2"><code class="code">laravel-dompdf</code></td><td class="px-3 py-2 text-gray-400">Ekspor laporan analitik.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Captcha</td><td class="px-3 py-2"><code class="code">Cloudflare Turnstile</code></td><td class="px-3 py-2 text-gray-400">Fail-closed saat diaktifkan.</td></tr>
            <tr><td class="px-3 py-2 text-gray-300">Testing</td><td class="px-3 py-2"><code class="code">PHPUnit 12</code></td><td class="px-3 py-2 text-gray-400">Berjalan di atas PostgreSQL sungguhan.</td></tr>
        </tbody>
    </table>
</div>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Struktur Kode (Tree View)</h3>
<p class="mb-3">Hanya berkas yang ditulis tangan — <code class="code">vendor/</code> dan <code class="code">node_modules/</code> dihasilkan saat build.</p>

<pre class="code-block">beznlink/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/                     # Breeze: login, register, password
│   │   │   ├── AdminController.php       # panel admin (user, domain, laporan, backup, docs)
│   │   │   ├── BiolinkController.php     # editor biolink + item
│   │   │   ├── BiolinkPageController.php # halaman publik /@username
│   │   │   ├── DashboardController.php   # ringkasan pengguna
│   │   │   ├── DomainController.php      # custom domain milik user
│   │   │   ├── ProfileController.php     # hapus akun (Breeze)
│   │   │   ├── PublicShortlinkController.php # pemendek tanpa login
│   │   │   ├── RedirectController.php    # resolusi /{code} → 302
│   │   │   ├── ReportController.php      # laporan penyalahgunaan & bug
│   │   │   ├── SettingsController.php    # profil & password pengguna
│   │   │   └── ShortlinkController.php   # CRUD shortlink pengguna
│   │   ├── Middleware/
│   │   │   ├── EnsureAdminConfigured.php # gerbang 503 saat admin belum diisi
│   │   │   ├── EnsureUserDashboard.php   # admin dialihkan dari dashboard user
│   │   │   ├── EnsureUserIsAdmin.php     # alias middleware `admin`
│   │   │   ├── SecurityHeaders.php       # CSP, X-Frame-Options, dll.
│   │   │   └── TrackSiteVisit.php        # pelacakan kunjungan halaman publik
│   │   └── Requests/                     # FormRequest (validasi terpusat)
│   ├── Listeners/
│   │   └── RecordLoginActivity.php       # stempel login: waktu, jumlah, IP anonim
│   ├── Models/
│   │   ├── Concerns/UsesOrderedUuids.php # primary key UUID berurut
│   │   ├── Biolink.php                   # username = accessor ke user->username
│   │   ├── BiolinkItem.php               # hapus item → hapus klik-nya
│   │   ├── Click.php                     # analitik polimorfik (shortlink|biolink)
│   │   ├── Domain.php  Report.php  Setting.php
│   │   ├── Shortlink.php                 # hapus link → hapus klik-nya
│   │   ├── SiteVisit.php
│   │   └── User.php                      # sumber tunggal username + aktivitas login
│   ├── Rules/ShortCodeRule.php           # blokir kode yang bentrok route
│   ├── Services/
│   │   ├── AccountEraser.php             # hapus akun beserta SELURUH jejaknya
│   │   ├── AnalyticsExportService.php    # ekspor CSV/PDF
│   │   ├── AnalyticsService.php          # agregasi klik
│   │   ├── ClickTracker.php              # catat klik (IP dianonimkan)
│   │   ├── GeoipService.php              # lookup negara, privacy-first
│   │   ├── QRCodeGenerator.php  ShortcodeGenerator.php
│   │   └── TurnstileService.php
│   └── Support/
│       ├── IpAnonymizer.php              # nolkan oktet terakhir sebelum disimpan
│       ├── ReservedPaths.php             # daftar path yang tak boleh jadi shortcode
│       └── SiteSettings.php              # konfigurasi dari panel admin (di-cache)
├── bootstrap/app.php                     # registrasi middleware & alias
├── config/
│   ├── icons.php                         # katalog ikon untuk picker biolink
│   └── shortlink.php                     # fallback base URL, TTL anonim, paket
├── database/
│   ├── factories/                        # UserFactory, ReportFactory
│   ├── migrations/                       # skema; semua PK bertipe UUID
│   └── seeders/
│       ├── AdminSeeder.php               # akun admin dari .env (idempoten)
│       ├── DatabaseSeeder.php            # default: TANPA data contoh
│       ├── DemoSeeder.php                # data mainan lokal (opsional)
│       └── SettingSeeder.php             # branding saja — TIDAK menanam domain
├── docker/
│   ├── nginx/                            # konfigurasi situs
│   └── php/
│       ├── backup-loop.sh                # pg_dump harian
│       ├── entrypoint.sh                 # APP_KEY, migrasi, seed, cache, storage:link
│       ├── php.ini  www.conf
├── docs/                                 # dokumentasi pengguna
├── docs-dev/                             # dokumentasi pengembang (sumber halaman ini)
├── public/                               # document root (index.php, favicon, img)
├── resources/
│   ├── css/app.css                       # Tailwind + utilitas kustom
│   ├── js/app.js                         # Alpine, Chart.js, SortableJS
│   └── views/
│       ├── admin/                        # panel admin + docs/
│       ├── auth/                         # login, register, reset password
│       ├── components/                   # icon, stat, modal, layouts/
│       ├── dashboard/                    # area pengguna (shortlink, biolink, analitik)
│       ├── errors/                        # halaman error berbranding
│       ├── exports/                       # template PDF
│       └── public/                        # landing, harga, self-hosting, laporan
├── routes/
│   ├── auth.php                          # route Breeze
│   ├── console.php                       # perintah artisan kustom BeznLink
│   └── web.php                           # SEMUA route; publik /{code} & /@user PALING AKHIR
├── tests/Feature/                        # 197 test, berjalan di PostgreSQL
├── Dockerfile                            # 3 stage: node build → composer → runtime
├── docker-compose.yml                    # db, app, nginx, worker, scheduler, backup
├── start.sh                              # bootstrap SATU PERINTAH di server baru
├── stop.sh  backup.sh  restore.sh  test-db.sh
├── AGENTS.md  CLAUDE.md                  # panduan kontributor & agen AI
└── phpunit.xml                           # konfigurasi test (PostgreSQL)</pre>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Skema Database</h3>
<pre class="code-block">users ──┬─< shortlinks ──< clicks (link_type='shortlink')
        │        └─> domains (opsional, custom domain)
        ├─── biolinks (1:1) ──< biolink_items ──< clicks (link_type='biolink')
        ├─< domains
        └─< reports (user_id di-NULL-kan saat akun dihapus)

settings      # konfigurasi panel admin (base_url, app_name, tagline)
site_visits   # kunjungan halaman publik (IP dianonimkan)
cache, jobs   # bawaan Laravel</pre>

<ul class="mb-4 list-disc space-y-1 pl-5">
    <li>Semua primary key bertipe <code class="code">uuid</code> dan berurut (gaya UUIDv7), bukan integer.</li>
    <li><code class="code">clicks.link_id</code> polimorfik — tidak punya foreign key, jadi dibersihkan lewat event model &amp; <code class="code">AccountEraser</code>.</li>
    <li><strong class="text-gray-200">Username hidup di satu tempat:</strong> <code class="code">users.username</code>. Tabel <code class="code">biolinks</code> tidak lagi punya kolom username.</li>
</ul>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Container yang Berjalan</h3>
<pre class="code-block">nginx      :9090 → :80    melayani HTTP, meneruskan PHP ke app
app                       php-fpm; menjalankan migrasi + seeder (RUN_SETUP=true)
db                        PostgreSQL 17 (volume beznlink_pgdata)
worker                    queue:work
scheduler                 schedule:work (tugas terjadwal)
backup                    pg_dump harian → volume beznlink_backups</pre>
