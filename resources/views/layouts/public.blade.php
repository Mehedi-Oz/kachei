@php
    $appName = config('app.name', 'Kachei');
    $title = $title ?? null;
    $description = $description ?? null;
    $body = $body ?? '';
    $page = $page ?? '';
    $themeColor = $page === 'landing' ? '#0F766E' : '#173a30';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <x-brand-head :theme-color="$themeColor" />
    <title>{{ $title ? $title . ' — ' . $appName : $appName }}</title>

    @if ($description)
        <meta name="description" content="{{ $description }}">
    @endif

    {{-- Client & Vendor pages load only their own stylesheet. --}}
    @stack('head')
    @vite(['resources/css/client-vendor/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $body }}" data-page="{{ $page }}">
    @yield('content')

    @stack('scripts')
</body>
</html>
