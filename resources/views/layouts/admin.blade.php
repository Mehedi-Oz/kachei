@php
    $appName = config('app.name', 'Kachei');
    $title = $title ?? 'Kachei Admin';
    $body = $body ?? '';
    $page = $page ?? '';
    $themeColor = '#0f0f0f';
@endphp

{{-- Admin pages load only the Admin stylesheet: soot surfaces, one lime accent,
     no photography, no gradients. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <x-brand-head :theme-color="$themeColor" />
    <title>{{ $title }} — {{ $appName }}</title>

    @stack('head')
    @vite(['resources/css/admin/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $body }}" data-page="{{ $page }}">
    @yield('content')

    @stack('scripts')
</body>
</html>
