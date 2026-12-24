@props(['themeColor' => '#173a30'])
{{-- Every brand asset lives under public/brand: see brand/logo and brand/icon.
     favicon.ico stays at the web root because browsers request /favicon.ico
     implicitly when a page declares no icon at all. --}}
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('brand/icon/favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('brand/icon/favicon-16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('brand/icon/apple-touch-icon-180.png') }}">
<link rel="manifest" href="{{ asset('brand/site.webmanifest') }}">
<meta name="theme-color" content="{{ $themeColor }}">
<meta name="apple-mobile-web-app-title" content="Kachei">
<meta name="application-name" content="Kachei">
