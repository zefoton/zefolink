<p class="mb-4"><code class="code">SiteSettings::baseUrl()</code> (app/Support/SiteSettings.php) menentukan base URL utama:</p>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li>Pengaturan <code class="code">base_url</code> yang dikonfigurasi langsung di <a href="{{ route('admin.settings') }}" class="underline text-indigo-400">Pengaturan Admin</a>.</li>
    <li>Jika belum diatur di panel admin, default menggunakan host / IP dari request saat ini (atau <code class="code">APP_URL</code>).</li>
</ol>

<p class="mb-2">Base domain utama disesuaikan langsung melalui halaman <a href="{{ route('admin.settings') }}" class="underline text-indigo-400">Pengaturan Admin</a>.</p>
