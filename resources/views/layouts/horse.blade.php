<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @hasSection('seo_title')
        <title>@yield('seo_title') | Akbulut</title>
    @else
        <title>Türkmen Atlary — Ahalteke Bedewi | Akbulut</title>
    @endif

    @hasSection('seo_description')
        <meta name="description" content="@yield('seo_description')">
    @else
        <meta name="description" content="Akbulut kolleksiýasynyň Ahalteke bedewleri. Türkmenistanyň milli aty.">
    @endif

    @hasSection('seo_keywords')
        <meta name="keywords" content="@yield('seo_keywords')">
    @else
        <meta name="keywords" content="Ahalteke, Türkmen aty, bedew, Akbulut, Türkmenistan">
    @endif

    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type"        content="@yield('og_type', 'website')">
    <meta property="og:site_name"   content="Akbulut — ES Ak Bulut">
    <meta property="og:title"       content="@yield('og_title', 'Türkmen Atlary — Akbulut')">
    <meta property="og:description" content="@yield('og_description', 'Akbulut kolleksiýasynyň Ahalteke bedewleri.')">
    <meta property="og:image"       content="@yield('og_image', asset('images/all_horses/1.webp'))">
    <meta property="og:url"         content="{{ url()->current() }}">
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('og_title', 'Türkmen Atlary — Akbulut')">
    <meta name="twitter:image"       content="@yield('og_image', asset('images/all_horses/1.webp'))">

    <meta name="google-site-verification" content="fca6f0b571c8d1af">

    <link rel="shortcut icon" href="{{ asset('images/mini_logo_rounded.png') }}" type="image/png">

    {{-- Google Analytics 4 --}}
    @if(config('app.google_analytics_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('app.google_analytics_id') }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '{{ config('app.google_analytics_id') }}', {
            anonymize_ip: true,
            cookie_flags: 'SameSite=None;Secure'
        });
    </script>
    @endif

    @yield('css')
</head>
<body style="margin:0;padding:0;">
@yield('content')
</body>
<script src="{{ asset('js/app.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
<script src="{{ asset('js/jquery.js') }}"></script>
@yield('js')
</html>
