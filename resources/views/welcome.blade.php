<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <title>Kachei</title>
    <meta name="description" content="Book NID-verified electricians, plumbers, AC technicians, tutors, and mechanics in Dhaka with escrow-protected bKash, Nagad, and card payments or grow your service business on Kachei.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-sand text-ink antialiased selection:bg-sage-soft selection:text-ink">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-sage focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-card-sm">
        Skip to main content
    </a>

    {{-- Header --}}
    <header class="sticky top-0 z-30 border-b border-line bg-sand/95 backdrop-blur-sm">
        <div class="mx-auto flex min-h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="/" class="inline-flex items-center gap-2.5 text-xl font-bold tracking-tight text-ink">
                <span class="grid h-8 w-8 place-items-center rounded-full bg-sage text-base font-bold text-white" aria-hidden="true">k</span>
                <span>kachei</span>
                <span class="hidden rounded-full border border-line-strong bg-ivory px-2 py-0.5 text-[11px] font-semibold tracking-wide text-muted sm:inline-block" lang="bn">কাছেই</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold text-ink-soft md:flex" aria-label="Primary">
                <a href="#services" class="py-2 transition-colors hover:text-sage">Services</a>
                <a href="#how-it-works" class="py-2 transition-colors hover:text-sage">How it works</a>
                <a href="#for-vendors" class="py-2 transition-colors hover:text-sage">For vendors</a>
                <a href="#trust" class="py-2 transition-colors hover:text-sage">Escrow &amp; trust</a>
                <a href="#faq" class="py-2 transition-colors hover:text-sage">FAQ</a>
            </nav>

            <div class="hidden items-center gap-3 md:flex">
                <a href="{{ Route::has('login') ? route('login') : '#get-started' }}" class="inline-flex min-h-11 items-center rounded-full px-4 text-sm font-semibold text-ink-soft transition-colors hover:bg-sand-deep hover:text-ink">
                    Log in
                </a>
                <a href="{{ Route::has('register') ? route('register') : '#get-started' }}" class="inline-flex min-h-11 items-center rounded-full bg-sage px-5 text-sm font-semibold text-white shadow-card-sm transition-colors hover:bg-sage-hover">
                    Get started
                </a>
            </div>

            {{-- Accessible mobile menu --}}
            <details class="relative md:hidden">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-full border border-line-strong bg-ivory text-ink transition-colors hover:bg-sand-deep" aria-label="Open navigation menu">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </summary>
                <div class="absolute right-0 mt-2 w-64 rounded-2xl border border-line bg-ivory p-3 shadow-card">
                    <nav class="flex flex-col gap-1 text-sm font-semibold text-ink" aria-label="Mobile">
                        <a href="#services" class="flex min-h-11 items-center rounded-xl px-3 hover:bg-sand">Services</a>
                        <a href="#how-it-works" class="flex min-h-11 items-center rounded-xl px-3 hover:bg-sand">How it works</a>
                        <a href="#for-vendors" class="flex min-h-11 items-center rounded-xl px-3 hover:bg-sand">For vendors</a>
                        <a href="#trust" class="flex min-h-11 items-center rounded-xl px-3 hover:bg-sand">Escrow &amp; trust</a>
                        <a href="#faq" class="flex min-h-11 items-center rounded-xl px-3 hover:bg-sand">FAQ</a>
                        <div class="my-1.5 border-t border-line"></div>
                        <a href="{{ Route::has('login') ? route('login') : '#get-started' }}" class="flex min-h-11 items-center rounded-xl px-3 text-ink-soft hover:bg-sand">Log in</a>
                        <a href="{{ Route::has('register') ? route('register') : '#get-started' }}" class="mt-1 flex min-h-11 items-center justify-center rounded-full bg-sage px-4 text-white hover:bg-sage-hover">Get started</a>
                    </nav>
                </div>
            </details>
        </div>
    </header>

    <main id="main">
        {{-- Hero Section --}}
        <section class="py-12 sm:py-16">
            <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <h1 class="text-balance text-3xl font-bold tracking-tight text-ink sm:text-4xl lg:text-5xl lg:leading-[1.1]">
                    Book trusted local pros. Keep your money safe until the job is done.
                </h1>

                <p class="mx-auto mt-4 max-w-2xl text-base leading-relaxed text-ink-soft sm:text-lg">
                    Whether you need an NID-verified electrician at your doorstep or you are a skilled technician ready for steady, guaranteed work — Kachei protects both sides from booking to payout.
                </p>

                {{-- Dual-Audience Interactive Card --}}
                <div class="mx-auto mt-8 max-w-3xl rounded-[22px] border border-line bg-ivory p-4 text-left shadow-card sm:p-5">
                        <div role="tablist" aria-label="Choose how you use Kachei" class="grid grid-cols-2 gap-2 rounded-full bg-sand p-1">
                            <button
                                type="button"
                                role="tab"
                                id="tab-customer"
                                aria-selected="true"
                                aria-controls="panel-customer"
                                data-audience-tab="customer"
                                class="min-h-11 cursor-pointer rounded-full bg-sage px-4 text-sm font-semibold text-white shadow-card-sm transition-colors"
                            >
                                I need a service
                            </button>
                            <button
                                type="button"
                                role="tab"
                                id="tab-vendor"
                                aria-selected="false"
                                aria-controls="panel-vendor"
                                data-audience-tab="vendor"
                                class="min-h-11 cursor-pointer rounded-full px-4 text-sm font-semibold text-ink-soft transition-colors hover:text-ink"
                            >
                                I offer a service
                            </button>
                        </div>

                        {{-- Customer Panel --}}
                        <div id="panel-customer" role="tabpanel" aria-labelledby="tab-customer" class="mt-4">
                            <form action="#services" method="get" id="hero-search-form" class="grid gap-3 sm:grid-cols-12">
                                <div class="sm:col-span-6">
                                    <label for="service-query" class="sr-only">What service do you need?</label>
                                    <div class="relative">
                                        <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                                        </svg>
                                        <input
                                            id="service-query"
                                            name="q"
                                            type="text"
                                            placeholder="Electrician, AC repair, tutor..."
                                            class="min-h-12 w-full rounded-xl border border-line-strong bg-sand/50 pr-3 pl-10 text-sm text-ink placeholder:text-muted focus:border-sage focus:bg-ivory"
                                        >
                                    </div>
                                </div>
                                <div class="sm:col-span-3">
                                    <label for="area-select" class="sr-only">Select area</label>
                                    <select
                                        id="area-select"
                                        name="area"
                                        class="min-h-12 w-full cursor-pointer rounded-xl border border-line-strong bg-sand/50 px-3 text-sm text-ink focus:border-sage focus:bg-ivory"
                                    >
                                        <option value="">All Dhaka</option>
                                        <option value="dhanmondi">Dhanmondi</option>
                                        <option value="gulshan">Gulshan</option>
                                        <option value="banani">Banani</option>
                                        <option value="uttara">Uttara</option>
                                        <option value="mirpur">Mirpur</option>
                                        <option value="mohammadpur">Mohammadpur</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-3">
                                    <button type="submit" class="inline-flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-sage px-4 text-sm font-semibold text-white transition-colors hover:bg-sage-hover">
                                        <span>Find pros</span>
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                        </svg>
                                    </button>
                                </div>
                            </form>

                            <div class="mt-3.5 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-semibold text-muted">Popular:</span>
                                @foreach (['Electrician', 'AC Service', 'Plumbing', 'Home Tutor', 'Appliance Fix'] as $chip)
                                    <button
                                        type="button"
                                        data-service-chip="{{ $chip }}"
                                        class="min-h-8 cursor-pointer rounded-full border border-line bg-sand px-3 py-1 text-xs font-semibold text-ink-soft transition-colors hover:border-sage hover:bg-sage-soft hover:text-ink"
                                    >
                                        {{ $chip }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Vendor Panel --}}
                        <div id="panel-vendor" role="tabpanel" aria-labelledby="tab-vendor" hidden class="mt-4">
                            <div class="rounded-xl border border-line bg-sand/60 p-4">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                                    <div>
                                        <p class="text-sm font-bold text-ink">Turn your skill into predictable bookings</p>
                                        <p class="mt-1 text-sm text-ink-soft">Verify your NID once from your phone, set fixed or hourly rates in BDT, and get guaranteed escrow payouts.</p>
                                    </div>
                                    <a href="#for-vendors" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 rounded-full bg-sage px-5 text-sm font-semibold text-white transition-colors hover:bg-sage-hover">
                                        <span>Become a vendor</span>
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-x-5 gap-y-1.5 text-xs font-semibold text-ok">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                        Free to list services
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                        You control your calendar
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                        No unpaid doorstep quotes
                                    </span>
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </section>

        {{-- Trust Pillars --}}
        <section class="border-y border-line bg-ivory/70 py-8">
            <div class="mx-auto grid max-w-6xl gap-6 px-4 sm:grid-cols-2 sm:px-6 lg:grid-cols-4 lg:px-8">
                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sage-soft text-sage" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-ink">NID &amp; licence checked</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">Every vendor passes manual document verification before going live.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-ok-soft text-ok" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="10" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-ink">Escrow-protected pay</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">Pay via bKash, Nagad, or card. Funds stay safe until job sign-off.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-warn-soft text-warn" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m12 2 3.1 6.3 6.9 1-5 4.9 1.2 6.8L12 17.8 5.8 21 7 14.2l-5-4.9 6.9-1L12 2Z"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-ink">Verified-booking reviews</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">Only completed, paid bookings can be rated — zero fake reviews.</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sand-deep text-ink" aria-hidden="true">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </span>
                    <div>
                        <h2 class="text-sm font-bold text-ink">Upfront BDT pricing</h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-muted">Fixed, hourly, or written quote rates agreed before work begins.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Popular Services Grid --}}
        <section id="services" class="py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p class="text-xs font-bold tracking-wider text-sage uppercase">Service catalog</p>
                        <h2 class="mt-1.5 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                            Everyday help, vetted for your neighbourhood
                        </h2>
                    </div>
                    <p class="max-w-md text-sm text-muted">
                        Browse transparent starting rates across Dhaka’s most-booked home and personal services.
                    </p>
                </div>

                <div id="search-feedback" class="mt-4 hidden rounded-xl border border-sage/30 bg-sage-soft/70 px-4 py-3 text-sm font-medium text-ink" role="status" aria-live="polite"></div>

                @php
                    $categories = [
                        [
                            'title' => 'Electrical & Wiring',
                            'bn' => 'ইলেকট্রিক্যাল',
                            'price' => 'From ৳400',
                            'desc' => 'Circuit faults, ceiling fan &amp; switchboard installs, IPS &amp; inverter setup.',
                            'img' => '/images/landing/work-switch.jpg',
                            'alt' => 'Wall switchboard installation',
                        ],
                        [
                            'title' => 'AC & Cooling Service',
                            'bn' => 'এসি সার্ভিসিং',
                            'price' => 'From ৳700',
                            'desc' => 'Split AC deep wash, gas refill checks, leak fixes, and seasonal tune-ups.',
                            'img' => '/images/landing/work-fan.jpg',
                            'alt' => 'Indoor cooling unit maintenance',
                        ],
                        [
                            'title' => 'Plumbing & Pipework',
                            'bn' => 'প্লাম্বিং',
                            'price' => 'From ৳450',
                            'desc' => 'Tap &amp; mixer replacement, tank motor issues, drain clearing, and concealed leaks.',
                            'img' => '/images/landing/work-tools.jpg',
                            'alt' => 'Plumbing and handyman toolkit',
                        ],
                        [
                            'title' => 'Home & Academic Tutors',
                            'bn' => 'হোম টিউটর',
                            'price' => 'From ৳500/hr',
                            'desc' => 'SSC, HSC, O/A-Level math, science, English, and Bangla home or online sessions.',
                            'img' => '/images/landing/work-bulb.jpg',
                            'alt' => 'Study desk lamp lighting',
                        ],
                        [
                            'title' => 'Appliance & Fridge Repair',
                            'bn' => 'যন্ত্রপাতি মেরামত',
                            'price' => 'From ৳550',
                            'desc' => 'Refrigerator, washing machine, microwave, and water purifier diagnostics.',
                            'img' => '/images/landing/work-fan-wood.jpg',
                            'alt' => 'Ceiling fixture repair',
                        ],
                        [
                            'title' => 'Deep Cleaning & Shifting',
                            'bn' => 'ক্লিনিং ও শিফটিং',
                            'price' => 'From ৳1,200',
                            'desc' => 'Kitchen degreasing, bathroom sanitation, water tank cleaning, and flat move-in prep.',
                            'img' => '/images/landing/work-wiring.jpg',
                            'alt' => 'Prepared home utility room',
                        ],
                    ];
                @endphp

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $cat)
                        <article class="group flex flex-col overflow-hidden rounded-[20px] border border-line bg-ivory shadow-card-sm transition-shadow hover:shadow-card">
                            <div class="aspect-[16/10] w-full overflow-hidden bg-sand-deep">
                                <img
                                    src="{{ $cat['img'] }}"
                                    alt="{{ $cat['alt'] }}"
                                    width="800"
                                    height="500"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                >
                            </div>
                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="text-lg font-bold text-ink">{{ $cat['title'] }}</h3>
                                    <span class="shrink-0 text-xs font-semibold text-muted" lang="bn">{{ $cat['bn'] }}</span>
                                </div>
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-soft">{!! $cat['desc'] !!}</p>
                                <div class="mt-4 flex items-center justify-between border-t border-line pt-3.5">
                                    <span class="text-sm font-bold text-sage tabular-nums">{{ $cat['price'] }}</span>
                                    <a href="#get-started" class="inline-flex min-h-9 items-center gap-1.5 text-sm font-semibold text-ink transition-colors hover:text-sage">
                                        <span>Book a pro</span>
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- How It Works: Side-by-Side Dual Flow --}}
        <section id="how-it-works" class="border-y border-line bg-ivory/60 py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-2xl text-center">
                    <p class="text-xs font-bold tracking-wider text-sage uppercase">How Kachei works</p>
                    <h2 class="mt-1.5 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                        One clear loop built for both sides of the job
                    </h2>
                    <p class="mt-3 text-sm text-ink-soft sm:text-base">
                        Customers never risk paying for unfinished work. Vendors never waste a day chasing cash.
                    </p>
                </div>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    {{-- Customer Track --}}
                    <div class="rounded-[22px] border border-line bg-ivory p-6 shadow-card-sm sm:p-7">
                        <div class="inline-flex items-center gap-2 rounded-full bg-sand px-3 py-1 text-xs font-bold text-ink">
                            <span>For customers</span>
                            <span class="text-muted">· Seeking help</span>
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-ink">Book with confidence in three steps</h3>

                        <ol class="mt-6 space-y-5">
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sage text-sm font-bold text-white tabular-nums">1</span>
                                <div>
                                    <h4 class="text-base font-bold text-ink">Compare verified pros in your area</h4>
                                    <p class="mt-1 text-sm text-ink-soft">Filter by neighbourhood, real-time availability, BDT price model, and reviews from completed bookings.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sage text-sm font-bold text-white tabular-nums">2</span>
                                <div>
                                    <h4 class="text-base font-bold text-ink">Book a slot &amp; pay into escrow</h4>
                                    <p class="mt-1 text-sm text-ink-soft">Pay securely using bKash, Nagad, or card. Kachei holds the funds safely while the vendor completes the job.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-sage text-sm font-bold text-white tabular-nums">3</span>
                                <div>
                                    <h4 class="text-base font-bold text-ink">Confirm completion &amp; leave a review</h4>
                                    <p class="mt-1 text-sm text-ink-soft">Once you sign off on the work, payment releases to the vendor and your verified review helps your neighbours.</p>
                                </div>
                            </li>
                        </ol>
                    </div>

                    {{-- Vendor Track --}}
                    <div id="for-vendors" class="rounded-[22px] border border-sage/20 bg-sage p-6 text-white shadow-card sm:p-7">
                        <div class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white">
                            <span>For vendors</span>
                            <span class="text-sage-soft">· Selling expertise</span>
                        </div>
                        <h3 class="mt-3 text-xl font-bold text-white">Grow your trade without middlemen</h3>

                        <ol class="mt-6 space-y-5">
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white text-sm font-bold text-sage tabular-nums">1</span>
                                <div>
                                    <h4 class="text-base font-bold text-white">Verify once from your phone</h4>
                                    <p class="mt-1 text-sm text-sage-soft">Upload your NID and trade licence in minutes. Earn the Verified badge that builds instant trust with families.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white text-sm font-bold text-sage tabular-nums">2</span>
                                <div>
                                    <h4 class="text-base font-bold text-white">Set your own prices &amp; hours</h4>
                                    <p class="mt-1 text-sm text-sage-soft">Offer fixed packages, hourly rates, or custom quotes. Block off days anytime and accept only the jobs you want.</p>
                                </div>
                            </li>
                            <li class="flex gap-4">
                                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-white text-sm font-bold text-sage tabular-nums">3</span>
                                <div>
                                    <h4 class="text-base font-bold text-white">Get guaranteed payouts &amp; clear records</h4>
                                    <p class="mt-1 text-sm text-sage-soft">The customer’s money is already in escrow before you travel. Track gross earnings, commission, and net payouts in one ledger.</p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        {{-- Trust & Escrow Deep Dive + Voices --}}
        <section id="trust" class="py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="grid gap-6 lg:grid-cols-12">
                    {{-- Escrow & Safety Card --}}
                    <div class="rounded-[22px] border border-line bg-ivory p-6 shadow-card-sm sm:p-8 lg:col-span-7">
                        <p class="text-xs font-bold tracking-wider text-sage uppercase">Trust architecture</p>
                        <h2 class="mt-1.5 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                            Built for real-world accountability
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft sm:text-base">
                            Hiring someone into your home — or travelling across Dhaka for a job — requires more than a phone directory. Kachei keeps every step documented.
                        </p>

                        <div class="mt-6 grid gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl border border-line bg-sand/60 p-4">
                                <h3 class="text-sm font-bold text-ink">Per-booking chat log</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">Agree on scope, parts, and arrival times inside the booking thread so there are no misunderstandings.</p>
                            </div>
                            <div class="rounded-2xl border border-line bg-sand/60 p-4">
                                <h3 class="text-sm font-bold text-ink">Fair dispute resolution</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">If something goes wrong, support reviews the booking timeline, chat, and photos before releasing or refunding escrow.</p>
                            </div>
                            <div class="rounded-2xl border border-line bg-sand/60 p-4">
                                <h3 class="text-sm font-bold text-ink">Clear cancellation windows</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">Both customers and vendors see exact refund and reschedule rules before confirming a slot.</p>
                            </div>
                            <div class="rounded-2xl border border-line bg-sand/60 p-4">
                                <h3 class="text-sm font-bold text-ink">English &amp; Bangla ready</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">Switch seamlessly between English and বাংলা so every household and tradesperson feels at home.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Pilot Voices (Customer + Vendor) --}}
                    <div class="flex flex-col gap-5 lg:col-span-5">
                        <blockquote class="flex-1 rounded-[22px] border border-line bg-ivory p-6 shadow-card-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-ok-soft px-2.5 py-1 text-xs font-bold text-ok">Customer story</span>
                                <span class="text-xs font-medium text-muted">Dhanmondi</span>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-ink sm:text-base">
                                “Our DB board kept tripping at night. I booked Rafiq on Kachei, saw his NID verification and 37 real reviews, and felt completely at ease knowing the ৳1,200 stayed in escrow until we tested every circuit.”
                            </p>
                            <footer class="mt-4 flex items-center gap-3 border-t border-line pt-3.5">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-sand-deep text-xs font-bold text-ink" aria-hidden="true">NJ</span>
                                <div>
                                    <div class="text-sm font-bold text-ink">Nusrat Jahan</div>
                                    <div class="text-xs text-muted">Household customer · Electrical repair</div>
                                </div>
                            </footer>
                        </blockquote>

                        <blockquote class="flex-1 rounded-[22px] border border-line bg-ivory p-6 shadow-card-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-full bg-sage-soft px-2.5 py-1 text-xs font-bold text-sage">Vendor story</span>
                                <span class="text-xs font-medium text-muted">Dhaka South</span>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-ink sm:text-base">
                                “Before Kachei, I lost hours visiting homes that cancelled at the last minute. Now clients book my open slots, escrow is already funded, and my verified badge brings repeat work every week.”
                            </p>
                            <footer class="mt-4 flex items-center gap-3 border-t border-line pt-3.5">
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-sage-soft text-xs font-bold text-sage" aria-hidden="true">RH</span>
                                <div>
                                    <div class="text-sm font-bold text-ink">Rafiq Hasan</div>
                                    <div class="text-xs text-muted">Verified Electrician · 128 completed jobs</div>
                                </div>
                            </footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </section>

        {{-- FAQ Section (Customer + Vendor) --}}
        <section id="faq" class="border-t border-line bg-ivory/60 py-14 sm:py-16">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <p class="text-xs font-bold tracking-wider text-sage uppercase">Common questions</p>
                    <h2 class="mt-1.5 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                        Answers for customers &amp; vendors
                    </h2>
                </div>

                <div class="mt-8 space-y-3">
                    <details class="group rounded-2xl border border-line bg-ivory px-5 py-4 shadow-card-sm">
                        <summary class="flex min-h-8 cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-ink sm:text-base">
                            <span>How does Kachei’s escrow payment protect my money?</span>
                            <svg class="h-5 w-5 shrink-0 text-muted transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                            When you pay for a booking via bKash, Nagad, or card, Kachei holds the funds in escrow rather than sending them immediately. Once the vendor finishes the job and you confirm completion, the payout is released to the vendor’s ledger.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-line bg-ivory px-5 py-4 shadow-card-sm">
                        <summary class="flex min-h-8 cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-ink sm:text-base">
                            <span>How do vendors get verified on Kachei?</span>
                            <svg class="h-5 w-5 shrink-0 text-muted transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                            During onboarding, vendors upload their National ID (NID) and relevant trade licences or certificates directly from their phone. Our admin team reviews each document privately before approving the profile and awarding the Verified badge.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-line bg-ivory px-5 py-4 shadow-card-sm">
                        <summary class="flex min-h-8 cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-ink sm:text-base">
                            <span>Does it cost anything for a vendor to join?</span>
                            <svg class="h-5 w-5 shrink-0 text-muted transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                            No. Creating a vendor profile, listing your services, and managing your calendar is free. Kachei only deducts a transparent platform commission when a booking is successfully completed and paid out.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-line bg-ivory px-5 py-4 shadow-card-sm">
                        <summary class="flex min-h-8 cursor-pointer list-none items-center justify-between gap-4 text-sm font-bold text-ink sm:text-base">
                            <span>What happens if there is a disagreement about the work?</span>
                            <svg class="h-5 w-5 shrink-0 text-muted transition-transform group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-ink-soft">
                            Either side can open a dispute on the booking before funds are released. Our support and admin team review the booking timeline, in-app chat history, and uploaded photo evidence to issue a fair resolution or refund.
                        </p>
                    </details>
                </div>
            </div>
        </section>

        {{-- Final Dual-Audience CTA --}}
        <section id="get-started" class="py-14 sm:py-16">
            <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
                <div class="rounded-[24px] border border-line bg-ivory p-7 shadow-card sm:p-10 lg:flex lg:items-center lg:justify-between lg:gap-10">
                    <div class="max-w-xl">
                        <p class="text-xs font-bold tracking-wider text-sage uppercase">Ready to start?</p>
                        <h2 class="mt-1.5 text-balance text-2xl font-bold tracking-tight text-ink sm:text-3xl">
                            Find reliable help today, or start earning on your own terms.
                        </h2>
                        <p class="mt-2.5 text-sm text-ink-soft sm:text-base">
                            Join Kachei as a household customer or apply as a verified local service professional.
                        </p>
                    </div>
                    <div class="mt-6 flex flex-col gap-3 sm:flex-row lg:mt-0 lg:shrink-0">
                        <a href="{{ Route::has('register') ? route('register') : '#services' }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-sage px-6 text-sm font-semibold text-white shadow-card-sm transition-colors hover:bg-sage-hover">
                            Find a verified pro
                        </a>
                        <a href="{{ Route::has('register.vendor') ? route('register.vendor') : '#for-vendors' }}" class="inline-flex min-h-12 items-center justify-center rounded-full border border-line-strong bg-sand px-6 text-sm font-semibold text-ink transition-colors hover:bg-sand-deep">
                            Apply as a vendor
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    {{-- Footer --}}
    <footer class="border-t border-line bg-sand-deep/50 py-10">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
            <div>
                <a href="/" class="inline-flex items-center gap-2 text-lg font-bold tracking-tight text-ink">
                    <span class="grid h-7 w-7 place-items-center rounded-full bg-sage text-sm font-bold text-white" aria-hidden="true">k</span>
                    <span>kachei</span>
                </a>
                <p class="mt-1.5 text-xs text-muted">
                    Local services marketplace for Bangladesh · Verified pros, escrow payments, real reviews.
                </p>
            </div>

            <nav class="flex flex-wrap gap-x-6 gap-y-2 text-xs font-semibold text-ink-soft" aria-label="Footer">
                <a href="#services" class="hover:text-sage">Categories</a>
                <a href="#how-it-works" class="hover:text-sage">How it works</a>
                <a href="#for-vendors" class="hover:text-sage">Vendor onboarding</a>
                <a href="#trust" class="hover:text-sage">Escrow &amp; safety</a>
                <a href="#faq" class="hover:text-sage">FAQ</a>
            </nav>
        </div>
    </footer>

    {{-- Minimal vanilla JS progressive enhancement for tabs & search chips --}}
    <script>
        (function () {
            const tabs = document.querySelectorAll('[data-audience-tab]');
            const panels = {
                customer: document.getElementById('panel-customer'),
                vendor: document.getElementById('panel-vendor'),
            };

            function activateTab(target) {
                tabs.forEach((tab) => {
                    const isSelected = tab.getAttribute('data-audience-tab') === target;
                    tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                    tab.classList.toggle('bg-sage', isSelected);
                    tab.classList.toggle('text-white', isSelected);
                    tab.classList.toggle('shadow-card-sm', isSelected);
                    tab.classList.toggle('text-ink-soft', !isSelected);
                });

                Object.entries(panels).forEach(([key, panel]) => {
                    if (panel) {
                        panel.hidden = key !== target;
                    }
                });
            }

            tabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    activateTab(tab.getAttribute('data-audience-tab'));
                });
            });

            const queryInput = document.getElementById('service-query');
            const areaSelect = document.getElementById('area-select');
            const searchForm = document.getElementById('hero-search-form');
            const searchFeedback = document.getElementById('search-feedback');

            document.querySelectorAll('[data-service-chip]').forEach((chip) => {
                chip.addEventListener('click', () => {
                    if (queryInput) {
                        queryInput.value = chip.getAttribute('data-service-chip') || '';
                        queryInput.focus();
                    }
                });
            });

            if (searchForm && searchFeedback) {
                searchForm.addEventListener('submit', (event) => {
                    event.preventDefault();
                    const q = (queryInput && queryInput.value.trim()) || 'all services';
                    const area = (areaSelect && areaSelect.value) ? areaSelect.options[areaSelect.selectedIndex].text : 'All Dhaka';
                    searchFeedback.textContent = 'Showing verified categories for "' + q + '" in ' + area + '. Live vendor search launches with Phase 4.';
                    searchFeedback.classList.remove('hidden');
                    const servicesSection = document.getElementById('services');
                    if (servicesSection) {
                        servicesSection.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            }
        })();
    </script>
</body>
</html>
