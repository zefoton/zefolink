<p class="mb-4">Default <code class="code">MAIL_MAILER=log</code> (email ditulis ke <code class="code">storage/logs/laravel.log</code>). Untuk pengiriman nyata:</p>
<pre class="code-block">MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=user@example.com
MAIL_PASSWORD=password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=no-reply@beznlink.xyz
MAIL_FROM_NAME="${APP_NAME}"</pre>

<p class="mt-4">Saat ini tidak ada email transaksional (forgot-password dihapus — login menunjuk ke <code class="code">/contact</code>); pengaturan SMTP disiapkan untuk kebutuhan masa depan. Push notification juga <strong class="text-gray-200">tidak ada</strong> — model <code class="code">User</code> hanya memakai trait <code class="code">Notifiable</code>.</p>
