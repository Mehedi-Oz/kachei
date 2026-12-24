@extends('layouts.vendor', [
    'title' => 'Vendor studio',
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
    $currentUser = auth()->user();
    $displayName = $currentUser?->name ?? 'Rafiqul Islam';
    $nameParts = collect(preg_split('/\s+/', trim($displayName)) ?: [])->filter()->take(2);
    $initials = $nameParts->map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') ?: 'K';
    $userEmail = $currentUser?->email ?? 'rafiqul@example.com';
    $userPhone = $currentUser?->phone ?: '+880 1812-345678';
    $businessName = $displayName.' Services';

    $emailVerified = $currentUser !== null && $currentUser->email_verified_at !== null;
    $phoneVerified = $currentUser !== null && $currentUser->phone_verified_at !== null;
    $verificationSent = session('status') === 'verification-link-sent';

    $businessDocuments = [
        ['key' => 'verify_doc_nid', 'label' => 'National ID (NID)', 'hintKey' => 'verify_doc_hint', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
        ['key' => 'verify_doc_trade', 'label' => 'Trade licence', 'hintKey' => 'verify_doc_hint', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
        ['key' => 'verify_doc_cert', 'label' => 'Certification', 'hintKey' => 'verify_doc_hint', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
        ['key' => 'verify_doc_other', 'label' => 'Other supporting document', 'hintKey' => 'verify_doc_hint', 'hint' => 'JPG, PNG or PDF · up to 10 MB'],
    ];

    $stats = [
        ['icon' => 'calendar-check', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '3', 'labelKey' => 'stat_today_appointments', 'label' => 'Today’s appointments', 'noteKey' => 'stat_today_appointments_note', 'note' => 'Next one starts at 11:00 AM'],
        ['icon' => 'bell', 'iconClass' => 'bg-saffron-tint text-[#92400E]', 'value' => '2', 'labelKey' => 'stat_pending_requests', 'label' => 'Pending requests', 'noteKey' => 'stat_pending_requests_note', 'note' => '1 expires in 4 hours'],
        ['icon' => 'wallet', 'iconClass' => 'bg-soft text-primary', 'value' => '৳18,500', 'labelKey' => 'stat_week_earnings', 'label' => 'This week’s earnings', 'noteKey' => 'stat_week_earnings_note', 'note' => '৳5,500 pending payout'],
        ['icon' => 'eye', 'iconClass' => 'bg-mint-50 text-primary', 'value' => '128', 'labelKey' => 'stat_profile_views', 'label' => 'Profile views', 'noteKey' => 'stat_profile_views_note', 'note' => '+12% vs last week'],
    ];

    $todayAppointments = [
        ['time' => '11:00 AM', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'statusKey' => 'status_confirmed', 'status' => 'Confirmed', 'pending' => false],
        ['time' => '2:30 PM', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'statusKey' => 'status_confirmed', 'status' => 'Confirmed', 'pending' => false],
        ['time' => '5:30 PM', 'name' => 'Sadia Islam', 'service' => 'Lighting installation', 'statusKey' => 'status_pending', 'status' => 'Pending confirmation', 'pending' => true],
    ];

    $pendingRequests = [
        ['initials' => 'NJ', 'name' => 'Nusrat Jahan', 'service' => 'AC servicing & gas refill', 'meta' => 'Today · 2:30 PM · Dhanmondi', 'price' => '৳1,850', 'expires' => 'Expires in 4h'],
        ['initials' => 'IH', 'name' => 'Imran Hossain', 'service' => 'Bathroom pipe leak repair', 'meta' => 'Tomorrow · 10:00 AM · Mohammadpur', 'price' => '৳1,200', 'expires' => 'Expires in 21h'],
    ];

    $earningsBars = [
        ['label' => 'Mon', 'height' => 42],
        ['label' => 'Tue', 'height' => 58],
        ['label' => 'Wed', 'height' => 36],
        ['label' => 'Thu', 'height' => 64],
        ['label' => 'Fri', 'height' => 80],
        ['label' => 'Sat', 'height' => 96, 'highlight' => true],
        ['label' => 'Sun', 'height' => 54],
    ];

    $ratingBars = [
        ['label' => 'Jun', 'height' => 56],
        ['label' => 'Jul', 'height' => 64],
        ['label' => 'Aug', 'height' => 68],
        ['label' => 'Sep', 'height' => 82],
        ['label' => 'Oct', 'height' => 100, 'highlight' => true],
    ];

    $allVendorBookings = [
        ['day' => '24', 'month' => 'Dec', 'customer' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'meta' => 'Today, 11:00 AM · Dhanmondi', 'price' => '৳2,200', 'statusKey' => 'status_confirmed', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
        ['day' => '24', 'month' => 'Dec', 'customer' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'meta' => 'Today, 2:30 PM · Mohammadpur', 'price' => '৳1,100', 'statusKey' => 'status_confirmed', 'status' => 'Confirmed', 'chip' => 'border-mint-200 bg-mint-50 text-primary'],
        ['day' => '24', 'month' => 'Dec', 'customer' => 'Sadia Islam', 'service' => 'Lighting installation', 'meta' => 'Today, 5:30 PM · Lalmatia', 'price' => '৳1,600', 'statusKey' => 'status_pending', 'status' => 'Pending confirmation', 'chip' => 'border-saffron/30 bg-saffron-tint text-[#92400E]'],
        ['day' => '27', 'month' => 'Dec', 'customer' => 'Nusrat Jahan', 'service' => 'AC servicing & gas refill', 'meta' => 'Sunday, 10:00 AM · Dhanmondi', 'price' => '৳1,850', 'statusKey' => 'status_scheduled', 'status' => 'Scheduled', 'chip' => 'border-border bg-soft text-body'],
    ];

    $threads = [
        ['initials' => 'FR', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'time' => '5m ago', 'snippet' => 'I am home now, please ring the bell when you arrive.', 'unread' => 2, 'active' => true],
        ['initials' => 'TA', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'time' => '1h ago', 'snippet' => 'The master bedroom fan also rattles, can you check it?', 'unread' => 1, 'active' => false],
        ['initials' => 'SI', 'name' => 'Sadia Islam', 'service' => 'Lighting installation', 'time' => 'Yesterday', 'snippet' => 'Do you need me to buy the dimmer switches?', 'unread' => 0, 'active' => false],
    ];

    $reviews = [
        ['initials' => 'FR', 'name' => 'Farhana Rahman', 'service' => 'Electrical wiring check', 'date' => '2 days ago', 'rating' => 5, 'quote' => 'Arrived on time and explained the wiring issue clearly. Clean work and no surprises on price.'],
        ['initials' => 'TA', 'name' => 'Tanvir Ahmed', 'service' => 'Fan & switch repair', 'date' => '8 Dec 2026', 'rating' => 5, 'quote' => 'Fixed two fans and a switch panel in one visit. Friendly, quick and fair.'],
        ['initials' => 'NJ', 'name' => 'Nusrat Jahan', 'service' => 'AC servicing & gas refill', 'date' => '28 Nov 2026', 'rating' => 4, 'quote' => 'Very good service, just arrived a little later than planned. Would book again.'],
    ];
@endphp

    <header class="sticky top-0 z-50 px-3 pt-3 md:px-5 md:pt-4">
        <div class="mx-auto w-full max-w-[1360px]">
            <div class="dashboard-navbar flex min-h-[60px] items-center justify-between gap-2 rounded-[20px] px-3 lg:min-h-[68px] lg:gap-4 lg:rounded-full lg:pl-4 lg:pr-3">
                <div class="flex min-w-0 items-center gap-2 lg:gap-4">
                    <a href="{{ url('/') }}" class="inline-flex min-h-[44px] shrink-0 items-center rounded-full pr-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron" aria-label="Kachei home">
                        <x-brand-logo tone="light" class="h-5 w-auto lg:h-[22px]" sizes="(min-width: 1024px) 6.5rem, 5rem" />
                    </a>
                    <span class="hidden h-6 w-px bg-white/15 xl:block" aria-hidden="true"></span>
                    <span class="hidden items-center gap-1.5 font-label text-label-sm font-semibold text-white/60 xl:inline-flex">
                        <x-icon name="briefcase" class="h-3.5 w-3.5" />
                        <span data-i18n="role_vendor">Vendor</span>
                    </span>
                </div>

                <form role="search" action="{{ url('/search') }}" method="GET" class="relative hidden min-w-0 flex-1 md:block md:max-w-[400px]">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/55">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input type="search" name="q" aria-label="Search services or bookings" data-i18n-aria-label="search_aria" data-i18n-placeholder="search_placeholder" placeholder="Search services or bookings..." class="h-10 w-full rounded-full border border-white/15 bg-white/10 pl-10 pr-4 font-body text-body-sm text-white placeholder:text-white/50 transition focus:border-saffron/70 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-saffron/40">
                </form>

                <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                    <button type="button" aria-label="Notifications" class="relative hidden h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/[0.06] text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron sm:inline-flex">
                        <x-icon name="bell" class="h-[18px] w-[18px]" />
                        <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-saffron ring-2 ring-[#0B3B36]" aria-hidden="true"></span>
                    </button>

                    <div class="dashboard-lang inline-flex items-center rounded-full border border-white/15 bg-white/[0.07] p-0.5" role="group" aria-label="Language switcher">
                        <button type="button" data-lang-btn="en" aria-pressed="true" class="inline-flex h-8 min-w-9 cursor-pointer items-center justify-center rounded-full px-2.5 font-label text-label-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">EN</button>
                        <button type="button" data-lang-btn="bn" aria-pressed="false" class="inline-flex h-8 min-w-[54px] cursor-pointer items-center justify-center rounded-full px-2.5 font-label text-label-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">বাংলা</button>
                    </div>

                    <div class="relative">
                        <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] p-1 pr-1.5 text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron lg:pr-2">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-saffron font-label text-label-sm font-bold text-on-saffron" aria-hidden="true">{{ $initials }}</span>
                            <x-icon name="chevron-down" class="dashboard-chevron hidden h-4 w-4 text-white/70 sm:block" />
                            <span class="sr-only" data-i18n="account_menu_label">Account menu</span>
                        </button>

                        <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-border bg-surface p-1.5 text-ink shadow-[0_18px_44px_-18px_rgba(15,23,42,0.3)]">
                            <button type="button" data-nav-target="account" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="user" class="h-4 w-4" />
                                </span>
                                <span data-i18n="menu_profile">Profile</span>
                            </button>
                            <button type="button" data-nav-target="account" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="settings" class="h-4 w-4" />
                                </span>
                                <span data-i18n="menu_settings">Settings</span>
                            </button>
                            <div class="my-1 border-t border-border"></div>
                            <button type="button" data-nav-target="verification" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="shield-check" class="h-4 w-4" />
                                </span>
                                <span data-i18n="nav_verification">Verification</span>
                                @unless ($emailVerified)
                                    <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-saffron-tint px-1.5 font-label text-[11px] font-bold text-[#92400E]">!</span>
                                @endunless
                            </button>
                            <div class="my-1 border-t border-border"></div>
                            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="repeat" class="h-4 w-4" />
                                </span>
                                <span data-i18n="switch_to_customer">Customer view</span>
                                <x-icon name="arrow-up-right" class="ml-auto h-3.5 w-3.5 text-muted" />
                            </a>
                            <div class="my-1 border-t border-border"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-error transition hover:bg-[#FEF2F2] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#FEF2F2] text-error">
                                        <x-icon name="log-out" class="h-4 w-4" />
                                    </span>
                                    <span data-i18n="menu_logout">Log out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
        <aside class="hidden lg:sticky lg:top-[92px] lg:flex lg:w-[248px] lg:shrink-0 lg:flex-col lg:gap-4" aria-label="Dashboard navigation">
            <nav class="flex flex-col gap-1 rounded-panel-sm border border-border bg-surface p-3 shadow-sm">
                <p class="px-3 pb-2 pt-1 font-label text-label-sm font-semibold text-muted" data-i18n="sidebar_menu">Menu</p>
                <button type="button" data-nav-item="overview" aria-current="page" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="home" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_overview">Overview</span>
                </button>
                <button type="button" data-nav-item="bookings" aria-current="false" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="calendar" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_bookings">Bookings</span>
                    <span class="dashboard-nav-badge">3</span>
                </button>
                <button type="button" data-nav-item="messages" aria-current="false" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="message-circle" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_messages">Messages</span>
                    <span class="dashboard-nav-badge">3</span>
                </button>
                <button type="button" data-nav-item="reviews" aria-current="false" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="star" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_reviews">Reviews</span>
                </button>
                <button type="button" data-nav-item="account" aria-current="false" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="user" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_account">Account</span>
                </button>
                <button type="button" data-nav-item="verification" aria-current="false" class="dashboard-nav-item">
                    <span class="dashboard-nav-icon"><x-icon name="shield-check" class="h-[18px] w-[18px]" /></span>
                    <span data-i18n="nav_verification">Verification</span>
                    @unless ($emailVerified)
                        <span class="dashboard-nav-badge">!</span>
                    @endunless
                </button>
            </nav>

            <div class="rounded-panel-sm border border-border bg-soft p-5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-saffron text-on-saffron shadow-sm" aria-hidden="true">
                    <x-icon name="trending-up" class="h-5 w-5" />
                </span>
                <h2 class="mt-4 font-title text-title-lg text-ink" data-i18n="vendor_tip_title">Profile strength</h2>
                <p class="mt-1.5 font-body text-body-sm text-body" data-i18n="vendor_tip_body">Add 2 portfolio photos to stand out in Dhanmondi search.</p>
                <div class="mt-4">
                    <div class="flex items-center justify-between gap-2 font-label text-label-sm font-semibold">
                        <span class="text-body" data-i18n="vendor_tip_progress">80% complete</span>
                        <span class="text-primary">4/5</span>
                    </div>
                    <span class="mt-1.5 block h-2 overflow-hidden rounded-full bg-surface">
                        <span class="block h-full w-[80%] rounded-full bg-primary"></span>
                    </span>
                </div>
                <button type="button" data-nav-target="account" class="mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                    <span data-i18n="vendor_tip_cta">Complete profile</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="min-w-0">
                    <p class="inline-flex items-center gap-2 font-label text-label-sm font-semibold text-primary">
                        <span class="inline-flex h-1.5 w-1.5 rounded-full bg-saffron" aria-hidden="true"></span>
                        <span data-i18n="eyebrow_vendor">Vendor studio</span>
                    </p>
                    <h1 id="page-greeting" class="mt-2 font-display text-[30px] font-extrabold leading-[1.1] tracking-[-0.03em] text-ink sm:text-[36px]">Welcome back, {{ $displayName }}</h1>
                    <p id="section-subtitle" class="mt-2 max-w-2xl font-body text-[15px] leading-6 text-body">A snapshot of your activity on Kachei.</p>
                </div>
                <button type="button" data-nav-target="account" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-saffron px-5 py-2.5 font-label text-label-md font-semibold text-on-saffron shadow-[0_10px_24px_-12px_rgba(245,158,11,0.75)] transition hover:bg-saffron-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas sm:self-auto">
                    <x-icon name="eye" class="h-4 w-4" />
                    <span data-i18n="cta_view_profile">View profile</span>
                </button>
            </div>

            {{-- Overview --}}
            <section data-dashboard-panel="overview" data-subtitle="A snapshot of your activity on Kachei." class="flex flex-col gap-5 lg:gap-6">
                <article class="hero-gradient relative overflow-hidden rounded-panel-sm p-5 text-white shadow-[0_24px_50px_-28px_rgba(7,42,39,0.6)] sm:p-7 lg:rounded-panel lg:p-8">
                    <div class="hero-grid-pattern pointer-events-none absolute inset-0" aria-hidden="true"></div>
                    <div class="relative grid gap-6 lg:grid-cols-[minmax(0,1.1fr)_minmax(300px,1fr)] lg:items-end">
                        <div>
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 font-label text-label-sm font-semibold text-white/90">
                                    <x-icon name="calendar-check" class="h-3.5 w-3.5 text-saffron" />
                                    <span data-i18n="today_schedule">Today’s schedule</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-saffron px-3 py-1 font-label text-label-sm font-semibold text-on-saffron">
                                    <span data-i18n="today_count">3 visits</span>
                                </span>
                            </div>

                            <h2 class="mt-5 max-w-lg text-balance font-display text-[28px] font-extrabold leading-[1.15] tracking-[-0.025em] sm:text-[34px]" data-i18n="today_headline">3 appointments on today’s calendar</h2>
                            <p class="mt-3 max-w-lg font-body text-[15px] leading-6 text-white/75">
                                <span class="font-semibold text-saffron" data-i18n="next_up_label">Next up</span>:
                                Electrical wiring check with Farhana Rahman at 11:00 AM.
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-2.5">
                                <button type="button" data-nav-target="bookings" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-surface px-5 py-2.5 font-label text-label-md font-semibold text-primary-dark transition hover:bg-mint-50 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark">
                                    <span data-i18n="cta_open_bookings">Open bookings</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </button>
                                <button type="button" data-nav-target="messages" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-white/20 bg-white/[0.07] px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                                    <x-icon name="message-circle" class="h-4 w-4" />
                                    <span data-i18n="cta_message_customer">Message customer</span>
                                </button>
                            </div>
                        </div>

                        <div class="rounded-[20px] border border-white/12 bg-white/[0.08] p-4 backdrop-blur-sm lg:p-5">
                            <div class="flex items-center justify-between gap-3">
                                <p class="font-label text-label-sm font-semibold text-white/65" data-i18n="today_appointments_title">Today’s appointments</p>
                                <span class="font-label text-label-sm font-semibold text-white/50">24 Dec</span>
                            </div>
                            <ul class="mt-3 flex flex-col divide-y divide-white/10">
                                @foreach ($todayAppointments as $appointment)
                                    <li class="flex items-start gap-3 py-3 first:pt-1 last:pb-1">
                                        <span class="w-[68px] shrink-0 font-label text-label-sm font-semibold text-saffron">{{ $appointment['time'] }}</span>
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate font-label text-label-md font-semibold text-white">{{ $appointment['name'] }}</p>
                                            <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-white/65">{{ $appointment['service'] }}</p>
                                        </div>
                                        <span class="mt-0.5 inline-flex shrink-0 items-center gap-1.5 font-label text-[11px] font-semibold {{ $appointment['pending'] ? 'text-saffron' : 'text-white/70' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $appointment['pending'] ? 'bg-saffron' : 'bg-[#5EEAD4]' }}" aria-hidden="true"></span>
                                            <span data-i18n="{{ $appointment['statusKey'] }}">{{ $appointment['status'] }}</span>
                                        </span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </article>

                @unless ($emailVerified)
                    <x-verify-banner audience="vendor" />
                @endunless

                <div class="grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
                    @foreach ($stats as $stat)
                        <article class="flex flex-col gap-4 rounded-panel-sm border border-border bg-surface p-4 shadow-sm sm:p-5">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['iconClass'] }}" aria-hidden="true">
                                <x-icon :name="$stat['icon']" class="h-[18px] w-[18px]" />
                            </span>
                            <div>
                                <p class="font-display text-[26px] font-extrabold leading-none tracking-[-0.02em] text-ink sm:text-[28px]">{{ $stat['value'] }}</p>
                                <p class="mt-2 font-label text-label-md font-semibold text-ink" data-i18n="{{ $stat['labelKey'] }}">{{ $stat['label'] }}</p>
                                <p class="mt-0.5 font-body text-[13px] leading-5 text-muted" data-i18n="{{ $stat['noteKey'] }}">{{ $stat['note'] }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.15fr)_minmax(320px,1fr)] xl:items-start xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="font-title text-title-lg text-ink" data-i18n="pending_requests_title">Pending requests</h3>
                                <p class="mt-1 font-body text-body-sm text-muted" data-i18n="pending_requests_sub">Respond quickly to keep your calendar full</p>
                            </div>
                            <span class="inline-flex shrink-0 items-center rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]" data-i18n="badge_waiting">2 waiting</span>
                        </div>

                        <ul class="mt-4 flex flex-col gap-3">
                            @foreach ($pendingRequests as $request)
                                <li class="rounded-2xl border border-border bg-canvas/70 p-4">
                                    <div class="flex items-start gap-3">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $request['initials'] }}</span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                                <p class="font-label text-label-md font-semibold text-ink">{{ $request['name'] }}</p>
                                                <span class="font-label text-label-md font-semibold text-ink">{{ $request['price'] }}</span>
                                            </div>
                                            <p class="mt-1 font-label text-label-md text-body">{{ $request['service'] }}</p>
                                            <p class="mt-0.5 font-body text-[13px] leading-5 text-muted">{{ $request['meta'] }}</p>
                                        </div>
                                    </div>
                                    <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-border pt-3">
                                        <span class="inline-flex items-center gap-1.5 font-label text-label-sm font-semibold text-[#92400E]">
                                            <x-icon name="clock" class="h-3.5 w-3.5" />
                                            {{ $request['expires'] }}
                                        </span>
                                        <div class="flex items-center gap-2">
                                            <button type="button" class="inline-flex min-h-9 items-center justify-center rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-body transition hover:border-error/30 hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" data-i18n="cta_decline">Decline</button>
                                            <button type="button" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full bg-primary px-3.5 py-1.5 font-label text-label-sm font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas" data-i18n="cta_accept">Accept</button>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4 flex items-start gap-3 rounded-2xl border border-mint-200 bg-mint-50 p-4">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                                <x-icon name="shield-check" class="h-4 w-4" />
                            </span>
                            <p class="font-body text-[13px] leading-5 text-body">
                                <span class="font-semibold text-ink" data-i18n="pending_note_title">92% response rate</span>
                                <span class="block" data-i18n="pending_note_body">Replying within 2 hours keeps your profile at the top of local search.</span>
                            </p>
                        </div>
                    </article>

                    <div class="flex flex-col gap-5 xl:gap-6">
                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-lg text-ink" data-i18n="earnings_title">Earnings snapshot</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted" data-i18n="earnings_sub">This week at a glance</p>
                                </div>
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mint-50 text-primary" aria-hidden="true">
                                    <x-icon name="wallet" class="h-[18px] w-[18px]" />
                                </span>
                            </div>

                            <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                                <div>
                                    <p class="font-body text-[13px] leading-5 text-muted" data-i18n="earnings_this_week">This week</p>
                                    <p class="mt-1 font-display text-[34px] font-extrabold leading-none tracking-[-0.03em] text-ink">৳18,500</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full bg-mint-50 px-2.5 py-1 font-label text-label-sm font-semibold text-success">
                                    <x-icon name="trending-up" class="h-3.5 w-3.5" />
                                    +18%
                                </span>
                            </div>

                            <div class="mt-5">
                                <div class="flex h-24 items-end gap-2" aria-hidden="true">
                                    @foreach ($earningsBars as $bar)
                                        <div class="flex h-full flex-1 flex-col justify-end gap-1.5">
                                            <span class="block w-full rounded-t-lg {{ ! empty($bar['highlight']) ? 'bg-primary' : 'bg-mint-200' }}" style="height: {{ $bar['height'] }}%"></span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-2 flex gap-2">
                                    @foreach ($earningsBars as $bar)
                                        <span class="flex-1 text-center font-label text-[10px] font-semibold text-muted">{{ $bar['label'] }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <dl class="mt-4 flex flex-col gap-2.5 border-t border-border pt-4">
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body" data-i18n="earnings_pending_payout">Pending payout</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink">৳5,500</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body" data-i18n="earnings_next_payout">Next payout</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink" data-i18n="earnings_next_payout_value">Sunday, 28 Dec</dd>
                                </div>
                            </dl>
                        </article>

                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-lg text-ink" data-i18n="rating_title">Rating trend</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted" data-i18n="rating_sub">Last 5 months</p>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                                    <x-icon name="star" class="h-3.5 w-3.5 fill-saffron text-saffron" />
                                    4.9
                                </span>
                            </div>

                            <div class="mt-4 flex items-center gap-3">
                                <p class="font-display text-[38px] font-extrabold leading-none tracking-[-0.03em] text-ink">4.9</p>
                                <div>
                                    <div class="flex items-center gap-0.5" aria-label="4.9 out of 5 stars">
                                        @for ($i = 0; $i < 5; $i++)
                                            <x-icon name="star" class="h-4 w-4 fill-saffron text-saffron" />
                                        @endfor
                                    </div>
                                    <p class="mt-1 font-body text-[13px] leading-5 text-muted" data-i18n="rating_based_on">Based on 48 reviews</p>
                                </div>
                            </div>

                            <div class="mt-5">
                                <div class="flex h-20 items-end gap-2.5" aria-hidden="true">
                                    @foreach ($ratingBars as $bar)
                                        <div class="flex h-full flex-1 flex-col justify-end">
                                            <span class="block w-full rounded-t-lg {{ ! empty($bar['highlight']) ? 'bg-saffron' : 'bg-saffron-tint' }}" style="height: {{ $bar['height'] }}%"></span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-2 flex gap-2.5">
                                    @foreach ($ratingBars as $bar)
                                        <span class="flex-1 text-center font-label text-[10px] font-semibold text-muted">{{ $bar['label'] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Bookings --}}
            <section data-dashboard-panel="bookings" data-subtitle="Upcoming and past service requests." hidden class="flex flex-col gap-5 lg:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h2 class="font-title text-title-lg text-ink" data-i18n="vendor_bookings_title">Booking inbox</h2>
                            <p class="mt-1 font-body text-body-sm text-muted" data-i18n="vendor_bookings_sub">Appointments and requests in one place.</p>
                        </div>
                        <div class="inline-flex w-fit flex-wrap items-center rounded-full border border-border bg-soft p-1" role="group" aria-label="Booking filters">
                            <button type="button" aria-pressed="true" class="min-h-9 rounded-full bg-surface px-4 py-1.5 font-label text-label-sm font-semibold text-ink shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" data-i18n="filter_upcoming">Upcoming</button>
                            <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" data-i18n="filter_completed">Completed</button>
                            <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" data-i18n="filter_cancelled">Cancelled</button>
                        </div>
                    </div>

                    <ul class="mt-5 flex flex-col divide-y divide-border">
                        @foreach ($allVendorBookings as $booking)
                            <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                                <div class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-soft py-2 text-center">
                                    <span class="font-display text-[20px] font-extrabold leading-none text-ink">{{ $booking['day'] }}</span>
                                    <span class="mt-1 font-label text-[11px] font-semibold text-muted">{{ $booking['month'] }}</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-label text-label-md font-semibold text-ink">{{ $booking['customer'] }}</p>
                                    <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $booking['service'] }} · {{ $booking['meta'] }}</p>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                                    <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $booking['chip'] }}" data-i18n="{{ $booking['statusKey'] }}">{{ $booking['status'] }}</span>
                                    <span class="min-w-[64px] text-right font-label text-label-md font-semibold text-ink">{{ $booking['price'] }}</span>
                                    <button type="button" class="inline-flex min-h-9 items-center gap-1 rounded-full border border-border bg-surface px-3 py-1.5 font-label text-label-sm font-semibold text-body transition hover:border-primary/30 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                        <span data-i18n="cta_details">Details</span>
                                        <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section>

            {{-- Messages --}}
            <section data-dashboard-panel="messages" data-subtitle="Conversations tied to your bookings." hidden class="flex flex-col gap-5 lg:gap-6">
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_minmax(320px,1fr)] xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="font-title text-title-lg text-ink" data-i18n="messages_title">Messages</h2>
                                <p class="mt-1 font-body text-body-sm text-muted" data-i18n="messages_sub">Keep every booking conversation in one place.</p>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]" data-i18n="badge_new">3 new</span>
                        </div>

                        <ul class="mt-4 flex flex-col gap-2">
                            @foreach ($threads as $thread)
                                <li>
                                    <button type="button" class="flex w-full items-start gap-3 rounded-2xl border p-3.5 text-left transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus {{ $thread['active'] ? 'border-primary/25 bg-mint-50' : 'border-border bg-surface hover:bg-soft' }}">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $thread['initials'] }}</span>
                                        <span class="min-w-0 flex-1">
                                            <span class="flex items-center justify-between gap-2">
                                                <span class="truncate font-label text-label-md font-semibold text-ink">{{ $thread['name'] }}</span>
                                                <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $thread['time'] }}</span>
                                            </span>
                                            <span class="mt-0.5 block truncate font-body text-[13px] leading-5 text-muted">{{ $thread['service'] }}</span>
                                            <span class="mt-1 block line-clamp-1 font-body text-[13px] leading-5 {{ $thread['unread'] > 0 ? 'font-medium text-ink' : 'text-body' }}">{{ $thread['snippet'] }}</span>
                                        </span>
                                        @if ($thread['unread'] > 0)
                                            <span class="inline-flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-saffron px-1.5 font-label text-[11px] font-bold text-on-saffron" aria-label="{{ $thread['unread'] }} unread messages">{{ $thread['unread'] }}</span>
                                        @endif
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    </article>

                    <article class="flex flex-col rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-center gap-3 border-b border-border pb-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-md font-bold text-primary-dark" aria-hidden="true">FR</span>
                            <div class="min-w-0">
                                <h3 class="truncate font-label text-label-md font-semibold text-ink">Farhana Rahman</h3>
                                <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-muted">Electrical wiring check · Today, 11:00 AM</p>
                            </div>
                            <span class="ml-auto inline-flex shrink-0 items-center gap-1 rounded-full bg-mint-50 px-2.5 py-1 font-label text-label-sm font-semibold text-primary">
                                <x-icon name="calendar-check" class="h-3.5 w-3.5" />
                                <span data-i18n="status_confirmed">Confirmed</span>
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col gap-3 py-5">
                            <div class="max-w-[85%] self-start rounded-2xl rounded-bl-md bg-soft px-4 py-2.5 font-body text-body-sm text-ink">
                                I am home now, please ring the bell when you arrive.
                            </div>
                            <div class="max-w-[85%] self-end rounded-2xl rounded-br-md bg-primary px-4 py-2.5 font-body text-body-sm text-white">
                                On my way, I will be there in 10 minutes.
                            </div>
                            <div class="max-w-[85%] self-start rounded-2xl rounded-bl-md bg-soft px-4 py-2.5 font-body text-body-sm text-ink">
                                Great, thank you!
                            </div>
                        </div>

                        <div class="border-t border-border pt-4">
                            <div class="flex items-center gap-2 rounded-full border border-border bg-canvas p-1.5 pl-4">
                                <input type="text" disabled aria-label="Reply unavailable until live chat is enabled" data-i18n-placeholder="reply_placeholder" placeholder="Live chat opens with real bookings" class="min-w-0 flex-1 border-0 bg-transparent font-body text-body-sm text-ink placeholder:text-muted focus:outline-none focus:ring-0 disabled:cursor-not-allowed">
                                <button type="button" disabled class="inline-flex h-10 w-10 shrink-0 cursor-not-allowed items-center justify-center rounded-full bg-primary text-white opacity-60" aria-label="Send reply">
                                    <x-icon name="send" class="h-4 w-4" />
                                </button>
                            </div>
                        </div>
                    </article>
                </div>
            </section>

            {{-- Reviews --}}
            <section data-dashboard-panel="reviews" data-subtitle="Ratings and feedback from completed jobs." hidden class="flex flex-col gap-5 lg:gap-6">
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(280px,0.8fr)_minmax(0,1.4fr)] xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <p class="font-label text-label-sm font-semibold text-primary" data-i18n="vendor_rating_eyebrow">Your studio rating</p>
                        <div class="mt-3 flex items-end gap-3">
                            <p class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em] text-ink">4.9</p>
                            <div class="pb-1.5">
                                <div class="flex items-center gap-0.5" aria-label="4.9 out of 5 stars">
                                    @for ($i = 0; $i < 5; $i++)
                                        <x-icon name="star" class="h-4 w-4 fill-saffron text-saffron" />
                                    @endfor
                                </div>
                                <p class="mt-1 font-body text-[13px] leading-5 text-muted" data-i18n="vendor_reviews_based_on">Based on 48 reviews</p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col gap-2.5">
                            @foreach ([['stars' => 5, 'count' => 39, 'width' => '81%'], ['stars' => 4, 'count' => 7, 'width' => '15%'], ['stars' => 3, 'count' => 2, 'width' => '4%'], ['stars' => 2, 'count' => 0, 'width' => '0%'], ['stars' => 1, 'count' => 0, 'width' => '0%']] as $row)
                                <div class="flex items-center gap-3">
                                    <span class="flex w-14 shrink-0 items-center gap-1 font-label text-label-sm font-semibold text-body">
                                        {{ $row['stars'] }}
                                        <x-icon name="star" class="h-3 w-3 fill-saffron text-saffron" />
                                    </span>
                                    <span class="h-2 flex-1 overflow-hidden rounded-full bg-soft">
                                        <span class="block h-full rounded-full bg-saffron" style="width: {{ $row['width'] }}"></span>
                                    </span>
                                    <span class="w-6 shrink-0 text-right font-label text-label-sm font-semibold text-muted">{{ $row['count'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-6 flex items-start gap-3 rounded-2xl border border-border bg-soft p-4">
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                                <x-icon name="trending-up" class="h-4 w-4" />
                            </span>
                            <p class="font-body text-[13px] leading-5 text-body">
                                <span class="font-semibold text-ink" data-i18n="vendor_rating_tip_title">+0.3 this year</span>
                                <span class="block" data-i18n="vendor_rating_tip_body">Replying to reviews within a day lifts repeat bookings.</span>
                            </p>
                        </div>
                    </article>

                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <h2 class="font-title text-title-lg text-ink" data-i18n="reviews_title">Recent reviews</h2>
                                <p class="mt-1 font-body text-body-sm text-muted" data-i18n="vendor_reviews_sub">What customers said after their visits.</p>
                            </div>
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                                <x-icon name="star" class="h-[18px] w-[18px]" />
                            </span>
                        </div>

                        <ul class="mt-4 flex flex-col divide-y divide-border">
                            @foreach ($reviews as $review)
                                <li class="py-4 first:pt-0 last:pb-0">
                                    <div class="flex items-start gap-3">
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $review['initials'] }}</span>
                                        <div class="min-w-0 flex-1">
                                            <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                                <div>
                                                    <p class="font-label text-label-md font-semibold text-ink">{{ $review['name'] }}</p>
                                                    <p class="mt-0.5 font-body text-[12px] leading-4 text-muted">{{ $review['service'] }} · {{ $review['date'] }}</p>
                                                </div>
                                                <div class="flex items-center gap-0.5" aria-label="{{ $review['rating'] }} out of 5 stars">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <x-icon name="star" class="h-3.5 w-3.5 {{ $i <= $review['rating'] ? 'fill-saffron text-saffron' : 'text-border' }}" />
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="mt-2 font-body text-body-sm text-body text-pretty">“{{ $review['quote'] }}”</p>
                                            <button type="button" class="mt-2.5 inline-flex min-h-9 items-center gap-1.5 rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-primary transition hover:border-primary/30 hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                                <x-icon name="message-circle" class="h-3.5 w-3.5" />
                                                <span data-i18n="cta_reply">Reply</span>
                                            </button>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </article>
                </div>
            </section>

            {{-- Account --}}
            <section data-dashboard-panel="account" data-subtitle="Profile, contact details, and preferences." hidden class="flex flex-col gap-5 lg:gap-6">
                <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,1fr)] xl:gap-6">
                    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                        <div class="flex flex-wrap items-center gap-4">
                            <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-primary font-display text-[22px] font-extrabold text-white" aria-hidden="true">{{ $initials }}</span>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-title text-title-lg text-ink">{{ $businessName }}</h2>
                                <p class="mt-0.5 font-body text-body-sm text-muted" data-i18n="account_vendor_role">Vendor studio · Dhanmondi, Dhaka</p>
                            </div>
                            @if ($emailVerified)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                                    <x-icon name="shield-check" class="h-3.5 w-3.5" />
                                    <span data-i18n="label_verified">Verified</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-saffron/30 bg-saffron-tint px-3 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                                    <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                    <span data-i18n="label_unverified">Unverified</span>
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-6 font-title text-title-md text-ink" data-i18n="vendor_business_title">Business profile</h3>
                        <dl class="mt-3 grid gap-x-6 gap-y-4 border-t border-border pt-4 sm:grid-cols-2">
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_business_name">Business name</dt>
                                <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $businessName }}</dd>
                            </div>
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_owner_name">Owner</dt>
                                <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $displayName }}</dd>
                            </div>
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_category">Primary category</dt>
                                <dd class="mt-1 font-label text-label-md font-semibold text-ink">Electrical &amp; home repair</dd>
                            </div>
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_service_area">Service area</dt>
                                <dd class="mt-1 font-label text-label-md font-semibold text-ink">Dhanmondi, Mohammadpur &amp; Lalmatia</dd>
                            </div>
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_email">Email address</dt>
                                <dd class="mt-1 break-words font-label text-label-md font-semibold text-ink">{{ $userEmail }}</dd>
                            </div>
                            <div>
                                <dt class="font-label text-label-sm text-muted" data-i18n="label_phone">Phone number</dt>
                                <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $userPhone }}</dd>
                            </div>
                        </dl>
                    </article>

                    <div class="flex flex-col gap-5 xl:gap-6">
                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <h3 class="font-title text-title-md text-ink" data-i18n="payout_title">Payout details</h3>
                                    <p class="mt-1 font-body text-body-sm text-muted" data-i18n="payout_sub">Where your earnings are sent.</p>
                                </div>
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mint-50 text-primary" aria-hidden="true">
                                    <x-icon name="banknote" class="h-[18px] w-[18px]" />
                                </span>
                            </div>
                            <dl class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body" data-i18n="payout_method">Method</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink">bKash · ৳•••• 4821</dd>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <dt class="font-body text-body-sm text-body" data-i18n="payout_next">Next payout</dt>
                                    <dd class="font-label text-label-md font-semibold text-ink" data-i18n="earnings_next_payout_value">Sunday, 28 Dec</dd>
                                </div>
                            </dl>
                            <p class="mt-3 font-body text-[13px] leading-5 text-muted" data-i18n="payout_note">Payouts are sent weekly after completed jobs clear.</p>
                        </article>

                        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                            <h3 class="font-title text-title-md text-ink" data-i18n="sign_out_title">Sign out</h3>
                            <p class="mt-1 font-body text-body-sm text-muted" data-i18n="sign_out_body">Use this device’s secure session and sign back in anytime.</p>
                            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                                @csrf
                                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-border bg-surface px-5 py-2.5 font-label text-label-md font-semibold text-error transition hover:border-error/30 hover:bg-[#FEF2F2] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                    <x-icon name="log-out" class="h-4 w-4" />
                                    <span data-i18n="menu_logout">Log out</span>
                                </button>
                            </form>
                        </article>
                    </div>
                </div>
            </section>

            {{-- Verification --}}
            <section data-dashboard-panel="verification" data-subtitle="Confirm your email, add a phone number, and send business documents for review." hidden class="flex flex-col gap-5 lg:gap-6">
                <div class="flex flex-col gap-2">
                    <h2 class="font-title text-title-lg text-ink" data-i18n="verify_title">Get verified</h2>
                    <p class="max-w-2xl font-body text-body-sm text-muted" data-i18n="verify_sub">Verified vendors appear higher in search and can accept bookings. Email is required — phone and documents can wait.</p>
                </div>

                {{-- Email --}}
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $emailVerified ? 'bg-mint-50 text-primary' : 'bg-saffron-tint text-[#92400E]' }}" aria-hidden="true">
                                <x-icon name="mail" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="min-w-0">
                                <h3 class="font-title text-title-md text-ink" data-i18n="verify_email_card_title">Email address</h3>
                                <p class="mt-1 font-body text-body-sm text-muted" data-i18n="verify_email_card_sub">We send booking confirmations and payout notices here.</p>
                            </div>
                        </div>

                        @if ($emailVerified)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                                <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                <span data-i18n="verify_status_verified">Verified</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-saffron/30 bg-saffron-tint px-3 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                                <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                                <span data-i18n="verify_status_unverified">Not confirmed</span>
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="min-w-0 break-words font-label text-label-md font-semibold text-ink">{{ $userEmail }}</p>

                        @if ($emailVerified)
                            <p class="font-body text-[13px] leading-5 text-success" data-i18n="verify_email_done">Confirmed — nothing else to do here.</p>
                        @elseif ($verificationSent)
                            <p class="inline-flex items-center gap-1.5 font-body text-[13px] leading-5 text-success" role="status">
                                <x-icon name="check-circle" class="h-4 w-4" />
                                <span data-i18n="verify_sent_note">A fresh link is on its way.</span>
                            </p>
                        @else
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                                    <x-icon name="send" class="h-4 w-4" />
                                    <span data-i18n="verify_resend_cta">Send verification email</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </article>

                {{-- Phone --}}
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $phoneVerified ? 'bg-mint-50 text-primary' : 'bg-soft text-primary' }}" aria-hidden="true">
                                <x-icon name="phone" class="h-[18px] w-[18px]" />
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-title text-title-md text-ink" data-i18n="verify_phone_card_title">Phone number</h3>
                                    <span class="inline-flex items-center rounded-full bg-soft px-2 py-0.5 font-label text-[11px] font-semibold text-muted" data-i18n="verify_optional">Optional</span>
                                </div>
                                <p class="mt-1 font-body text-body-sm text-muted" data-i18n="verify_phone_card_sub">Customers see this only after a booking is confirmed.</p>
                            </div>
                        </div>

                        @if ($phoneVerified)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                                <x-icon name="check-circle" class="h-3.5 w-3.5" />
                                <span data-i18n="verify_status_verified">Verified</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-soft px-3 py-1 font-label text-label-sm font-semibold text-body">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                <span data-i18n="verify_status_skipped">Add later</span>
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="min-w-0 break-words font-label text-label-md font-semibold text-ink">{{ $userPhone }}</p>

                        @unless ($phoneVerified)
                            <button type="button" disabled
                                class="inline-flex min-h-10 cursor-not-allowed items-center justify-center gap-2 rounded-full border border-border bg-surface px-4 py-2 font-label text-label-md font-semibold text-muted"
                                title="SMS verification is not switched on yet">
                                <x-icon name="phone" class="h-4 w-4" />
                                <span data-i18n="verify_phone_cta_disabled">Verify by SMS soon</span>
                            </button>
                        @endunless
                    </div>

                    <p class="mt-3 flex items-start gap-2 font-body text-[13px] leading-5 text-muted">
                        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-muted" />
                        <span data-i18n="verify_phone_note">You can keep working without this. SMS codes switch on shortly — we will email you when they do.</span>
                    </p>
                </article>

                {{-- Documents --}}
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start gap-3">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                            <x-icon name="file-text" class="h-[18px] w-[18px]" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="font-title text-title-md text-ink" data-i18n="verify_doc_card_title">Business documents</h3>
                            <p class="mt-1 font-body text-body-sm text-muted" data-i18n="verify_doc_card_sub">A local reviewer checks these once. Upload what you have — one document is enough to start.</p>
                        </div>
                    </div>

                    <div data-verify-documents>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            @foreach ($businessDocuments as $document)
                                <label class="flex cursor-pointer flex-col gap-2 rounded-2xl border border-dashed border-border-input bg-canvas/60 p-4 transition hover:border-primary/50 hover:bg-mint-50/40 focus-within:ring-2 focus-within:ring-focus focus-within:ring-offset-2 focus-within:ring-offset-surface">
                                    <span class="font-label text-label-md font-semibold text-ink" data-i18n="{{ $document['key'] }}">{{ $document['label'] }}</span>
                                    <span class="inline-flex items-center gap-2 font-label text-label-sm font-semibold text-primary">
                                        <x-icon name="upload" class="h-4 w-4" />
                                        <span data-i18n="verify_doc_choose">Choose file</span>
                                    </span>
                                    <span class="truncate font-body text-[12px] leading-4 text-muted" data-verify-file-name data-i18n="verify_doc_none">No file chosen</span>
                                    <span class="font-body text-[11px] leading-4 text-muted" data-i18n="{{ $document['hintKey'] }}">{{ $document['hint'] }}</span>
                                    <input type="file" accept="image/*,.pdf" class="sr-only" data-verify-file>
                                </label>
                            @endforeach
                        </div>

                        <div class="mt-5 flex flex-col gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="max-w-md font-body text-[13px] leading-5 text-muted" data-i18n="verify_doc_privacy">Documents stay private. Only the verification team can open them.</p>
                            <button type="button" data-verify-documents-submit
                                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                                <span data-i18n="verify_doc_submit">Submit for review</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </div>

                        <p data-verify-doc-hint hidden class="mt-3 font-body text-[13px] leading-5 text-error" role="alert" data-i18n="verify_doc_required">Choose at least one file before submitting.</p>
                    </div>

                    <div data-verify-documents-pending hidden class="mt-5 flex items-start gap-3 rounded-2xl border border-mint-200 bg-mint-50 p-4" role="status">
                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                            <x-icon name="check-circle" class="h-[18px] w-[18px]" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-label text-label-md font-semibold text-ink" data-i18n="verify_pending_title">Documents received</p>
                            <p class="mt-1 font-body text-[13px] leading-5 text-body" data-i18n="verify_pending_body">A reviewer looks at them within about 1 business day. You will get an email the moment your profile shows the verified badge.</p>
                        </div>
                    </div>
                </article>
            </section>
        </main>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] lg:hidden" aria-label="Mobile navigation">
        <div class="mx-auto flex max-w-md items-center justify-between gap-0.5 rounded-full border border-border bg-surface p-1.5 shadow-[0_18px_44px_-16px_rgba(15,23,42,0.28)]">
            <button type="button" data-mob-item="overview" aria-current="page" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="home" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_overview">Overview</span>
            </button>
            <button type="button" data-mob-item="bookings" aria-current="false" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="calendar" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_bookings">Bookings</span>
            </button>
            <button type="button" data-mob-item="messages" aria-current="false" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="message-circle" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_messages">Messages</span>
            </button>
            <button type="button" data-mob-item="reviews" aria-current="false" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="star" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_reviews">Reviews</span>
            </button>
            <button type="button" data-mob-item="account" aria-current="false" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="user" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_account">Account</span>
            </button>
            <button type="button" data-mob-item="verification" aria-current="false" class="dashboard-tab">
                <span class="dashboard-tab-icon"><x-icon name="shield-check" class="h-[18px] w-[18px]" /></span>
                <span data-i18n="nav_verification">Verify</span>
            </button>
        </div>
    </nav>
@endsection
