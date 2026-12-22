<x-client-vendor.layouts.app
    title="Book a trusted professional near you"
    description="Book a trusted professional near you. Find verified electricians, plumbers, tutors and more in Dhaka."
    body="bg-canvas text-ink font-body min-h-[1024px] antialiased selection:bg-primary/15 selection:text-primary"
    page="landing"
>
    @push('head')
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">
        <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
    @endpush

    <!-- 1. Top bar -->
    <header class="landing-header sticky top-0 z-50">
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <div class="relative pt-2.5 lg:pt-3">
                <div class="landing-navbar flex h-[60px] items-center justify-between gap-2 rounded-[20px] pl-3 pr-2 lg:h-[68px] lg:gap-4 lg:rounded-full lg:pl-4 lg:pr-3">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="inline-flex min-h-[44px] shrink-0 items-center rounded-full pr-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron" aria-label="Kachei home">
                        <x-brand.logo tone="light" class="h-5 w-auto lg:h-[22px]" sizes="(min-width: 1024px) 6.5rem, 5rem" />
                    </a>

                    <!-- Desktop Nav -->
                    <nav aria-label="Primary navigation" class="hidden items-center gap-0.5 lg:flex">
                        <a href="#services" data-nav-link="services" data-i18n="nav_services" class="inline-flex h-9 items-center justify-center whitespace-nowrap rounded-full px-3.5 font-label text-label-md font-semibold text-white/75 transition-colors duration-state-change hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron xl:px-4">Services</a>
                        <a href="#how-it-works" data-nav-link="how-it-works" data-i18n="nav_how" class="inline-flex h-9 items-center justify-center whitespace-nowrap rounded-full px-3.5 font-label text-label-md font-semibold text-white/75 transition-colors duration-state-change hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron xl:px-4">How it works</a>
                        <a href="#professionals" data-nav-link="professionals" data-i18n="nav_professionals" class="inline-flex h-9 items-center justify-center whitespace-nowrap rounded-full px-3.5 font-label text-label-md font-semibold text-white/75 transition-colors duration-state-change hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron xl:px-4">For professionals</a>
                        <a href="#help" data-nav-link="help" data-i18n="nav_help" class="inline-flex h-9 items-center justify-center whitespace-nowrap rounded-full px-3.5 font-label text-label-md font-semibold text-white/75 transition-colors duration-state-change hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron xl:px-4">Help</a>
                    </nav>

                    <!-- Actions -->
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        <!-- Language switch (desktop) -->
                        <div role="group" data-i18n-aria-label="lang_toggle_label" aria-label="Switch language between Bangla and English" class="hidden items-center rounded-full border border-white/15 bg-white/[0.07] p-0.5 lg:inline-flex">
                            <button type="button" data-lang-btn="en" aria-pressed="true" class="inline-flex h-8 min-w-9 cursor-pointer items-center justify-center rounded-full bg-white px-2.5 font-label text-label-sm font-semibold text-primary-dark shadow-sm transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">EN</button>
                            <button type="button" data-lang-btn="bn" aria-pressed="false" class="inline-flex h-8 min-w-[54px] cursor-pointer items-center justify-center rounded-full px-2.5 font-label text-label-sm font-semibold text-white/75 transition-all duration-state-change hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">বাংলা</button>
                        </div>

                        <a href="/login" data-i18n="nav_login" class="hidden h-10 items-center justify-center whitespace-nowrap rounded-full px-4 font-label text-label-md font-semibold text-white/85 transition-colors duration-state-change hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron lg:inline-flex">Login</a>

                        <a href="/register" class="group inline-flex h-11 items-center gap-1.5 whitespace-nowrap rounded-full bg-saffron pl-4 pr-1.5 font-label text-label-md font-semibold text-on-saffron shadow-[0_2px_10px_rgba(245,158,11,0.25)] transition-all duration-state-change hover:bg-saffron-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark lg:h-10 lg:pl-5">
                            <span data-i18n="nav_register">Register</span>
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-on-saffron/10 transition-transform duration-state-change group-hover:translate-x-0.5" aria-hidden="true">
                                <x-client-vendor.icon name="arrow-right" class="h-3.5 w-3.5" />
                            </span>
                        </a>

                        <!-- Mobile menu button -->
                        <button type="button" id="mobile-menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex h-11 w-11 shrink-0 cursor-pointer items-center justify-center rounded-full border border-white/15 bg-white/[0.06] text-white transition-colors duration-state-change hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron lg:hidden">
                            <x-client-vendor.icon name="menu" class="h-5 w-5" data-menu-icon="open" />
                            <x-client-vendor.icon name="x" class="hidden h-5 w-5" data-menu-icon="close" />
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu Drawer -->
                <div id="mobile-menu" hidden class="landing-mobile-menu absolute inset-x-0 top-full z-50 mt-2 rounded-[20px] p-2 text-white lg:hidden">
                    <nav aria-label="Mobile navigation" class="flex flex-col">
                        <a href="#services" data-i18n="nav_services" class="flex min-h-[48px] items-center rounded-2xl px-4 font-label text-label-lg font-semibold text-white/90 transition-colors hover:bg-white/10 hover:text-white">Services</a>
                        <a href="#how-it-works" data-i18n="nav_how" class="flex min-h-[48px] items-center rounded-2xl px-4 font-label text-label-lg font-semibold text-white/90 transition-colors hover:bg-white/10 hover:text-white">How it works</a>
                        <a href="#professionals" data-i18n="nav_professionals" class="flex min-h-[48px] items-center rounded-2xl px-4 font-label text-label-lg font-semibold text-white/90 transition-colors hover:bg-white/10 hover:text-white">For professionals</a>
                        <a href="#help" data-i18n="nav_help" class="flex min-h-[48px] items-center rounded-2xl px-4 font-label text-label-lg font-semibold text-white/90 transition-colors hover:bg-white/10 hover:text-white">Help</a>
                    </nav>
                    <div class="mt-2 flex items-center gap-2 border-t border-white/10 px-1 pt-3">
                        <div role="group" data-i18n-aria-label="lang_toggle_label" aria-label="Switch language between Bangla and English" class="flex flex-1 items-center rounded-full border border-white/15 bg-white/[0.06] p-0.5">
                            <button type="button" data-lang-btn="en" aria-pressed="true" class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center rounded-full bg-white px-3 font-label text-label-sm font-semibold text-primary-dark shadow-sm transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">EN</button>
                            <button type="button" data-lang-btn="bn" aria-pressed="false" class="inline-flex h-10 flex-1 cursor-pointer items-center justify-center rounded-full px-3 font-label text-label-sm font-semibold text-white/75 transition-all duration-state-change hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">বাংলা</button>
                        </div>
                        <a href="/login" data-i18n="nav_login" class="inline-flex h-11 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white/10 px-5 font-label text-label-md font-semibold text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main id="main" class="flex flex-col gap-panel-gap-sm pt-3 md:gap-panel-gap md:pt-4">
        <!-- 2. Hero -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section class="hero-panel hero-gradient hero-animate relative overflow-hidden rounded-panel-sm px-gutter-md py-12 text-center md:rounded-panel md:px-gutter-xl md:py-16">
                <div class="hero-grid-pattern pointer-events-none absolute inset-0" aria-hidden="true"></div>

                <div class="relative mx-auto flex max-w-[1040px] flex-col items-center">
                    <h1 data-i18n="hero_headline" class="max-w-3xl text-balance font-display text-display-lg-mobile text-on-primary md:text-display-lg">Book a trusted professional near you</h1>

                    <p data-i18n="hero_sub" class="mt-4 max-w-xl text-pretty font-body text-body-md text-white/80 md:text-body-lg">Find verified electricians, plumbers, tutors and more in Dhaka.</p>

                    <!-- Clean Single-Surface Search Bar -->
                    <div class="relative mt-8 w-full max-w-[780px] md:mt-10">
                        <form id="hero-search-form" role="search" action="/search" class="rounded-2xl bg-surface p-2 text-left shadow-[0_20px_50px_rgba(7,42,39,0.32)] md:rounded-full">
                            <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-0">
                                <!-- Service field -->
                                <div class="relative flex flex-1 items-center gap-3 px-4 py-3 md:py-2.5">
                                    <x-client-vendor.icon name="search" class="h-5 w-5 shrink-0 text-primary" />
                                    <input id="hero-service-input" name="service" type="search" autocomplete="off" aria-label="What service do you need?" data-i18n-aria-label="search_service_label" placeholder="What service do you need?" data-i18n-placeholder="search_service_placeholder" class="w-full border-0 bg-transparent p-0 font-body text-body-md text-ink outline-none placeholder:text-muted focus:outline-none focus:ring-0">

                                    <!-- Popular suggestions popover -->
                                    <div id="service-suggestions" hidden class="absolute left-0 top-full z-30 mt-3 w-full rounded-2xl border border-border bg-surface p-2 shadow-[0_12px_32px_rgba(15,23,42,0.12)]">
                                        <p data-i18n="search_popular" class="px-3 py-1.5 font-label text-label-sm text-muted">Popular in Dhaka</p>
                                        <div class="grid grid-cols-2 gap-1">
                                            <button type="button" data-pick-service="Electrician" data-i18n="suggest_electrician" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">Electrician</button>
                                            <button type="button" data-pick-service="Plumber" data-i18n="suggest_plumber" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">Plumber</button>
                                            <button type="button" data-pick-service="Tutor" data-i18n="suggest_tutor" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">Tutor</button>
                                            <button type="button" data-pick-service="AC repair" data-i18n="suggest_ac" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">AC repair</button>
                                            <button type="button" data-pick-service="Mechanic" data-i18n="suggest_mechanic" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">Mechanic</button>
                                            <button type="button" data-pick-service="Cleaner" data-i18n="suggest_cleaning" class="cursor-pointer rounded-xl px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-soft hover:text-primary">Home cleaning</button>
                                        </div>
                                    </div>
                                </div>

                                <span class="hidden h-7 w-px bg-border md:block" aria-hidden="true"></span>

                                <!-- Location field -->
                                <div class="flex items-center gap-3 border-t border-border px-4 py-3 md:w-[38%] md:border-t-0 md:py-2.5">
                                    <x-client-vendor.icon name="map-pin" class="h-5 w-5 shrink-0 text-muted" />
                                    <input id="hero-location-input" name="area" type="text" aria-label="Where in Dhaka?" data-i18n-aria-label="search_location_label" placeholder="Where in Dhaka? e.g. Mirpur" data-i18n-placeholder="search_location_placeholder" class="w-full border-0 bg-transparent p-0 font-body text-body-md text-ink outline-none placeholder:text-muted focus:outline-none focus:ring-0">
                                    <button type="button" id="use-location-btn" title="Use my location" data-i18n-title="use_location" aria-label="Use my location" data-i18n-aria-label="use_location" class="inline-flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full text-primary transition-colors hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                        <x-client-vendor.icon name="locate-fixed" class="h-4 w-4" />
                                    </button>
                                </div>

                                <!-- Search CTA -->
                                <button type="submit" class="inline-flex h-12 min-w-[120px] shrink-0 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-xl bg-saffron px-7 font-label text-label-lg text-on-saffron transition-all duration-tap-press ease-tap-press hover:bg-saffron-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 active:scale-[0.98] active:bg-saffron-active md:rounded-full">
                                    <span data-i18n="search_btn">Search</span>
                                </button>
                            </div>
                        </form>

                        <!-- Quick-pick popular services -->
                        <div class="mt-5 flex flex-wrap items-center justify-center gap-2">
                            <span data-i18n="hero_popular_label" class="font-label text-label-sm text-white/65">Popular:</span>
                            <a href="/search?service=electrician" data-i18n="suggest_electrician" class="rounded-full border border-white/15 bg-white/8 px-3.5 py-1.5 font-label text-label-sm text-white/90 transition-colors hover:border-white/30 hover:bg-white/15">Electrician</a>
                            <a href="/search?service=plumber" data-i18n="suggest_plumber" class="rounded-full border border-white/15 bg-white/8 px-3.5 py-1.5 font-label text-label-sm text-white/90 transition-colors hover:border-white/30 hover:bg-white/15">Plumber</a>
                            <a href="/search?service=ac-repair" data-i18n="suggest_ac" class="rounded-full border border-white/15 bg-white/8 px-3.5 py-1.5 font-label text-label-sm text-white/90 transition-colors hover:border-white/30 hover:bg-white/15">AC repair</a>
                            <a href="/search?service=cleaning" data-i18n="suggest_cleaning" class="rounded-full border border-white/15 bg-white/8 px-3.5 py-1.5 font-label text-label-sm text-white/90 transition-colors hover:border-white/30 hover:bg-white/15">Home cleaning</a>
                            <a href="/search?service=tutor" data-i18n="suggest_tutor" class="rounded-full border border-white/15 bg-white/8 px-3.5 py-1.5 font-label text-label-sm text-white/90 transition-colors hover:border-white/30 hover:bg-white/15">Tutor</a>
                        </div>
                    </div>

                    <!-- Trust & Pro join footer inside hero -->
                    <div class="mt-10 flex w-full max-w-[920px] flex-col items-center justify-between gap-4 border-t border-white/12 pt-6 text-white/80 sm:flex-row">
                        <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 font-label text-label-sm">
                            <span class="inline-flex items-center gap-2">
                                <x-client-vendor.icon name="shield-check" class="h-4 w-4 text-saffron" />
                                <span data-i18n="trust_verified">NID &amp; licence verified</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <x-client-vendor.icon name="lock" class="h-4 w-4 text-saffron" />
                                <span data-i18n="trust_escrow">Escrow payment protection</span>
                            </span>
                            <span class="inline-flex items-center gap-2">
                                <x-client-vendor.icon name="credit-card" class="h-4 w-4 text-saffron" />
                                <span data-i18n="trust_local_pay">bKash, Nagad &amp; Card</span>
                            </span>
                        </div>
                        <a href="/register?role=professional" data-i18n="hero_pro_join" class="font-label text-label-sm text-white underline decoration-white/40 underline-offset-4 transition-colors hover:text-saffron hover:decoration-saffron">Are you a service professional? Join Kachei</a>
                    </div>
                </div>
            </section>
        </div>

        <!-- 3. Services directory (three service cards plus a see-all card) -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="services" class="rounded-panel-sm border border-border bg-soft p-panel-pad-sm md:rounded-panel md:p-panel-pad">
                <div class="mx-auto max-w-[1200px] flex flex-col items-center text-center">
                    <h2 data-i18n="services_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">Services you can book on Kachei</h2>
                    <p data-i18n="services_sub" class="mt-2.5 max-w-xl text-pretty font-body text-body-md text-body md:text-body-lg">Find a verified professional for your home, vehicle or lessons.</p>
                </div>

                @php
                    $services = [
                        ['slug' => 'cleaning', 'icon' => 'sparkles', 'titleKey' => 'service_cleaning', 'title' => 'Home cleaning', 'descKey' => 'service_cleaning_desc', 'desc' => 'Deep clean, kitchen & rooms'],
                        ['slug' => 'electrician', 'icon' => 'zap', 'titleKey' => 'service_electrical', 'title' => 'Electrical', 'descKey' => 'service_electrical_desc', 'desc' => 'Wiring, fans, switches & panels'],
                        ['slug' => 'plumber', 'icon' => 'droplets', 'titleKey' => 'service_plumbing', 'title' => 'Plumbing', 'descKey' => 'service_plumbing_desc', 'desc' => 'Leaks, pipes, taps & tanks'],
                    ];
                @endphp

                <ul class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 md:mt-10 md:grid-cols-4 md:gap-5">
                    @foreach ($services as $svc)
                        <li class="flex">
                            <a href="/search?service={{ $svc['slug'] }}" class="group flex min-h-[210px] w-full flex-col justify-between rounded-card border border-border bg-surface p-5 shadow-2xs transition-all duration-state-change hover:border-primary/30 hover:shadow-xs focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus lg:p-6">
                                <div class="flex items-start justify-between gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-border bg-soft text-primary transition-colors duration-state-change group-hover:bg-primary/10" aria-hidden="true">
                                        <x-client-vendor.icon :name="$svc['icon']" class="h-5 w-5" />
                                    </span>
                                    <x-client-vendor.icon name="arrow-right" class="mt-2.5 h-4 w-4 shrink-0 text-muted transition-all duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" />
                                </div>
                                <div class="mt-6">
                                    <h3 data-i18n="{{ $svc['titleKey'] }}" class="font-title text-title-lg text-ink transition-colors duration-state-change group-hover:text-primary">{{ $svc['title'] }}</h3>
                                    <p data-i18n="{{ $svc['descKey'] }}" class="mt-2 font-body text-body-sm text-body">{{ $svc['desc'] }}</p>
                                </div>
                            </a>
                        </li>
                    @endforeach

                    <li class="flex">
                        <a href="/search" class="group flex min-h-[210px] w-full flex-col justify-between rounded-card border border-primary-dark bg-primary p-5 text-on-primary shadow-2xs transition-all duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface lg:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-saffron text-on-saffron" aria-hidden="true">
                                    <x-client-vendor.icon name="sliders-horizontal" class="h-5 w-5" />
                                </span>
                                <x-client-vendor.icon name="arrow-right" class="mt-2.5 h-4 w-4 shrink-0 text-white/70 transition-all duration-state-change group-hover:translate-x-0.5 group-hover:text-white" />
                            </div>
                            <div class="mt-6">
                                <h3 data-i18n="services_view_all" class="font-title text-title-lg">See all services</h3>
                                <p data-i18n="services_cta_desc" class="mt-2 font-body text-body-sm text-white/80">AC repair, tutoring, mechanics, painting and more.</p>
                            </div>
                        </a>
                    </li>
                </ul>
            </section>
        </div>

        <!-- 4. How it works (Consistent panel container, rich modern cards, no demo design) -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="how-it-works" class="rounded-panel-sm border border-border bg-surface p-panel-pad-sm md:rounded-panel md:p-panel-pad">
                <div class="mx-auto max-w-[1200px]">
                    <div class="flex flex-col items-center text-center">
                        <h2 data-i18n="how_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">How Kachei works</h2>
                        <p data-i18n="how_sub" class="mt-2.5 max-w-xl text-pretty font-body text-body-md text-body md:text-body-lg">Customers never pay for unfinished work. Professionals never chase cash.</p>

                        <!-- Audience Toggle -->
                        <div role="tablist" aria-label="How Kachei works audience" class="mt-6 inline-flex items-center rounded-xl border border-border bg-soft p-1">
                            <button type="button" role="tab" id="hiw-tab-customers" aria-controls="hiw-modern-customers" aria-selected="true" data-hiw-tab="customers" data-i18n="how_tab_customers" class="min-h-[42px] min-w-[152px] cursor-pointer whitespace-nowrap rounded-lg bg-primary px-5 font-label text-label-md text-on-primary shadow-sm transition-all duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus active:scale-[0.98]">For customers</button>
                            <button type="button" role="tab" id="hiw-tab-professionals" aria-controls="hiw-modern-professionals" aria-selected="false" data-hiw-tab="professionals" data-i18n="how_tab_professionals" class="min-h-[42px] min-w-[152px] cursor-pointer whitespace-nowrap rounded-lg bg-transparent px-5 font-label text-label-md text-body transition-all duration-state-change hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus active:scale-[0.98]">For professionals</button>
                        </div>
                    </div>

                    <div id="hiw-modern-container" class="mx-auto mt-10 transition-opacity duration-state-change">
                        <!-- Customers Steps -->
                        <ol id="hiw-modern-customers" role="tabpanel" aria-labelledby="hiw-tab-customers" class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface px-2.5 py-1 font-label text-label-sm text-primary border border-border">
                                            <span data-i18n="how_step_label">Step</span> 01
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                            <x-client-vendor.icon name="search" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_c1_title" class="mt-5 font-title text-title-lg text-ink">Compare verified pros</h3>
                                    <p data-i18n="how_c1_body" class="mt-2 font-body text-body-md text-body">Filter by area, availability, price in ৳ and reviews.</p>
                                </div>
                                <div class="mt-6 border-t border-border pt-4">
                                    <span data-i18n="how_c1_tag" class="inline-flex items-center gap-2 font-label text-label-sm text-muted">Area · Price ৳ · Reviews</span>
                                </div>
                            </li>

                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface px-2.5 py-1 font-label text-label-sm text-primary border border-border">
                                            <span data-i18n="how_step_label">Step</span> 02
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                            <x-client-vendor.icon name="lock" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_c2_title" class="mt-5 font-title text-title-lg text-ink">Book and pay into escrow</h3>
                                    <p data-i18n="how_c2_body" class="mt-2 font-body text-body-md text-body">Pay with bKash, Nagad or card. Kachei holds the money until the job is done.</p>
                                </div>
                                <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-border pt-4">
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3L13 8L7 13L3 3Z" fill="#E2136E"></path></svg>
                                        <span data-i18n="pay_bkash">bKash</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" fill="#F26522"></circle></svg>
                                        <span data-i18n="pay_nagad">Nagad</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                        <x-client-vendor.icon name="credit-card" class="h-3.5 w-3.5 text-primary" />
                                        <span data-i18n="pay_card">Card</span>
                                    </span>
                                </div>
                            </li>

                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-saffron-tint px-2.5 py-1 font-label text-label-sm text-on-saffron">
                                            <span data-i18n="how_step_label">Step</span> 03
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-saffron text-on-saffron" aria-hidden="true">
                                            <x-client-vendor.icon name="check-circle" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_c3_title" class="mt-5 font-title text-title-lg text-ink">Confirm and review</h3>
                                    <p data-i18n="how_c3_body" class="mt-2 font-body text-body-md text-body">Approve the work. Payment is released and your review helps neighbours.</p>
                                </div>
                                <div class="mt-6 border-t border-border pt-4">
                                    <span data-i18n="how_c3_tag" class="inline-flex items-center gap-2 font-label text-label-sm text-primary">5.0 ★ · Payment released</span>
                                </div>
                            </li>
                        </ol>

                        <!-- Professionals Steps -->
                        <ol id="hiw-modern-professionals" role="tabpanel" aria-labelledby="hiw-tab-professionals" hidden class="grid grid-cols-1 gap-4 md:grid-cols-3 md:gap-5">
                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface px-2.5 py-1 font-label text-label-sm text-primary border border-border">
                                            <span data-i18n="how_step_label">Step</span> 01
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                            <x-client-vendor.icon name="shield-check" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_p1_title" class="mt-5 font-title text-title-lg text-ink">Verify once from your phone</h3>
                                    <p data-i18n="how_p1_body" class="mt-2 font-body text-body-md text-body">Upload your NID and trade licence to get the Verified badge.</p>
                                </div>
                                <div class="mt-6 border-t border-border pt-4">
                                    <span data-i18n="how_p1_tag" class="inline-flex items-center gap-2 font-label text-label-sm text-muted">NID · Trade licence</span>
                                </div>
                            </li>

                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-surface px-2.5 py-1 font-label text-label-sm text-primary border border-border">
                                            <span data-i18n="how_step_label">Step</span> 02
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                            <x-client-vendor.icon name="sliders-horizontal" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_p2_title" class="mt-5 font-title text-title-lg text-ink">Set your prices and hours</h3>
                                    <p data-i18n="how_p2_body" class="mt-2 font-body text-body-md text-body">Offer fixed packages, hourly rates or quotes. Take only the jobs you want.</p>
                                </div>
                                <div class="mt-6 border-t border-border pt-4">
                                    <span data-i18n="how_p2_tag" class="inline-flex items-center gap-2 font-label text-label-sm text-muted">Fixed · Hourly · Quote</span>
                                </div>
                            </li>

                            <li class="flex min-h-[240px] flex-col justify-between rounded-card border border-border bg-soft p-6 transition-all duration-state-change hover:border-primary/30 hover:shadow-xs">
                                <div>
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-saffron-tint px-2.5 py-1 font-label text-label-sm text-on-saffron">
                                            <span data-i18n="how_step_label">Step</span> 03
                                        </span>
                                        <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-saffron text-on-saffron" aria-hidden="true">
                                            <x-client-vendor.icon name="credit-card" class="h-5 w-5" />
                                        </span>
                                    </div>
                                    <h3 data-i18n="how_p3_title" class="mt-5 font-title text-title-lg text-ink">Get paid, see every taka</h3>
                                    <p data-i18n="how_p3_body" class="mt-2 font-body text-body-md text-body">Track earnings, commission and payouts in one ledger.</p>
                                </div>
                                <div class="mt-6 border-t border-border pt-4">
                                    <span data-i18n="how_p3_tag" class="inline-flex items-center gap-2 font-label text-label-sm text-primary">৳ Ledger · Guaranteed payout</span>
                                </div>
                            </li>
                        </ol>

                        <!-- Unified Escrow Payoff Strip -->
                        <div class="mt-6 flex items-center justify-center">
                            <div class="inline-flex items-center gap-2.5 rounded-xl border border-border bg-soft px-5 py-2.5 font-title text-title-md text-ink">
                                <x-client-vendor.icon name="check-circle" class="h-5 w-5 text-primary" />
                                <p id="hiw-payoff">
                                    <span data-payoff="customers" data-i18n="how_payoff_customers">You only pay for finished work</span>
                                    <span data-payoff="professionals" data-i18n="how_payoff_professionals" hidden>Your payout is guaranteed</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- 5. For professionals (Simple, clear, low-clutter 2-column layout) -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="professionals" class="rounded-panel-sm border border-border bg-soft p-panel-pad-sm md:rounded-panel md:p-panel-pad">
                <div class="mx-auto grid max-w-[1200px] grid-cols-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                    <!-- Left: Simple benefits & clear CTA -->
                    <div class="lg:col-span-7">
                        <h2 data-i18n="pros_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">Grow your work with Kachei</h2>
                        <p data-i18n="pros_sub" class="mt-2.5 max-w-xl text-pretty font-body text-body-md text-body md:text-body-lg">Get more customers and get paid safely, from your phone.</p>

                        <ul class="mt-7 flex flex-col gap-4">
                            <li class="flex items-start gap-3.5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                    <x-client-vendor.icon name="users" class="h-5 w-5" />
                                </span>
                                <div>
                                    <h3 data-i18n="pros_more_title" class="font-title text-title-md text-ink">More customers</h3>
                                    <p data-i18n="pros_more_body" class="font-body text-body-sm text-body">People near you search for your skill every day.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                    <x-client-vendor.icon name="lock" class="h-5 w-5" />
                                </span>
                                <div>
                                    <h3 data-i18n="pros_paid_title" class="font-title text-title-md text-ink">Safe payment</h3>
                                    <p data-i18n="pros_paid_body" class="font-body text-body-sm text-body">The customer's money is held by Kachei before you travel. You get paid after the job.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-primary border border-border" aria-hidden="true">
                                    <x-client-vendor.icon name="sliders-horizontal" class="h-5 w-5" />
                                </span>
                                <div>
                                    <h3 data-i18n="pros_choose_title" class="font-title text-title-md text-ink">You choose</h3>
                                    <p data-i18n="pros_choose_body" class="font-body text-body-sm text-body">Set your own prices and hours. Take only the jobs you want.</p>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-8">
                            <a href="/register?role=professional" class="group inline-flex min-h-[48px] w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-primary px-6 py-3 font-label text-label-lg text-on-primary shadow-xs transition-all duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft active:scale-[0.98] sm:w-auto sm:min-w-[230px]">
                                <span data-i18n="join_professional">Join as a professional</span>
                                <x-client-vendor.icon name="arrow-right" class="h-4 w-4 transition-transform duration-state-change group-hover:translate-x-0.5" />
                            </a>
                        </div>
                    </div>

                    <!-- Right: One clean, easy-to-read 3-step card -->
                    <div class="lg:col-span-5">
                        <div class="rounded-card border border-border bg-surface p-6 shadow-2xs md:p-8">
                            <h3 data-i18n="pros_steps_title" class="font-headline text-headline-sm text-ink">Join in 3 steps</h3>

                            <ol class="mt-6 flex flex-col gap-4">
                                <li class="flex items-center gap-4 rounded-xl border border-border bg-soft px-4 py-3.5">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary font-display text-label-md text-on-primary">1</span>
                                    <span data-i18n="pros_step_1" class="font-title text-title-md text-ink">1. Sign up</span>
                                </li>
                                <li class="flex items-center gap-4 rounded-xl border border-border bg-soft px-4 py-3.5">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary font-display text-label-md text-on-primary">2</span>
                                    <span data-i18n="pros_step_2" class="font-title text-title-md text-ink">2. Verify</span>
                                </li>
                                <li class="flex items-center gap-4 rounded-xl border border-primary/25 bg-primary/10 px-4 py-3.5">
                                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-saffron font-display text-label-md text-on-saffron">3</span>
                                    <span data-i18n="pros_step_3" class="font-title text-title-md text-ink">3. Get your first booking</span>
                                </li>
                            </ol>

                            <p data-i18n="pros_fee" class="mt-5 border-t border-border pt-4 font-body text-body-sm text-muted">Free to join. Kachei takes a small commission only when you get paid.</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- 6. Help (Harmonious light pairing: White FAQ + Soft Sage Support Card) -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="help" class="grid w-full grid-cols-1 items-stretch gap-panel-gap-sm md:gap-panel-gap lg:grid-cols-12">
                <!-- Left panel: Questions -->
                <div class="flex flex-col rounded-panel-sm border border-border bg-surface p-gutter-lg md:rounded-panel md:p-10 lg:col-span-7">
                    <h2 data-i18n="faq_title" class="mb-6 font-headline text-headline-md-mobile text-ink md:text-headline-md">Questions, answered</h2>

                    @php
                        $faqs = [
                            ['qKey' => 'faq_q1', 'q' => 'How much does it cost?', 'aKey' => 'faq_a1', 'a' => 'You see the price before you confirm. It depends on the service, time and area.', 'open' => true],
                            ['qKey' => 'faq_q2', 'q' => 'How do I book a service?', 'aKey' => 'faq_a2', 'a' => 'Search, pick a professional, choose a time and pay. No sign-in is needed until you book.', 'open' => false],
                            ['qKey' => 'faq_q3', 'q' => 'How does payment work?', 'aKey' => 'faq_a3', 'a' => 'You pay with bKash, Nagad or card. Kachei holds the money until you confirm the job is done.', 'open' => false],
                            ['qKey' => 'faq_q4', 'q' => 'Are professionals verified?', 'aKey' => 'faq_a4', 'a' => 'Yes. We check their NID and trade licence before they get the Verified badge.', 'open' => false],
                            ['qKey' => 'faq_q5', 'q' => 'Which areas do you cover?', 'aKey' => 'faq_a5', 'a' => 'Dhaka for now. We add more areas soon.', 'open' => false],
                            ['qKey' => 'faq_q6', 'q' => 'Can I cancel my booking?', 'aKey' => 'faq_a6', 'a' => 'Yes. You can cancel from your bookings page. Refund rules depend on how close it is to the job time.', 'open' => false],
                            ['qKey' => 'faq_q7', 'q' => "I'm a professional. How do I join?", 'aKey' => 'faq_a7', 'a' => 'Tap Join as a professional, sign up and verify once from your phone.', 'open' => false],
                        ];
                    @endphp

                    <div class="divide-y divide-border" data-faq-accordion>
                        @foreach ($faqs as $idx => $faq)
                            <div class="faq-item py-2" data-faq-item data-open="{{ $faq['open'] ? 'true' : 'false' }}">
                                <button
                                    type="button"
                                    data-faq-trigger
                                    aria-expanded="{{ $faq['open'] ? 'true' : 'false' }}"
                                    aria-controls="faq-panel-{{ $idx + 1 }}"
                                    class="group flex min-h-[48px] w-full cursor-pointer items-center justify-between gap-4 rounded-lg py-1 text-left font-title text-title-md text-ink transition-colors hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus"
                                >
                                    <span data-i18n="{{ $faq['qKey'] }}">{{ $faq['q'] }}</span>
                                    <span class="faq-icon relative inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-soft text-primary transition-colors group-hover:bg-primary/10" aria-hidden="true">
                                        <span class="faq-icon-h absolute h-0.5 w-3.5 rounded-full bg-current transition-transform duration-200"></span>
                                        <span class="faq-icon-v absolute h-3.5 w-0.5 rounded-full bg-current transition-all duration-200"></span>
                                    </span>
                                </button>
                                <div id="faq-panel-{{ $idx + 1 }}" data-faq-panel class="faq-panel">
                                    <div class="overflow-hidden">
                                        <p data-i18n="{{ $faq['aKey'] }}" class="pb-3 pt-1 font-body text-body-md text-body">{{ $faq['a'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Right panel: Matching Soft Sage Support Card -->
                <div class="flex flex-col justify-between rounded-panel-sm border border-border bg-soft p-gutter-lg md:rounded-panel md:p-10 lg:col-span-5">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span data-i18n="help_tag" class="inline-flex items-center rounded-lg border border-border bg-surface px-3 py-1.5 font-label text-label-sm text-primary">Real people, nearby</span>
                        <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-body">
                            <x-client-vendor.icon name="clock" class="h-4 w-4 text-primary" />
                            <span data-i18n="help_hours">Daily · 9:00 AM – 10:00 PM</span>
                        </span>
                    </div>

                    <div class="mt-8">
                        <h2 data-i18n="help_cta_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">Still need help?</h2>
                        <p data-i18n="help_cta_sub" class="mt-2.5 max-w-md font-body text-body-md text-body">Call or message us. We reply in Bangla and English.</p>

                        <div class="mt-8 flex flex-col gap-3">
                            <a href="tel:+8801700000000" class="inline-flex min-h-[48px] items-center justify-center gap-2.5 rounded-lg bg-primary px-6 py-3 font-label text-label-md text-on-primary shadow-xs transition-colors duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <x-client-vendor.icon name="phone" class="h-4 w-4" />
                                <span data-i18n="help_call">Call us · +880 1700-000000</span>
                            </a>
                            <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-[48px] items-center justify-center gap-2.5 rounded-lg border border-border bg-surface px-6 py-3 font-label text-label-md text-ink transition-colors duration-state-change hover:border-primary/40 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <x-client-vendor.icon name="message-circle" class="h-4 w-4 text-primary" />
                                <span data-i18n="help_whatsapp">WhatsApp us</span>
                            </a>
                        </div>

                        <div class="mt-6 flex items-center justify-between border-t border-border pt-5 font-body text-body-sm text-body">
                            <span data-i18n="help_email_label">Email support</span>
                            <a href="mailto:hello@kachei.com" class="font-label text-primary underline decoration-primary/30 underline-offset-4 hover:decoration-primary">hello@kachei.com</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- 7. Final CTA -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section class="cta-panel cta-architectural relative overflow-hidden rounded-panel-sm px-gutter-md py-14 text-center text-on-primary-dark md:rounded-panel md:px-gutter-xl md:py-20">
                <div class="hero-grid-pattern pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>

                <div class="relative mx-auto flex max-w-[820px] flex-col items-center">
                    <h2 data-i18n="cta_title" class="max-w-2xl text-balance font-headline text-headline-lg-mobile text-on-primary md:text-headline-lg">Find a trusted professional near you</h2>
                    <p data-i18n="cta_sub" class="mt-3 max-w-xl text-pretty font-body text-body-md text-white/80 md:text-body-lg">Compare verified pros in Dhaka, book in minutes, and pay safely only when the job is done.</p>

                    <div class="mt-8 flex w-full flex-col items-stretch justify-center gap-3 sm:w-auto sm:flex-row sm:items-center">
                        <a href="/search" class="group inline-flex min-h-[48px] items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-saffron px-7 py-3 font-label text-label-lg text-on-saffron shadow-sm transition-all duration-state-change hover:bg-saffron-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark active:scale-[0.98] active:bg-saffron-active sm:min-w-[220px]">
                            <span data-i18n="cta_find">Find a professional</span>
                            <x-client-vendor.icon name="arrow-right" class="h-4 w-4 transition-transform duration-state-change group-hover:translate-x-0.5" />
                        </a>
                        <a href="/register?role=professional" data-i18n="join_professional" class="inline-flex min-h-[48px] items-center justify-center whitespace-nowrap rounded-lg border border-white/30 bg-white/10 px-7 py-3 font-label text-label-lg text-on-primary transition-all duration-state-change hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mint-200 active:scale-[0.98] sm:min-w-[220px]">Join as a professional</a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- 8. Footer -->
    <footer class="mt-12 border-t border-border bg-canvas px-panel-gutter-sm py-12 md:px-panel-gutter">
        <div class="mx-auto max-w-[1200px]">
            <!-- Top row -->
            <div class="flex flex-col justify-between gap-gutter-xl border-b border-border pb-10 lg:flex-row lg:items-start">
                <div class="max-w-sm">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                        <x-brand.logo class="h-6 w-auto" sizes="6rem" />
                    </a>
                    <p data-i18n="footer_tagline" class="mt-3 font-body text-body-md text-body">Book a trusted professional near you.</p>
                    <div class="mt-4 flex flex-col gap-1">
                        <a href="tel:+8801700000000" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">+880 1700-000000</a>
                        <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" data-i18n="footer_whatsapp" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">WhatsApp: +880 1700-000000</a>
                        <a href="mailto:hello@kachei.com" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">hello@kachei.com</a>
                    </div>
                </div>

                <!-- Link columns -->
                <div class="grid grid-cols-2 gap-gutter-xl sm:grid-cols-3">
                    <div>
                        <h3 data-i18n="footer_customers" class="mb-3 font-label text-label-md text-ink">Customers</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="#services" data-i18n="nav_services" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Services</a></li>
                            <li><a href="#how-it-works" data-i18n="nav_how" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">How it works</a></li>
                            <li><a href="#help" data-i18n="nav_help" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Help</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 data-i18n="footer_professionals" class="mb-3 font-label text-label-md text-ink">Professionals</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="/register?role=professional" data-i18n="join_professional" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Join as a professional</a></li>
                            <li><a href="/login" data-i18n="nav_login" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Login</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 data-i18n="footer_company" class="mb-3 font-label text-label-md text-ink">Company</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="/about" data-i18n="footer_about" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">About us</a></li>
                            <li><a href="/contact" data-i18n="footer_contact" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom row -->
            <div class="flex flex-col justify-between gap-gutter-md pt-8 md:flex-row md:items-center">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <a href="/terms" data-i18n="footer_terms" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Terms</a>
                    <a href="/privacy" data-i18n="footer_privacy" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Privacy</a>
                    <a href="/refund-policy" data-i18n="footer_refund" class="inline-flex min-h-[44px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Refund and cancellation policy</a>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-3 py-1 font-label text-label-sm text-ink">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3L13 8L7 13L3 3Z" fill="#E2136E"></path></svg>
                        <span data-i18n="pay_bkash">bKash</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-3 py-1 font-label text-label-sm text-ink">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" fill="#F26522"></circle></svg>
                        <span data-i18n="pay_nagad">Nagad</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-lg border border-border bg-surface px-3 py-1 font-label text-label-sm text-ink">
                        <x-client-vendor.icon name="credit-card" class="h-3.5 w-3.5 text-primary" />
                        <span data-i18n="pay_card">Card</span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <button type="button" data-lang-toggle class="inline-flex min-h-[44px] min-w-[104px] cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-border bg-surface px-3 py-1 font-label text-label-sm text-body transition-all duration-state-change hover:border-primary/40 hover:text-primary active:scale-[0.98] md:min-h-[34px]">
                        <span data-lang-label>EN · বাংলা</span>
                    </button>
                    <span data-i18n="footer_copyright" class="font-body text-body-sm text-body">© 2026 Kachei</span>
                </div>
            </div>
        </div>
    </footer>
</x-client-vendor.layouts.app>
