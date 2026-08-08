<p class="mb-4"><code class="code">SiteSettings::baseUrl()</code> (app/Support/SiteSettings.php) menentukan base URL dengan prioritas:</p>
<ol class="mb-4 list-decimal space-y-1 pl-5">
    <li>Custom domain terverifikasi milik link (<code class="code">domain_id</code>).</li>
    <li>Domain sistem utama (<code class="code">is_primary</code> + <code class="code">is_verified</code> + <code class="code">user_id IS NULL</code>).</li>
    <li><code class="code">settings</code> key <code class="code">base_url</code> (edit di <code class="code">/admin/settings</code>).</li>
    <li><code class="code">config('shortlink.base_url')</code> → <code class="code">SHORTLINK_BASE_URL</code> env → <code class="code">APP_URL</code>.</li>
</ol>

<p class="mb-2">Admin mengelola domain sistem di <code class="code">/admin/domains</code>. <strong class="text-gray-200">Custom domain untuk user belum dirilis</strong> — <code class="code">/dashboard/domains</code> admin-only (non-admin mendapat 403). Domain sistem terverifikasi bisa dipilih semua user saat membuat shortlink (dropdown "Domain" di form dashboard).</p>
