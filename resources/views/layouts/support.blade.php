@php
    $appName = config('app.name', 'Kachei');
    $title = $title ?? 'Kachei Support';
    $body = $body ?? '';
@endphp

{{-- Support pages load only the Support stylesheet. No photography, no
     marketing copy, no search bar in the chrome. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <x-brand-head theme-color="#173a30" />
    <title>{{ $title }} — {{ $appName }}</title>

    @vite(['resources/css/support/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $body }}">
    @yield('content')

    @stack('scripts')
</body>
</html>
