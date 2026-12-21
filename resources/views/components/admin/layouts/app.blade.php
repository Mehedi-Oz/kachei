@props([
    'title' => 'Kachei Admin',
    'body' => '',
])

{{-- Admin pages load only the Admin stylesheet: dark surface, no photography,
     no decorative accent. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark">
    <x-brand.head theme-color="#173a30" />
    <title>{{ $title }} — {{ config('app.name', 'Kachei') }}</title>

    @vite(['resources/css/admin/app.css', 'resources/js/app.js'])
</head>
<body class="{{ $body }}">
    {{ $slot }}

    @stack('scripts')
</body>
</html>
