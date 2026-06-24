<!DOCTYPE html>
<html lang="id" data-theme="light" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO Meta --}}
    <title>@yield('title', 'Ubarpay - Aplikasi Management Apotek Modern')</title>
    <meta name="description" content="@yield('meta_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')">
    <meta name="keywords" content="@yield('meta_keywords', 'apotek, manajemen apotek, stok obat, POS apotek, software apotek, ubarpay')">
    <meta name="author" content="Ubarpay">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Ubarpay - Aplikasi Management Apotek Modern')">
    <meta property="og:description" content="@yield('og_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:site_name" content="Ubarpay">
    @yield('og_image')

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Ubarpay - Aplikasi Management Apotek Modern')">
    <meta name="twitter:description" content="@yield('twitter_description', 'Kelola stok obat, transaksi, supplier, laporan, dan operasional apotek dalam satu platform modern.')">

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Additional head content --}}
    @yield('head')
</head>
<body>

    @yield('content')

    {{-- Additional scripts --}}
    @yield('scripts')

</body>
</html>
