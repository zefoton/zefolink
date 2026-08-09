<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $request->requested_host }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0F1110; color: #E8EAED; margin: 0; padding: 24px; }
        .card { max-width: 560px; margin: 0 auto; background: #17191A; border: 1px solid #2A2C2E; border-radius: 14px; padding: 28px; }
        h1 { font-size: 18px; margin: 0 0 16px; }
        p { font-size: 14px; line-height: 1.6; color: #B5BAC2; margin: 8px 0; white-space: pre-wrap; }
        .meta { font-size: 13px; color: #8A8F98; border-top: 1px solid #2A2C2E; margin-top: 20px; padding-top: 12px; }
        code { background: #2A2C2E; padding: 2px 6px; border-radius: 6px; font-size: 13px; color: #B2D5FF; }
        a { color: #B2D5FF; }
    </style>
</head>
<body>
    <div class="card">
        <h1>{{ $request->requested_host }}</h1>
        <p>{{ $body }}</p>
        <div class="meta">
            Permintaan domain dikirim atas nama <strong>{{ $request->full_name }}</strong>
            ({{ $request->email }}). Pelacakan request bisa dilihat dari dashboard akun kamu.
        </div>
    </div>
</body>
</html>
