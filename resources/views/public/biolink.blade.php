<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $bioName = $biolink->display_name ?: '@'.$biolink->username;
        $bioDescription = $biolink->bio ?: 'Semua link '.$bioName.' dalam satu halaman.';
    @endphp
    <title>{{ $bioName }} · {{ $siteName }}</title>
    <meta name="description" content="{{ $bioDescription }}">
    {{-- User pages are not the site's ranking asset: keep them out of the
         index, but let link equity flow through the "Powered by" footer. --}}
    <meta name="robots" content="noindex,follow">
    <link rel="canonical" href="{{ $biolink->publicUrl() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $bioName }}">
    <meta property="og:description" content="{{ $bioDescription }}">
    <meta property="og:type" content="profile">
    <meta property="og:url" content="{{ $biolink->publicUrl() }}">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $bioName }}">
    <meta name="twitter:description" content="{{ $bioDescription }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('public._biolink_render', ['biolink' => $biolink])
</body>
</html>
