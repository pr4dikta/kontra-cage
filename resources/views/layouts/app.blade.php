<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth bg-white text-black">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">

    <title>{{ $seo['title'] ?? 'KONTRA CAGE — Official Brand Website' }}</title>
    <meta name="description"
        content="{{ $seo['description'] ?? 'Discover KONTRA CAGE and explore our latest collection. Visit our official Shopee store to shop the collection.' }}">
    <link rel="canonical" href="{{ $seo['canonical_url'] ?? url('/') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $brand['name'] ?? 'KONTRA CAGE' }}">
    <meta property="og:title" content="{{ $seo['title'] ?? 'KONTRA CAGE — Official Brand Website' }}">
    <meta property="og:description"
        content="{{ $seo['description'] ?? 'Discover KONTRA CAGE and explore our latest collection. Visit our official Shopee store to shop the collection.' }}">
    <meta property="og:url" content="{{ $seo['canonical_url'] ?? url('/') }}">
    <meta property="og:locale" content="{{ $seo['locale'] ?? 'en_US' }}">
    @if (!empty($seo['og_image']))
        <meta property="og:image" content="{{ $seo['og_image'] }}">
        <meta property="og:image:alt" content="{{ $brand['name'] ?? 'KONTRA CAGE' }} — Official Brand Website">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
    <meta name="twitter:title" content="{{ $seo['title'] ?? 'KONTRA CAGE — Official Brand Website' }}">
    <meta name="twitter:description"
        content="{{ $seo['description'] ?? 'Discover KONTRA CAGE and explore our latest collection. Visit our official Shopee store to shop the collection.' }}">
    @if (!empty($seo['og_image']))
        <meta name="twitter:image" content="{{ $seo['og_image'] }}">
    @endif

    <link rel="icon" href="{{ asset('images/hero/smiley-kontra.jpg') }}" type="image/jpg">
    {{-- Fonts: Swiss neo-grotesque monospace + condensed display wordmark --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anton&family=Space+Mono:wght@400;700&display=swap"
        rel="stylesheet">

    @if (!empty($seo['organization_schema']))
        <script type="application/ld+json">{!! json_encode($seo['organization_schema'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-black font-mono antialiased selection:bg-black selection:text-white overflow-x-clip">
    <a href="#home"
        class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[100] focus:bg-black focus:px-3 focus:py-2 focus:font-mono focus:text-[11px] focus:uppercase focus:text-white">
        Skip to content
    </a>

    @yield('content')
</body>

</html>
