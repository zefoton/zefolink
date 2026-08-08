{{--
    Deliberately standalone: no Vite bundle, no view composers, no database.
    An error page must still render when the asset build is missing or the
    database is down — which is exactly when 500 pages are served.
--}}
<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" href="/favicon.ico">
    <title>@yield('title') — BeznLink</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center;
               font-family: ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
               background: #111827; color: #f3f4f6; }
        .wrap { width: 100%; max-width: 30rem; padding: 2rem 1rem; text-align: center; }
        .badge { display: inline-flex; align-items: center; gap: .5rem; padding: .35rem .75rem;
                 border: 1px solid #374151; border-radius: 999px; background: #1f2937;
                 font-size: .75rem; font-weight: 600; color: #a3b18a; text-decoration: none; }
        .badge-logo { height: 1.15rem; width: 1.15rem; object-fit: contain; }
        .code { margin: 1.5rem 0 0; font-size: 4.5rem; line-height: 1; font-weight: 800;
                background: linear-gradient(135deg, #95a35a, #6366f1);
                -webkit-background-clip: text; background-clip: text; color: transparent; }
        h1 { margin: .75rem 0 0; font-size: 1.35rem; font-weight: 700; }
        p { margin: .75rem 0 0; color: #9ca3af; font-size: .925rem; line-height: 1.65; }
        .actions { margin-top: 2rem; display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
        .btn { display: inline-block; padding: .7rem 1.25rem; border-radius: .75rem;
               font-size: .875rem; font-weight: 600; text-decoration: none; transition: opacity .2s; }
        .btn:hover { opacity: .85; }
        .btn-primary { background: linear-gradient(135deg, #95a35a, #6366f1); color: #fff; }
        .btn-ghost { border: 1px solid #374151; color: #d1d5db; }
    </style>
</head>
<body>
    <div class="wrap">
        <a href="{{ url('/') }}" class="badge">
            <img src="/img/logo.png" alt="" class="badge-logo">
            BeznLink
        </a>
        <p class="code">@yield('code')</p>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            @yield('secondary')
        </div>
    </div>
</body>
</html>
