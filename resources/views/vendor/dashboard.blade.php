@extends('layouts.vendor', [
    'title' => 'Dashboard',
    'body' => 'bg-canvas text-ink font-body min-h-screen antialiased selection:bg-primary/15 selection:text-primary',
    'page' => 'dashboard',
])

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
@endpush

@section('content')
@php
    $dashboard = \App\Support\DashboardDemoData::for('vendor', auth()->user());
    $sections = $dashboard['sections'];
    $emailVerified = $dashboard['profile']['emailVerified'];
    $overview = array_merge($sections['overview'], [
        'nextPayout' => $sections['account']['nextPayout'],
        'average' => $sections['reviews']['average'],
        'countLabel' => $sections['reviews']['countLabel'],
    ]);
@endphp

<x-dashboard.shell
    mode="vendor"
    :profile="$dashboard['profile']"
    :badges="$dashboard['badges']"
    :can-use-customer="true"
    :can-use-vendor="true"
>
    <x-dashboard.sections.overview
        mode="vendor"
        :data="$overview"
        :email-verified="$emailVerified"
    />

    <x-dashboard.sections.bookings
        mode="vendor"
        :rows="$sections['bookings']['rows']"
    />

    <x-dashboard.sections.messages
        mode="vendor"
        :threads="$sections['messages']['threads']"
        :active="$sections['messages']['active']"
    />

    <x-dashboard.sections.reviews
        mode="vendor"
        :data="$sections['reviews']"
    />

    <x-dashboard.sections.account
        mode="vendor"
        :profile="$dashboard['profile']"
        :data="$sections['account']"
        :email-verified="$emailVerified"
    />

    <x-dashboard.sections.verification
        mode="vendor"
        :profile="$dashboard['profile']"
        :data="$sections['verification']"
        :email-verified="$emailVerified"
    />
</x-dashboard.shell>
@endsection
