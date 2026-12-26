<p class="mb-4">Semua logika aplikasi ada di Docker (port nginx <strong class="text-gray-200">host</strong> = <code class="code">PORT</code> di <code class="code">.env.docker</code>, default <code class="code">9090</code>).</p>

<h3 class="mb-2 font-semibold text-bio-100">A. Langsung PORT=80 (paling portabel)</h3>
<pre class="code-block">PORT=80 ./start.sh        # nginx Docker menempel 0.0.0.0:80</pre>
<p class="mb-4">Cocok bila host tidak memakai port 80 untuk hal lain. Lalu arahkan DNS: <code class="code">mysrc.me A → IP-SERVER</code>.</p>

<h3 class="mb-2 font-semibold text-bio-100">B. Di belakang reverse proxy (mis. aaPanel)</h3>
<pre class="code-block">location ^~ / {
    proxy_pass http://127.0.0.1:9090;
    proxy_set_header Host $http_host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;   # opsional; Cloudflare sudah mengirimnya
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
}</pre>
<p class="mb-2"><strong class="text-red-300">Jangan menimpa <code class="code">X-Forwarded-Proto</code></strong> bila Cloudflare sudah di depan — Laravel memakai <code class="code">trustProxies(at: '*')</code> + <code class="code">fastcgi_param HTTPS $http_x_forwarded_proto</code> untuk mendeteksi HTTPS.</p>

<h3 class="mb-2 mt-6 font-semibold text-bio-100">Cloudflare (Flexible SSL)</h3>
<p class="mb-2"><code class="code">mysrc.me</code> di-proxy Cloudflare dengan SSL mode <strong class="text-gray-200">Flexible</strong> — TLS berakhir di Cloudflare, origin cukup HTTP port 80. Aktifkan <strong class="text-gray-200">Always Use HTTPS</strong> agar <code class="code">http://mysrc.me</code> diarahkan ke <code class="code">https://mysrc.me</code>. Status origin bisa dicek via <code class="code">https://mysrc.me/up</code>.</p>
