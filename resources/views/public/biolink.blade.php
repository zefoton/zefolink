<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $biolink->display_name ?: '@'.$biolink->username }} · BeznLink</title>
    <meta name="description" content="{{ $biolink->bio }}">
    <meta property="og:title" content="{{ $biolink->display_name ?: '@'.$biolink->username }}">
    <meta property="og:description" content="{{ $biolink->bio }}">
    <meta property="og:type" content="profile">
    <meta property="og:url" content="{{ $biolink->publicUrl() }}">
    <meta name="twitter:card" content="summary">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    @include('public._biolink_render', ['biolink' => $biolink])
</body>
</html>
