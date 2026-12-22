<x-client-vendor.layouts.app
    title="Book a trusted professional near you"
    description="Book a trusted professional near you. Find verified electricians, plumbers, tutors and more in Dhaka."
    body="bg-canvas text-ink font-body min-h-[1024px] antialiased"
    page="landing"
>
    @push('head')
        <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
    @endpush

    <!-- 1. Top bar -->
    <header class="landing-header sticky top-0 z-50 h-nav-h-sm md:h-nav-h border-b border-border">
        <div class="mx-auto h-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <div class="mx-auto flex h-full max-w-[1200px] items-center justify-between gap-gutter-md">
                <!-- Logo -->
                <a href="{{ url('/') }}" class="inline-flex min-h-[48px] items-center gap-2.5 rounded-control pr-2 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" aria-label="Kachei home">
                    <x-brand.logo class="h-5 w-auto md:h-6" sizes="(min-width: 768px) 6rem, 5rem" />
                </a>

                <!-- Desktop Nav -->
                <nav aria-label="Primary navigation" class="hidden items-center gap-gutter-lg md:flex">
                    <a href="#services" data-nav-link="services" data-i18n="nav_services" class="border-b-2 border-transparent py-2 font-label text-label-md text-body transition-colors duration-state-change hover:text-primary">Services</a>
                    <a href="#how-it-works" data-nav-link="how-it-works" data-i18n="nav_how" class="border-b-2 border-transparent py-2 font-label text-label-md text-body transition-colors duration-state-change hover:text-primary">How it works</a>
                    <a href="#professionals" data-nav-link="professionals" data-i18n="nav_professionals" class="border-b-2 border-transparent py-2 font-label text-label-md text-body transition-colors duration-state-change hover:text-primary">For professionals</a>
                    <a href="#help" data-nav-link="help" data-i18n="nav_help" class="border-b-2 border-transparent py-2 font-label text-label-md text-body transition-colors duration-state-change hover:text-primary">Help</a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-gutter-sm md:gap-gutter-md">
                    <button type="button" id="lang-toggle-top" data-lang-toggle data-i18n-aria-label="lang_toggle_label" aria-label="Switch language between Bangla and English" class="inline-flex min-h-[48px] items-center justify-center rounded-control px-3 font-label text-label-md text-body transition-colors duration-state-change hover:bg-mint-50 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                        <span data-lang-label>বাংলা / EN</span>
                    </button>

                    <a href="/login" data-i18n="nav_login" class="hidden min-h-[48px] items-center justify-center rounded-control px-3 font-label text-label-md text-primary hover:text-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus md:inline-flex">Login</a>

                    <a href="/register" class="inline-flex min-h-[48px] items-center justify-center rounded-control bg-primary px-gutter-md font-label text-label-lg text-on-primary transition-transform duration-tap-press ease-tap-press hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas active:scale-[0.98] md:px-gutter-lg">
                        <span data-i18n="nav_register">Register</span>
                    </a>

                    <!-- Mobile menu button -->
                    <button type="button" id="mobile-menu-btn" aria-label="Open menu" aria-expanded="false" aria-controls="mobile-menu" class="inline-flex h-12 w-12 items-center justify-center rounded-control text-ink hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus md:hidden">
                        <x-client-vendor.icon name="menu" class="h-6 w-6" />
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Drawer -->
        <div id="mobile-menu" hidden class="border-b border-border bg-canvas px-panel-gutter-sm py-gutter-md md:hidden">
            <nav aria-label="Mobile navigation" class="flex flex-col gap-1">
                <a href="#services" data-i18n="nav_services" class="flex min-h-[48px] items-center rounded-control px-3 font-label text-label-lg text-body hover:bg-mint-50 hover:text-primary">Services</a>
                <a href="#how-it-works" data-i18n="nav_how" class="flex min-h-[48px] items-center rounded-control px-3 font-label text-label-lg text-body hover:bg-mint-50 hover:text-primary">How it works</a>
                <a href="#professionals" data-i18n="nav_professionals" class="flex min-h-[48px] items-center rounded-control px-3 font-label text-label-lg text-body hover:bg-mint-50 hover:text-primary">For professionals</a>
                <a href="#help" data-i18n="nav_help" class="flex min-h-[48px] items-center rounded-control px-3 font-label text-label-lg text-body hover:bg-mint-50 hover:text-primary">Help</a>
                <a href="/login" data-i18n="nav_login" class="flex min-h-[48px] items-center rounded-control px-3 font-label text-label-lg text-primary hover:bg-mint-50">Login</a>
            </nav>
        </div>
    </header>

    <main id="main" class="flex flex-col gap-panel-gap-sm pt-2 md:gap-panel-gap">
        <!-- 2. Hero -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section class="hero-panel hero-gradient hero-animate rounded-t-panel-sm rounded-b-none px-gutter-md pb-6 pt-10 text-center md:rounded-t-panel md:px-gutter-xl md:pb-8 md:pt-16">
                <div class="mx-auto flex max-w-[1200px] flex-col items-center">
                    <h1 data-i18n="hero_headline" class="max-w-3xl text-balance font-display text-display-lg-mobile text-on-primary md:text-display-lg">Book a trusted professional near you</h1>

                    <p data-i18n="hero_sub" class="mt-gutter-md max-w-2xl text-pretty font-body text-body-md text-mint-100 md:text-body-lg">Find verified electricians, plumbers, tutors and more in Dhaka.</p>

                    <!-- Search bar -->
                    <div class="relative mt-gutter-xl w-full max-w-[920px]">
                        <form id="hero-search-form" role="search" action="/search" class="rounded-card bg-surface p-gutter-sm text-left shadow-[0_1px_3px_rgba(15,23,42,0.12)]">
                            <div class="flex flex-col gap-gutter-sm md:flex-row md:items-center md:gap-0">
                                <!-- Service field -->
                                <div class="relative flex items-center gap-2.5 px-3 py-2.5 md:w-[38%] md:border-r md:border-border">
                                    <x-client-vendor.icon name="search" class="h-5 w-5 shrink-0 text-muted" />
                                    <input id="hero-service-input" name="service" type="search" autocomplete="off" aria-label="What service do you need?" data-i18n-aria-label="search_service_label" placeholder="What service do you need?" data-i18n-placeholder="search_service_placeholder" class="w-full border-0 bg-transparent p-0 font-body text-body-md text-ink placeholder:text-muted focus:ring-0">
                                    <!-- Popular suggestions popover -->
                                    <div id="service-suggestions" hidden class="absolute left-0 top-full z-30 mt-3 w-full rounded-card border border-border bg-surface p-2 shadow-[0_4px_12px_rgba(15,23,42,0.1)]">
                                        <p data-i18n="search_popular" class="px-3 py-1.5 font-label text-label-sm text-muted">Popular in Dhaka</p>
                                        <div class="grid grid-cols-2 gap-1">
                                            <button type="button" data-pick-service="Electrician" data-i18n="suggest_electrician" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">Electrician</button>
                                            <button type="button" data-pick-service="Plumber" data-i18n="suggest_plumber" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">Plumber</button>
                                            <button type="button" data-pick-service="Tutor" data-i18n="suggest_tutor" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">Tutor</button>
                                            <button type="button" data-pick-service="AC repair" data-i18n="suggest_ac" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">AC repair</button>
                                            <button type="button" data-pick-service="Mechanic" data-i18n="suggest_mechanic" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">Mechanic</button>
                                            <button type="button" data-pick-service="Cleaner" data-i18n="suggest_cleaning" class="rounded-control px-3 py-2 text-left font-body text-body-sm text-ink hover:bg-mint-50 hover:text-primary">Home cleaning</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Location field -->
                                <div class="flex items-center gap-2 border-t border-border px-3 py-2 pt-3 md:w-[28%] md:border-r md:border-t-0 md:pt-2">
                                    <x-client-vendor.icon name="map-pin" class="h-5 w-5 shrink-0 text-muted" />
                                    <input id="hero-location-input" name="area" type="text" aria-label="Where in Dhaka?" data-i18n-aria-label="search_location_label" placeholder="Where in Dhaka? e.g. Mirpur" data-i18n-placeholder="search_location_placeholder" class="w-full border-0 bg-transparent p-0 font-body text-body-md text-ink placeholder:text-muted focus:ring-0">
                                    <button type="button" id="use-location-btn" title="Use my location" data-i18n-title="use_location" aria-label="Use my location" data-i18n-aria-label="use_location" class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-control text-primary hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                        <x-client-vendor.icon name="locate-fixed" class="h-4 w-4" />
                                    </button>
                                </div>

                                <!-- Filters & Search -->
                                <div class="flex flex-col items-stretch justify-end gap-gutter-sm sm:flex-row sm:items-center md:flex-1 md:pl-gutter-sm">
                                    <button type="button" id="filters-toggle-btn" aria-expanded="false" aria-controls="hero-filters-panel" class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-control border border-primary px-4 font-label text-label-md text-primary transition-colors duration-state-change hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                        <x-client-vendor.icon name="sliders-horizontal" class="h-4 w-4" />
                                        <span data-i18n="search_filters">Filters</span>
                                    </button>

                                    <button type="submit" class="inline-flex min-h-[48px] items-center justify-center rounded-control bg-saffron px-6 font-label text-label-lg text-on-saffron transition-transform duration-tap-press ease-tap-press hover:bg-saffron-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 active:scale-[0.98] active:bg-saffron-active">
                                        <span data-i18n="search_btn">Search</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Expandable Filters panel -->
                            <div id="hero-filters-panel" hidden class="mt-gutter-sm rounded-control border-t border-border bg-bg p-gutter-md pt-gutter-md">
                                <div class="grid grid-cols-1 gap-gutter-lg text-left md:grid-cols-3">
                                    <!-- When -->
                                    <div>
                                        <p data-i18n="filter_when" class="mb-2 font-label text-label-md text-ink">When</p>
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" data-filter-group="when" aria-pressed="true" data-i18n="filter_when_today" class="min-h-[40px] rounded-full bg-primary px-3 font-label text-label-sm text-on-primary">Today</button>
                                            <button type="button" data-filter-group="when" aria-pressed="false" data-i18n="filter_when_tomorrow" class="min-h-[40px] rounded-full border border-border-input bg-surface px-3 font-label text-label-sm text-ink hover:border-primary">Tomorrow</button>
                                            <button type="button" data-filter-group="when" aria-pressed="false" data-i18n="filter_when_pick_date" class="min-h-[40px] rounded-full border border-border-input bg-surface px-3 font-label text-label-sm text-ink hover:border-primary">Pick a date</button>
                                            <button type="button" data-filter-group="when" aria-pressed="false" data-i18n="filter_when_any" class="min-h-[40px] rounded-full border border-border-input bg-surface px-3 font-label text-label-sm text-ink hover:border-primary">Any time</button>
                                        </div>
                                    </div>

                                    <!-- Budget -->
                                    <div>
                                        <div class="mb-2 flex items-center justify-between">
                                            <label for="budget-range" data-i18n="filter_budget" class="font-label text-label-md text-ink">Budget (৳)</label>
                                            <span id="budget-display" class="font-label text-label-sm tabular-nums text-primary">৳100 – ৳600</span>
                                        </div>
                                        <input id="budget-range" type="range" min="100" max="1000" step="50" value="600" class="w-full cursor-pointer accent-primary">
                                        <div class="mt-2 flex items-center gap-2">
                                            <input type="number" id="budget-min" value="100" min="100" max="1000" aria-label="Minimum budget in taka" data-i18n-aria-label="filter_budget_min" class="w-24 rounded-control border-border-input bg-surface px-2.5 py-1.5 text-body-sm tabular-nums text-ink focus:border-primary focus:ring-focus">
                                            <span data-i18n="filter_to" class="text-body-sm text-muted">to</span>
                                            <input type="number" id="budget-max" value="600" min="100" max="1000" aria-label="Maximum budget in taka" data-i18n-aria-label="filter_budget_max" class="w-24 rounded-control border-border-input bg-surface px-2.5 py-1.5 text-body-sm tabular-nums text-ink focus:border-primary focus:ring-focus">
                                        </div>
                                    </div>

                                    <!-- Rating -->
                                    <div>
                                        <p data-i18n="filter_rating" class="mb-2 font-label text-label-md text-ink">Rating</p>
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" data-filter-group="rating" aria-pressed="true" data-i18n="filter_rating_any" class="min-h-[40px] rounded-full bg-primary px-3 font-label text-label-sm text-on-primary">Any</button>
                                            <button type="button" data-filter-group="rating" aria-pressed="false" data-i18n="filter_rating_3" class="min-h-[40px] rounded-full border border-border-input bg-surface px-3 font-label text-label-sm text-ink hover:border-primary">3 stars &amp; up</button>
                                            <button type="button" data-filter-group="rating" aria-pressed="false" data-i18n="filter_rating_4" class="min-h-[40px] rounded-full border border-border-input bg-surface px-3 font-label text-label-sm text-ink hover:border-primary">4 stars &amp; up</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                        <!-- Pro join text link -->
                        <p class="mt-3">
                            <a href="/register?role=professional" data-i18n="hero_pro_join" class="inline-flex min-h-[48px] items-center rounded-control px-2 font-body text-body-sm text-on-primary underline underline-offset-4 hover:text-mint-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mint-200">Are you a service professional? Join Kachei</a>
                        </p>
                    </div>
                </div>
            </section>

            <!-- Hero Photo Grid -->
            <div class="hero-photo-grid mt-2 grid w-full grid-cols-2 gap-2 text-left md:mt-3 md:gap-3 lg:auto-rows-[200px] lg:grid-cols-4">
                <!-- Customers trust cell -->
                <div class="relative order-1 col-span-2 min-h-[240px] overflow-hidden rounded-card bg-mint-100 lg:order-4 lg:col-span-1 lg:col-start-4 lg:row-span-2 lg:row-start-1 lg:min-h-0">
                    <img src="/assets/client-vendor/images/landing/hero-handshake-896.webp" srcset="/assets/client-vendor/images/landing/hero-handshake-480.webp 480w, /assets/client-vendor/images/landing/hero-handshake-896.webp 896w" sizes="(min-width: 1024px) 290px, 92vw" alt="Bangladeshi male homeowner shaking hands with a verified male handyman at a doorway" width="896" height="1200" fetchpriority="high" decoding="async" class="h-full w-full object-cover object-center">
                </div>

                <!-- Electricians -->
                <a href="/search?service=electrician" aria-label="Electricians" data-i18n-aria-label="photo_electricians" class="group relative order-2 block min-h-[180px] overflow-hidden rounded-card rounded-tl-none bg-mint-100 transition-shadow duration-state-change hover:ring-[3px] hover:ring-mint-200 focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas lg:order-1 lg:col-start-1 lg:row-span-2 lg:row-start-1">
                    <img src="/assets/client-vendor/images/landing/hero-electrician-896.webp" srcset="/assets/client-vendor/images/landing/hero-electrician-480.webp 480w, /assets/client-vendor/images/landing/hero-electrician-896.webp 896w" sizes="(min-width: 1024px) 290px, 45vw" alt="Bangladeshi male electrician testing a wall electrical panel with a multimeter" width="896" height="1200" decoding="async" class="h-full w-full object-cover object-center">
                </a>

                <!-- Plumbers -->
                <a href="/search?service=plumber" aria-label="Plumbers" data-i18n-aria-label="photo_plumbers" class="group relative order-3 block min-h-[180px] overflow-hidden rounded-card bg-mint-100 transition-shadow duration-state-change hover:ring-[3px] hover:ring-mint-200 focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas lg:order-2 lg:col-span-2 lg:col-start-2 lg:row-start-1">
                    <img src="/assets/client-vendor/images/landing/hero-plumber-960.webp" srcset="/assets/client-vendor/images/landing/hero-plumber-480.webp 480w, /assets/client-vendor/images/landing/hero-plumber-960.webp 960w" sizes="(min-width: 1024px) 600px, 45vw" alt="Bangladeshi male plumber tightening pipe fittings under a bathroom sink" width="960" height="536" decoding="async" class="h-full w-full object-cover object-center">
                </a>

                <!-- Cleaners -->
                <a href="/search?service=cleaning" aria-label="Cleaners" data-i18n-aria-label="photo_cleaners" class="group relative hidden min-h-[180px] overflow-hidden rounded-card bg-mint-100 transition-shadow duration-state-change hover:ring-[3px] hover:ring-mint-200 focus-visible:outline-none focus-visible:ring-[3px] focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas lg:order-3 lg:col-span-2 lg:col-start-2 lg:row-start-2 lg:block">
                    <img src="/assets/client-vendor/images/landing/hero-cleaner-960.webp" srcset="/assets/client-vendor/images/landing/hero-cleaner-480.webp 480w, /assets/client-vendor/images/landing/hero-cleaner-960.webp 960w" sizes="(min-width: 1024px) 600px, 45vw" alt="Bangladeshi male cleaner wiping a living room coffee table in Dhaka" width="960" height="536" loading="lazy" decoding="async" class="h-full w-full object-cover object-center">
                </a>
            </div>
        </div>

        <!-- 3. Popular services -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="services" class="rounded-panel-sm bg-soft p-panel-pad-sm md:rounded-panel md:p-panel-pad">
                <div class="mx-auto max-w-[1200px]">
                    <div class="mb-gutter-xl flex flex-col justify-between gap-gutter-lg md:flex-row md:items-end">
                        <div>
                            <h2 data-i18n="services_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">Services you can book on Kachei</h2>
                            <p data-i18n="services_sub" class="mt-2 max-w-2xl font-body text-body-md text-body md:text-body-lg">Find a verified professional for your home, vehicle or lessons.</p>
                        </div>
                        <a href="/search" class="hidden min-h-[48px] shrink-0 items-center gap-3 rounded-control bg-primary py-2 pl-5 pr-2.5 font-label text-label-lg text-on-primary transition-colors duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft md:inline-flex">
                            <span data-i18n="services_view_all">See all services</span>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                                <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                            </span>
                        </a>
                    </div>

                    <!-- Uniform Service Grid -->
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:gap-4 lg:grid-cols-4">
                        <!-- 1. Home cleaning -->
                        <a href="/search?service=cleaning" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="sparkles" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_cleaning" class="mt-5 font-title text-title-md text-ink">Home cleaning</span>
                        </a>

                        <!-- 2. Electrical -->
                        <a href="/search?service=electrician" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="zap" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_electrical" class="mt-5 font-title text-title-md text-ink">Electrical</span>
                        </a>

                        <!-- 3. Plumbing -->
                        <a href="/search?service=plumber" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="droplets" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_plumbing" class="mt-5 font-title text-title-md text-ink">Plumbing</span>
                        </a>

                        <!-- 4. AC and appliance repair -->
                        <a href="/search?service=ac-repair" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="wind" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_ac" class="mt-5 font-title text-title-md text-ink">AC &amp; appliance</span>
                        </a>

                        <!-- 5. Tutoring -->
                        <a href="/search?service=tutor" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="graduation-cap" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_tutoring" class="mt-5 font-title text-title-md text-ink">Tutoring</span>
                        </a>

                        <!-- 6. Mechanic -->
                        <a href="/search?service=mechanic" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="wrench" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_mechanic" class="mt-5 font-title text-title-md text-ink">Mechanic</span>
                        </a>

                        <!-- 7. Painting -->
                        <a href="/search?service=painting" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="paint-roller" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_painting" class="mt-5 font-title text-title-md text-ink">Painting</span>
                        </a>

                        <!-- 8. Handyman -->
                        <a href="/search?service=handyman" class="group flex min-h-[120px] flex-col justify-between rounded-card border border-border bg-surface p-5 transition-[border-color,box-shadow,transform] duration-state-change hover:-translate-y-0.5 hover:border-primary/40 hover:shadow-[0_6px_20px_rgba(15,23,42,0.06)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-control bg-mint-50 text-primary transition-colors duration-state-change group-hover:bg-primary group-hover:text-on-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="hammer" class="h-5 w-5" />
                                </span>
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-muted transition-[color,transform] duration-state-change group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                                </span>
                            </div>
                            <span data-i18n="service_handyman" class="mt-5 font-title text-title-md text-ink">Handyman</span>
                        </a>
                    </div>
                    <a href="/search" class="mt-gutter-lg inline-flex min-h-[48px] w-full items-center justify-center gap-3 rounded-control bg-primary px-5 py-3 font-label text-label-lg text-on-primary hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus md:hidden">
                        <span data-i18n="services_view_all">See all services</span>
                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                            <x-client-vendor.icon name="arrow-right" class="h-4 w-4" />
                        </span>
                    </a>
                </div>
            </section>
        </div>

        <!-- 4. How it works -->
        <section id="how-it-works" class="py-section-pad-sm lg:py-section-pad">
            <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm lg:px-panel-gutter">
                <div class="mx-auto max-w-[1200px]">
                    <div class="flex flex-col items-center text-center">
                        <h2 data-i18n="how_title" class="text-balance font-headline text-headline-lg-mobile text-ink lg:text-headline-lg">How Kachei works</h2>
                        <p data-i18n="how_sub" class="mt-gutter-md inline-block rounded-control border border-mint-200 bg-mint-50 px-4 py-2.5 font-body text-body-md text-on-mint-50">Customers never pay for unfinished work. Professionals never chase cash.</p>

                        <!-- Audience Toggle -->
                        <div role="tablist" aria-label="How Kachei works audience" class="mt-gutter-lg inline-flex items-center gap-2">
                            <button type="button" role="tab" id="hiw-tab-customers" aria-controls="hiw-customers" aria-selected="true" data-hiw-tab="customers" data-i18n="how_tab_customers" class="min-h-[48px] rounded-control bg-primary px-5 font-label text-label-md text-on-primary transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">For customers</button>
                            <button type="button" role="tab" id="hiw-tab-professionals" aria-controls="hiw-professionals" aria-selected="false" data-hiw-tab="professionals" data-i18n="how_tab_professionals" class="min-h-[48px] rounded-control border border-border-input bg-surface px-5 font-label text-label-md text-ink transition-colors duration-state-change hover:border-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">For professionals</button>
                        </div>
                    </div>

                    <!-- Organic Trunk + Branches Flow -->
                    <div id="hiw-flow-container" class="relative mx-auto mt-12 max-w-[1040px] transition-opacity duration-state-change">
                        <div class="relative">
                            <!-- Thread gradients shared by every branch below -->
                            <svg class="pointer-events-none absolute h-0 w-0" aria-hidden="true" focusable="false">
                                <defs>
                                    <linearGradient id="hiw-branch-to-right" x1="0" y1="0" x2="1" y2="0">
                                        <stop offset="0" stop-color="#0F766E" stop-opacity="0.9"></stop>
                                        <stop offset="0.68" stop-color="#0F766E" stop-opacity="0.6"></stop>
                                        <stop offset="1" stop-color="#0F766E" stop-opacity="0"></stop>
                                    </linearGradient>
                                    <linearGradient id="hiw-branch-to-left" x1="1" y1="0" x2="0" y2="0">
                                        <stop offset="0" stop-color="#0F766E" stop-opacity="0.9"></stop>
                                        <stop offset="0.68" stop-color="#0F766E" stop-opacity="0.6"></stop>
                                        <stop offset="1" stop-color="#0F766E" stop-opacity="0"></stop>
                                    </linearGradient>
                                    <linearGradient id="hiw-trunk-fade" gradientUnits="userSpaceOnUse" x1="12" y1="0" x2="12" y2="1000">
                                        <stop offset="0" stop-color="#0F766E" stop-opacity="0"></stop>
                                        <stop offset="0.06" stop-color="#0D9488" stop-opacity="0.9"></stop>
                                        <stop offset="0.9" stop-color="#0F766E" stop-opacity="0.85"></stop>
                                        <stop offset="1" stop-color="#0F766E" stop-opacity="0.35"></stop>
                                    </linearGradient>
                                </defs>
                            </svg>

                            <!-- Mobile trunk: a slack thread down the left gutter -->
                            <svg class="flow-trunk-line pointer-events-none absolute left-[14px] top-0 h-[calc(100%-24px)] w-6 overflow-visible lg:hidden" viewBox="0 0 24 1000" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                <path class="flow-trunk-base" d="M12 0 L12 1000" pathLength="1" stroke="url(#hiw-trunk-fade)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                <path class="flow-thread-flow" pathLength="1" d="M12 0 L12 1000" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                            </svg>

                            <!-- Desktop trunk: a slack thread the cards hang from -->
                            <svg class="flow-trunk-line pointer-events-none absolute left-1/2 top-0 hidden h-[calc(100%-24px)] w-6 -translate-x-1/2 overflow-visible lg:block" viewBox="0 0 24 1000" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                <path class="flow-trunk-base" d="M12 0 C18 80, 6 160, 12 240 C18 320, 6 400, 12 480 C18 560, 6 640, 12 720 C18 800, 6 880, 12 960 C14 980, 11 990, 12 1000" pathLength="1" stroke="url(#hiw-trunk-fade)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                <path class="flow-thread-flow" pathLength="1" d="M12 0 C18 80, 6 160, 12 240 C18 320, 6 400, 12 480 C18 560, 6 640, 12 720 C18 800, 6 880, 12 960 C14 980, 11 990, 12 1000" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                            </svg>

                            <!-- Customers Panel -->
                            <ol id="hiw-customers" role="tabpanel" aria-labelledby="hiw-tab-customers" class="relative flex flex-col gap-10 pl-10 lg:gap-6 lg:pl-0">
                            <!-- Step 1 (Left) -->
                            <li class="relative lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:flex lg:justify-end lg:pr-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 -rotate-6 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">1</span>
                                                <h3 data-i18n="how_c1_title" class="font-title text-title-lg text-ink">Compare verified pros</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_c1_body" class="font-body text-body-md text-body">Filter by area, availability, price in ৳ and reviews.</p>
                                            </div>
                                        </article>
                                        <!-- Desktop cord: card bottom centre -> spine -->
                                        <svg class="flow-branch flow-cord-tr pointer-events-none absolute left-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M274 56 C271 18, 3 40, 0 0" pathLength="1" stroke="url(#hiw-branch-to-right)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M274 56 C271 18, 3 40, 0 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: spine -> card edge -->
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>

                            <!-- Step 2 (Right) -->
                            <li class="relative lg:-mt-8 lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:col-start-2 lg:pl-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 rotate-3 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">2</span>
                                                <h3 data-i18n="how_c2_title" class="font-title text-title-lg text-ink">Book and pay into escrow</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_c2_body" class="font-body text-body-md text-body">Pay with bKash, Nagad or card. Kachei holds the money until the job is done.</p>
                                                <div class="mt-3 flex flex-wrap items-center gap-2">
                                                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3L13 8L7 13L3 3Z" fill="#E2136E"></path></svg>
                                                        <span data-i18n="pay_bkash">bKash</span>
                                                    </span>
                                                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" fill="#F26522"></circle></svg>
                                                        <span data-i18n="pay_nagad">Nagad</span>
                                                    </span>
                                                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                                                        <x-client-vendor.icon name="credit-card" class="h-3.5 w-3.5 text-primary" />
                                                        <span data-i18n="pay_card">Card</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </article>
                                        <!-- Desktop cord: card bottom centre -> spine -->
                                        <svg class="flow-branch flow-cord-tl pointer-events-none absolute right-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M0 56 C3 18, 271 40, 274 0" pathLength="1" stroke="url(#hiw-branch-to-left)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M0 56 C3 18, 271 40, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>

                            <!-- Step 3 (Left) -->
                            <li class="relative lg:-mt-8 lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:flex lg:justify-end lg:pr-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 -rotate-3 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">3</span>
                                                <h3 data-i18n="how_c3_title" class="font-title text-title-lg text-ink">Confirm and review</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_c3_body" class="font-body text-body-md text-body">Approve the work. Payment is released and your review helps neighbours.</p>
                                            </div>
                                        </article>
                                        <svg class="flow-branch flow-cord-tr pointer-events-none absolute left-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M274 56 C271 18, 3 40, 0 0" pathLength="1" stroke="url(#hiw-branch-to-right)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M274 56 C271 18, 3 40, 0 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>
                        </ol>

                        <!-- Professionals Panel -->
                        <ol id="hiw-professionals" role="tabpanel" aria-labelledby="hiw-tab-professionals" hidden class="relative flex flex-col gap-8 pl-10 lg:gap-6 lg:pl-0">
                            <!-- Step 1 (Left) -->
                            <li class="relative lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:flex lg:justify-end lg:pr-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 -rotate-6 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">1</span>
                                                <h3 data-i18n="how_p1_title" class="font-title text-title-lg text-ink">Verify once from your phone</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_p1_body" class="font-body text-body-md text-body">Upload your NID and trade licence to get the Verified badge.</p>
                                            </div>
                                        </article>
                                        <svg class="flow-branch flow-cord-tr pointer-events-none absolute left-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M274 56 C271 18, 3 40, 0 0" pathLength="1" stroke="url(#hiw-branch-to-right)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M274 56 C271 18, 3 40, 0 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>

                            <!-- Step 2 (Right) -->
                            <li class="relative lg:-mt-8 lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:col-start-2 lg:pl-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 rotate-3 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">2</span>
                                                <h3 data-i18n="how_p2_title" class="font-title text-title-lg text-ink">Set your prices and hours</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_p2_body" class="font-body text-body-md text-body">Offer fixed packages, hourly rates or quotes. Take only the jobs you want.</p>
                                            </div>
                                        </article>
                                        <svg class="flow-branch flow-cord-tl pointer-events-none absolute right-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M0 56 C3 18, 271 40, 274 0" pathLength="1" stroke="url(#hiw-branch-to-left)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M0 56 C3 18, 271 40, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>

                            <!-- Step 3 (Left) -->
                            <li class="relative lg:-mt-8 lg:grid lg:grid-cols-2 lg:items-center">
                                <div class="relative lg:flex lg:justify-end lg:pr-16">
                                    <div class="relative w-full max-w-[420px]">
                                        <article class="flow-step-card w-full rounded-card border border-border bg-surface p-gutter-lg shadow-[0_1px_2px_rgba(15,23,42,0.05),0_2px_8px_rgba(15,23,42,0.06)]">
                                            <header class="mb-gutter-sm flex items-center gap-3">
                                                <span class="inline-flex h-9 w-9 shrink-0 -rotate-3 items-center justify-center rounded-full bg-mint-100 font-display text-label-md text-primary ring-1 ring-mint-200 ring-offset-2 ring-offset-surface">3</span>
                                                <h3 data-i18n="how_p3_title" class="font-title text-title-lg text-ink">Get paid, see every taka</h3>
                                            </header>
                                            <div>
                                                <p data-i18n="how_p3_body" class="font-body text-body-md text-body">Track earnings, commission and payouts in one ledger.</p>
                                            </div>
                                        </article>
                                        <svg class="flow-branch flow-cord-tr pointer-events-none absolute left-1/2 top-full hidden h-14 w-[calc(50%+64px)] overflow-visible lg:block" viewBox="0 0 274 56" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                            <path class="flow-branch-base" d="M274 56 C271 18, 3 40, 0 0" pathLength="1" stroke="url(#hiw-branch-to-right)" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                            <path class="flow-branch-flow" pathLength="1" d="M274 56 C271 18, 3 40, 0 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                        </svg>
                                    </div>
                                </div>
                                <!-- Mobile cord: string -> card bottom centre -->
                                <svg class="flow-branch flow-cord-m pointer-events-none absolute -bottom-9 -left-[14px] h-9 w-[calc(min(100%,420px)/2+14px)] overflow-visible lg:hidden" viewBox="0 0 274 36" preserveAspectRatio="none" fill="none" aria-hidden="true">
                                    <path class="flow-branch-base" d="M0 4 C150 4, 274 30, 274 0" pathLength="1" stroke="#0F766E" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                    <path class="flow-branch-flow" pathLength="1" d="M0 4 C150 4, 274 30, 274 0" stroke="#0D9488" stroke-width="2.5" stroke-linecap="round" vector-effect="non-scaling-stroke"></path>
                                </svg>
                            </li>
                        </ol>

                        <!-- Payoff anchor: the thread terminates in this seal -->
                        <div class="relative mt-6 flex h-12 items-center pl-0.5 lg:mt-28 lg:justify-center lg:pl-0">
                            <div class="relative flex h-12 w-12 items-center justify-center">
                                <span class="flow-halo absolute inset-0 rounded-full border border-saffron/40" aria-hidden="true"></span>
                                <span class="absolute inset-0 rounded-full bg-saffron-tint/50" aria-hidden="true"></span>
                                <span class="relative inline-flex h-8 w-8 items-center justify-center rounded-full bg-saffron-tint" aria-hidden="true">
                                    <span class="h-4 w-4 rounded-full bg-saffron" aria-hidden="true"></span>
                                </span>
                            </div>
                        </div>
                        </div>

                        <div class="mt-3 flex justify-center pl-0.5 text-center lg:pl-0">
                            <p id="hiw-payoff" class="font-title text-title-md text-ink">
                                <span data-payoff="customers" data-i18n="how_payoff_customers">You only pay for finished work</span>
                                <span data-payoff="professionals" data-i18n="how_payoff_professionals" hidden>Your payout is guaranteed</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. For professionals -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="professionals" class="rounded-panel-sm bg-warm p-panel-pad-sm md:rounded-panel md:p-panel-pad">
                <div class="pros-grid mx-auto grid max-w-[1200px] grid-cols-1 gap-gutter-md lg:auto-rows-[minmax(190px,auto)] lg:grid-cols-12">
                    <!-- 1. Headline -->
                    <div class="flex flex-col justify-center py-2 pr-gutter-md lg:col-span-5">
                        <h2 data-i18n="pros_title" class="text-balance font-headline text-headline-md-mobile text-ink md:text-headline-md">Grow your work with Kachei</h2>
                        <p data-i18n="pros_sub" class="mt-3 text-pretty font-body text-body-md text-body">Get more customers and get paid safely, from your phone.</p>
                        <div class="mt-gutter-lg">
                            <a href="/register?role=professional" data-i18n="join_professional" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-control bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-warm sm:w-auto">Join as a professional</a>
                        </div>
                    </div>

                    <!-- 2. More customers -->
                    <article class="relative flex flex-col justify-between gap-gutter-md overflow-hidden rounded-card bg-primary p-gutter-lg text-on-primary lg:col-span-7">
                        <div class="pointer-events-none absolute -bottom-10 -right-10 h-40 w-40 rounded-full bg-surface/10" aria-hidden="true"></div>
                        <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-surface/20 text-on-primary">
                            <x-client-vendor.icon name="users" class="h-7 w-7" />
                        </div>
                        <div class="relative max-w-md">
                            <h3 data-i18n="pros_more_title" class="font-headline text-headline-sm text-on-primary">More customers</h3>
                            <p data-i18n="pros_more_body" class="mt-1 font-body text-body-md text-on-primary">People near you search for your skill every day.</p>
                        </div>
                    </article>

                    <!-- 3. Verified badge -->
                    <article class="relative flex flex-col justify-between gap-gutter-md overflow-hidden rounded-card bg-mint-100 p-gutter-lg text-on-mint-100 lg:col-span-7">
                        <div class="pointer-events-none absolute -bottom-10 -right-10 h-40 w-40 rounded-full bg-mint-50/70" aria-hidden="true"></div>
                        <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-surface text-primary">
                            <x-client-vendor.icon name="shield-check" class="h-7 w-7" />
                        </div>
                        <div class="relative max-w-lg">
                            <h3 data-i18n="pros_verified_title" class="font-headline text-headline-sm text-ink">Verified badge</h3>
                            <p data-i18n="pros_verified_body" class="mt-1 font-body text-body-md text-body">Upload your NID and trade licence once. Customers trust you faster.</p>
                        </div>
                    </article>

                    <!-- 4. You choose -->
                    <article class="relative flex flex-col justify-between gap-gutter-md overflow-hidden rounded-card bg-saffron-tint p-gutter-lg text-ink lg:col-span-5">
                        <div class="pointer-events-none absolute -bottom-10 -right-10 h-36 w-36 rounded-full bg-surface/60" aria-hidden="true"></div>
                        <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-surface text-primary">
                            <x-client-vendor.icon name="sliders-horizontal" class="h-7 w-7" />
                        </div>
                        <div class="relative">
                            <h3 data-i18n="pros_choose_title" class="font-headline text-headline-sm text-ink">You choose</h3>
                            <p data-i18n="pros_choose_body" class="mt-1 font-body text-body-md text-body">Set your own prices and hours. Take only the jobs you want.</p>
                        </div>
                    </article>

                    <!-- 5. Safe payment -->
                    <article class="relative flex flex-col justify-between gap-gutter-md overflow-hidden rounded-card bg-primary-dark p-gutter-lg text-on-primary-dark lg:col-span-5">
                        <div class="pointer-events-none absolute -bottom-10 -right-10 h-36 w-36 rounded-full bg-primary/40" aria-hidden="true"></div>
                        <div class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-surface/20 text-on-primary">
                            <x-client-vendor.icon name="lock" class="h-7 w-7" />
                        </div>
                        <div class="relative">
                            <h3 data-i18n="pros_paid_title" class="font-headline text-headline-sm text-on-primary">Safe payment</h3>
                            <p data-i18n="pros_paid_body" class="mt-1 font-body text-body-md text-mint-100">The customer's money is held by Kachei before you travel. You get paid after the job.</p>
                        </div>
                    </article>

                    <!-- 6. Join in 3 steps -->
                    <article class="flex flex-col justify-between gap-gutter-md rounded-card border border-border-warm bg-surface p-gutter-lg lg:col-span-7">
                        <div class="flex items-center gap-4">
                            <span class="font-display text-display-lg-mobile font-extrabold text-primary md:text-[44px] md:leading-none">3</span>
                            <h3 data-i18n="pros_steps_title" class="font-headline text-headline-sm text-ink">Join in 3 steps</h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span data-i18n="pros_step_1" class="inline-flex items-center rounded-full border border-mint-200 bg-mint-50 px-3.5 py-1.5 font-label text-label-md text-on-mint-50">1. Sign up</span>
                            <span data-i18n="pros_step_2" class="inline-flex items-center rounded-full border border-mint-200 bg-mint-50 px-3.5 py-1.5 font-label text-label-md text-on-mint-50">2. Verify</span>
                            <span data-i18n="pros_step_3" class="inline-flex items-center rounded-full border border-mint-200 bg-mint-50 px-3.5 py-1.5 font-label text-label-md text-on-mint-50">3. Get your first booking</span>
                        </div>
                        <p data-i18n="pros_fee" class="font-body text-body-sm text-muted">Free to join. Kachei takes a small commission only when you get paid.</p>
                    </article>
                </div>
            </section>
        </div>

        <!-- 6. Help -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section id="help" class="grid w-full grid-cols-1 items-stretch gap-panel-gap-sm md:gap-panel-gap lg:grid-cols-2">
                <!-- Left panel: Questions -->
                <div class="flex min-h-[560px] flex-col rounded-panel-sm border border-mint-200 bg-mint-50 p-gutter-lg md:rounded-panel md:p-12">
                    <h2 class="mb-gutter-lg font-headline text-headline-lg-mobile text-ink md:text-headline-lg">Questions, answered</h2>

                    <div class="divide-y divide-mint-200">
                        <details name="faq-group" open class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q1">How much does it cost?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a1" class="font-body text-body-md text-body">You see the price before you confirm. It depends on the service, time and area.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q2">How do I book a service?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a2" class="font-body text-body-md text-body">Search, pick a professional, choose a time and pay. No sign-in is needed until you book.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q3">How does payment work?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a3" class="font-body text-body-md text-body">You pay with bKash, Nagad or card. Kachei holds the money until you confirm the job is done.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q4">Are professionals verified?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a4" class="font-body text-body-md text-body">Yes. We check their NID and trade licence before they get the Verified badge.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q5">Which areas do you cover?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a5" class="font-body text-body-md text-body">Dhaka for now. We add more areas soon.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q6">Can I cancel my booking?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a6" class="font-body text-body-md text-body">Yes. You can cancel from your bookings page. Refund rules depend on how close it is to the job time.</p>
                            </div>
                        </details>

                        <details name="faq-group" class="group py-1.5">
                            <summary class="flex min-h-[48px] list-none items-center justify-between gap-4 rounded-control font-body text-body-md text-ink group-open:font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                <span data-i18n="faq_q7">I'm a professional. How do I join?</span>
                                <span class="shrink-0 text-primary" aria-hidden="true">
                                    <x-client-vendor.icon name="plus" class="h-5 w-5 group-open:hidden" />
                                    <x-client-vendor.icon name="minus" class="hidden h-5 w-5 group-open:block" />
                                </span>
                            </summary>
                            <div class="pb-3 pt-1">
                                <p data-i18n="faq_a7" class="font-body text-body-md text-body">Tap Join as a professional, sign up and verify once from your phone.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- Right panel: Still need help? -->
                <div class="help-warm-glow flex min-h-[560px] flex-col justify-between rounded-panel-sm p-gutter-lg md:rounded-panel md:p-12">
                    <div class="flex items-center justify-between gap-4">
                        <span data-i18n="help_tag" class="inline-flex items-center rounded-full bg-mint-100 px-3.5 py-1.5 font-label text-label-md text-on-mint-50">Real people, nearby</span>
                    </div>

                    <div class="mt-12">
                        <h2 data-i18n="help_cta_title" class="text-balance font-headline text-headline-lg-mobile text-ink md:text-headline-lg">Still need help?</h2>
                        <p data-i18n="help_cta_sub" class="mt-3 max-w-md font-body text-body-lg text-body">Call or message us. We reply in Bangla and English.</p>
                        <div class="mt-gutter-lg flex flex-col items-stretch gap-gutter-md sm:flex-row sm:items-center">
                            <a href="tel:+8801700000000" class="inline-flex min-h-[48px] items-center justify-center gap-2 rounded-control bg-primary px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-state-change hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-warm">
                                <x-client-vendor.icon name="phone" class="h-5 w-5" />
                                <span data-i18n="help_call">Call us · +880 1700-000000</span>
                            </a>
                            <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" data-i18n="help_whatsapp" class="inline-flex min-h-[48px] items-center justify-center rounded-control border border-primary bg-surface px-gutter-lg py-3 font-label text-label-lg text-primary transition-colors duration-state-change hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-warm">WhatsApp us</a>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <!-- 7. Final CTA -->
        <div class="mx-auto w-full max-w-[1360px] px-panel-gutter-sm md:px-panel-gutter">
            <section class="cta-panel rounded-panel-sm bg-primary-dark px-gutter-md py-14 text-center text-on-primary-dark md:rounded-panel md:px-gutter-xl md:py-20">
                <div class="mx-auto flex max-w-[1200px] flex-col items-center">
                    <h2 data-i18n="cta_title" class="max-w-2xl text-balance font-headline text-headline-lg-mobile text-on-primary md:text-headline-lg">Find a trusted professional near you</h2>
                    <div class="mt-gutter-xl flex w-full flex-col items-stretch justify-center gap-gutter-md sm:w-auto sm:flex-row sm:items-center">
                        <a href="/search" data-i18n="cta_find" class="inline-flex min-h-[48px] items-center justify-center rounded-control bg-saffron px-gutter-lg py-3 font-label text-label-lg text-on-saffron transition-colors duration-state-change hover:bg-saffron-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark active:bg-saffron-active">Find a professional</a>
                        <a href="/register?role=professional" data-i18n="join_professional" class="inline-flex min-h-[48px] items-center justify-center rounded-control border-2 border-surface px-gutter-lg py-3 font-label text-label-lg text-on-primary transition-colors duration-state-change hover:bg-surface/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mint-200">Join as a professional</a>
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
                        <a href="tel:+8801700000000" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">+880 1700-000000</a>
                        <a href="https://wa.me/8801700000000" target="_blank" rel="noopener noreferrer" data-i18n="footer_whatsapp" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">WhatsApp: +880 1700-000000</a>
                        <a href="mailto:hello@kachei.com" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1">hello@kachei.com</a>
                    </div>
                </div>

                <!-- Link columns -->
                <div class="grid grid-cols-2 gap-gutter-xl sm:grid-cols-3">
                    <div>
                        <h3 data-i18n="footer_customers" class="mb-3 font-label text-label-md text-ink">Customers</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="#services" data-i18n="nav_services" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Services</a></li>
                            <li><a href="#how-it-works" data-i18n="nav_how" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">How it works</a></li>
                            <li><a href="#help" data-i18n="nav_help" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Help</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 data-i18n="footer_professionals" class="mb-3 font-label text-label-md text-ink">Professionals</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="/register?role=professional" data-i18n="join_professional" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Join as a professional</a></li>
                            <li><a href="/login" data-i18n="nav_login" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Login</a></li>
                        </ul>
                    </div>
                    <div>
                        <h3 data-i18n="footer_company" class="mb-3 font-label text-label-md text-ink">Company</h3>
                        <ul class="flex flex-col gap-1">
                            <li><a href="/about" data-i18n="footer_about" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">About us</a></li>
                            <li><a href="/contact" data-i18n="footer_contact" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0 md:py-1.5">Contact</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Bottom row -->
            <div class="flex flex-col justify-between gap-gutter-md pt-8 md:flex-row md:items-center">
                <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
                    <a href="/terms" data-i18n="footer_terms" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Terms</a>
                    <a href="/privacy" data-i18n="footer_privacy" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Privacy</a>
                    <a href="/refund-policy" data-i18n="footer_refund" class="inline-flex min-h-[48px] items-center font-body text-body-sm text-body hover:text-primary md:min-h-0">Refund and cancellation policy</a>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M3 3L13 8L7 13L3 3Z" fill="#E2136E"></path></svg>
                        <span data-i18n="pay_bkash">bKash</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6" fill="#F26522"></circle></svg>
                        <span data-i18n="pay_nagad">Nagad</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 rounded-control border border-border bg-surface px-2.5 py-1 font-label text-label-sm text-ink">
                        <x-client-vendor.icon name="credit-card" class="h-3.5 w-3.5 text-primary" />
                        <span data-i18n="pay_card">Card</span>
                    </span>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <button type="button" data-lang-toggle class="inline-flex min-h-[48px] items-center rounded-control px-2 font-label text-label-sm text-body hover:text-primary md:min-h-0">
                        <span data-lang-label>বাংলা / EN</span>
                    </button>
                    <span data-i18n="footer_copyright" class="font-body text-body-sm text-body">© 2026 Kachei</span>
                </div>
            </div>
        </div>
    </footer>
</x-client-vendor.layouts.app>