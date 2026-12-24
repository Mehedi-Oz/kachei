@extends('layouts.customer', [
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
    $dashboard = \App\Support\DashboardDemoData::for('customer', auth()->user());
    $sections = $dashboard['sections'];
    $emailVerified = $dashboard['profile']['emailVerified'];
@endphp

<x-dashboard.shell
    mode="customer"
    :profile="$dashboard['profile']"
    :badges="$dashboard['badges']"
    :can-use-customer="true"
    :can-use-vendor="false"
>
    <x-dashboard.sections.overview
        mode="customer"
        :data="$sections['overview']"
        :email-verified="$emailVerified"
    />

    <x-dashboard.sections.bookings
        mode="customer"
        :rows="$sections['bookings']['rows']"
    />

    <x-dashboard.sections.messages
        mode="customer"
        :threads="$sections['messages']['threads']"
        :active="$sections['messages']['active']"
    />

    <x-dashboard.sections.reviews
        mode="customer"
        :data="$sections['reviews']"
    />

    <x-dashboard.sections.account
        mode="customer"
        :profile="$dashboard['profile']"
        :data="$sections['account']"
        :email-verified="$emailVerified"
    />

    <x-dashboard.sections.verification
        mode="customer"
        :profile="$dashboard['profile']"
        :email-verified="$emailVerified"
    />
</x-dashboard.shell>
@endsection
