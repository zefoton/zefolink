<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        h1 { font-size: 20px; margin: 0 0 2px; }
        .sub { color: #6b7280; font-size: 11px; margin-bottom: 20px; }
        h2 { font-size: 14px; margin: 22px 0 8px; border-bottom: 2px solid #6366f1; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th { text-align: left; background: #eef2ff; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; }
        th, td { border: 1px solid #e5e7eb; padding: 6px 8px; }
        tr:nth-child(even) td { background: #f9fafb; }
        .num { text-align: right; }
        .footer { margin-top: 28px; text-align: center; color: #9ca3af; font-size: 10px; }
    </style>
</head>
<body>
    <h1>{{ $title }}</h1>
    <p class="sub">mysrc.me — laporan analytics. Dibuat pada {{ $generatedAt }}.</p>
    <div style="text-align:center; margin-bottom: 6px;">
        <img src="{{ public_path('img/logo.png') }}" alt="mysrc.me" style="height: 28px;">
    </div>

    @foreach ($sections as $section)
        <h2>{{ $section['name'] }}</h2>
        <table>
            <thead>
                <tr>
                    @foreach ($section['headers'] as $header)
                        <th @if ($loop->last) class="num" @endif>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse ($section['rows'] as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td @if ($loop->last && is_numeric($cell)) class="num" @endif>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr><td colspan="10" style="text-align:center; color:#9ca3af;">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endforeach

    <div class="footer">Dibuat dengan mysrc.me — Link Shortener &amp; Bio Link by Zefoton Technologies (zefoton.com)</div>
</body>
</html>
