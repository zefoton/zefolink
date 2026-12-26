{{--
    Standalone error layout following Zefoton Design System (zefoton-web).
    Zero Vite bundle, zero database queries, zero view composers.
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
    <title>@yield('title') - mysrc - Zefolink</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #101113;
            background-image: radial-gradient(ellipse 70% 50% at 50% 25%, rgba(0, 68, 255, 0.28) 0%, rgba(16, 17, 19, 0) 70%);
            color: #FFFFFF;
            padding: 1.5rem;
        }
        .card {
            width: 100%;
            max-width: 30rem;
            border-radius: 24px;
            background: #181A1F;
            border: 1px solid #2E3136;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.06);
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .35rem .85rem;
            border: 1px solid rgba(59, 91, 255, 0.35);
            border-radius: 999px;
            background: rgba(59, 91, 255, 0.12);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            color: #9EB2FF;
            text-decoration: none;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
            color: #FFFFFF;
            font-weight: 700;
            font-size: .95rem;
            text-decoration: none;
        }
        .brand img { height: 1.4rem; width: 1.4rem; object-fit: contain; }
        .code {
            margin: 1.25rem 0 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 4rem;
            line-height: 1;
            font-weight: 700;
            color: #FFFFFF;
            letter-spacing: -0.04em;
        }
        h1 { margin: .85rem 0 0; font-size: 1.35rem; font-weight: 700; letter-spacing: -0.02em; }
        p { margin: .75rem 0 0; color: #B4B8C2; font-size: .92rem; line-height: 1.6; }
        .actions { margin-top: 2rem; display: flex; gap: .75rem; justify-content: center; flex-wrap: wrap; }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .72rem 1.4rem;
            border-radius: 999px;
            font-size: .875rem;
            font-weight: 500;
            text-decoration: none;
            transition: background-color .15s ease;
        }
        .btn-primary {
            background: #3B5BFF;
            color: #FFFFFF;
            box-shadow: 0 0 24px -6px rgba(59, 91, 255, 0.75);
        }
        .btn-primary:hover { background: #2A4AE8; }
        .btn-ghost {
            background: #202226;
            border: 1px solid #2E3136;
            color: #FFFFFF;
        }
        .btn-ghost:hover { background: #232529; }
    </style>
</head>
<body>
    <div class="card">
        <div>
            <a href="{{ url('/') }}" class="brand">
                <img src="/img/logo.png" alt="">
                mysrc - Zefolink
            </a>
        </div>
        <span class="badge">ERROR @yield('code')</span>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <div class="actions">
            <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
            <a href="mailto:support@zefoton.com" class="btn btn-ghost">Hubungi Support</a>
        </div>
    </div>
</body>
</html>
