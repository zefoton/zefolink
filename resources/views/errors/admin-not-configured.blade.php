<!DOCTYPE html>
<html lang="id" class="scroll-smooth dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" href="/favicon.ico">
    <title>Login Belum Aktif - mysrc.me</title>
    <style>
        body { margin: 0; font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
               background: #111827; color: #f3f4f6; display: grid; place-items: center; min-height: 100vh; }
        .wrap { max-width: 560px; margin: 2rem 1rem; }
        .card { background: #1f2937; border: 1px solid #374151; border-radius: 1rem;
                padding: 2rem 1.75rem; box-shadow: 0 20px 50px -20px rgba(0, 0, 0, .7); }
        h1 { font-size: 1.35rem; margin: 0 0 .5rem; color: #fbbf24; }
        p { color: #d1d5db; line-height: 1.6; margin: .75rem 0; font-size: .925rem; }
        pre { background: #111827; border: 1px solid #374151; border-radius: .5rem; padding: 1rem;
              font-size: .8rem; overflow-x: auto; color: #93c5fd; }
        .hint { color: #9ca3af; font-size: .85rem; }
        .ok { color: #34d399; font-weight: 600; }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>Login &amp; pendaftaran belum aktif</h1>
            <p>
                Kredensial admin awal belum diisi, jadi login dan pendaftaran dinonaktifkan.
                Isi <strong>ADMIN_EMAIL</strong> dan <strong>ADMIN_PASSWORD</strong> pada file
                <strong>.env.docker</strong> (atau <strong>.env</strong> untuk dev lokal), lalu
                jalankan <span class="hint">./stop.sh && ./start.sh</span>
                (atau <span class="hint">php artisan config:clear</span>).
            </p>
            <pre>ADMIN_NAME="Nama Admin"
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=password-kuat</pre>
            <p class="ok">Halaman depan, link, dan biolink publik tetap berfungsi normal.</p>
            <p class="hint">
                Akun admin dibuat otomatis oleh <strong>AdminSeeder</strong> saat
                <strong>./start.sh</strong> dijalankan.
            </p>
            <p><a href="{{ url('/') }}" style="color:#93c5fd">← Kembali ke halaman depan</a></p>
        </div>
    </div>
</body>
</html>
