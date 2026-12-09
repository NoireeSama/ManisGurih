<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Manis Gurih</title>
    <meta name="description" content="Manis Gurih — toko kue segar, manis, dan gurih.">
    <link rel="icon" type="image/png" href="{{ asset('gambar/logo/logo%20magu.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('gambar/logo/logo%20magu.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
    @yield('content')
</body>
</html>
