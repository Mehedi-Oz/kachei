@props([
    'mode' => 'customer',
    'profile' => [],
    'canUseCustomer' => true,
    'canUseVendor' => false,
])

@php
    $isVendor = $mode === 'vendor';
@endphp

<header class="sticky top-0 z-50 px-3 pt-3 md:px-5 md:pt-4">
    <div class="mx-auto w-full max-w-[1360px]">
        <div class="dashboard-navbar flex min-h-[60px] items-center justify-between gap-2 rounded-[20px] px-3 lg:min-h-[68px] lg:gap-4 lg:rounded-full lg:pl-4 lg:pr-3">
            <div class="flex min-w-0 items-center gap-2 lg:gap-4">
                <a href="{{ url('/') }}" class="inline-flex min-h-[44px] shrink-0 items-center rounded-full pr-1 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron" aria-label="{{ __('Kachei home') }}">
                    <x-brand-logo tone="light" class="h-5 w-auto lg:h-[22px]" sizes="(min-width: 1024px) 6.5rem, 5rem" />
                </a>
                <span class="hidden h-6 w-px bg-white/15 xl:block" aria-hidden="true"></span>
                <span class="hidden items-center gap-1.5 font-label text-label-sm font-semibold text-white/60 xl:inline-flex">
                    @if ($isVendor)
                        <x-icon name="briefcase" class="h-3.5 w-3.5" />
                        <span>{{ __('Vendor') }}</span>
                    @else
                        <x-icon name="user" class="h-3.5 w-3.5" />
                        <span>{{ __('Customer') }}</span>
                    @endif
                </span>
            </div>

            <form role="search" action="{{ url('/search') }}" method="GET" class="relative hidden min-w-0 flex-1 md:block md:max-w-[400px]">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-white/55">
                    <x-icon name="search" class="h-4 w-4" />
                </span>
                <input type="search" name="q" aria-label="{{ __('Search services or bookings') }}" placeholder="{{ __('Search services or bookings...') }}" class="h-10 w-full rounded-full border border-white/15 bg-white/10 pl-10 pr-4 font-body text-body-sm text-white placeholder:text-white/50 transition focus:border-saffron/70 focus:bg-white/15 focus:outline-none focus:ring-2 focus:ring-saffron/40">
            </form>

            <div class="flex shrink-0 items-center gap-1.5 sm:gap-2">
                <button type="button" aria-label="{{ __('Notifications') }}" class="relative hidden h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/[0.06] text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron sm:inline-flex">
                    <x-icon name="bell" class="h-[18px] w-[18px]" />
                    <span class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full bg-saffron ring-2 ring-[#0B3B36]" aria-hidden="true"></span>
                </button>

                <div class="dashboard-lang inline-flex items-center rounded-full border border-white/15 bg-white/[0.07] p-0.5" role="group" aria-label="{{ __('Language switcher') }}">
                    <button type="button" data-lang-btn="en" aria-pressed="true" class="inline-flex h-8 min-w-9 cursor-pointer items-center justify-center rounded-full px-2.5 font-label text-label-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">EN</button>
                    <button type="button" data-lang-btn="bn" aria-pressed="false" class="inline-flex h-8 min-w-[54px] cursor-pointer items-center justify-center rounded-full px-2.5 font-label text-label-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">বাংলা</button>
                </div>

                <div class="relative">
                    <button type="button" id="account-menu-btn" aria-expanded="false" aria-haspopup="true" class="inline-flex min-h-[44px] items-center gap-1.5 rounded-full border border-white/15 bg-white/[0.07] p-1 pr-1.5 text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron lg:pr-2">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-saffron font-label text-label-sm font-bold text-on-saffron" aria-hidden="true">{{ $profile['initials'] ?? 'K' }}</span>
                        <x-icon name="chevron-down" class="dashboard-chevron hidden h-4 w-4 text-white/70 sm:block" />
                        <span class="sr-only">{{ __('Account menu') }}</span>
                    </button>

                    <div id="account-menu-dropdown" hidden role="menu" class="absolute right-0 z-50 mt-2 w-56 rounded-2xl border border-border bg-surface p-1.5 text-ink shadow-[0_18px_44px_-18px_rgba(15,23,42,0.3)]">
                        <button type="button" data-nav-target="account" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                <x-icon name="user" class="h-4 w-4" />
                            </span>
                            <span>{{ __('Profile') }}</span>
                        </button>
                        <button type="button" data-nav-target="account" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                <x-icon name="settings" class="h-4 w-4" />
                            </span>
                            <span>{{ __('Settings') }}</span>
                        </button>
                        <div class="my-1 border-t border-border"></div>
                        <button type="button" data-nav-target="verification" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                <x-icon name="shield-check" class="h-4 w-4" />
                            </span>
                            <span>{{ __('Verification') }}</span>
                            @unless ($profile['emailVerified'] ?? false)
                                <span class="ml-auto inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-saffron-tint px-1.5 font-label text-[11px] font-bold text-[#92400E]">!</span>
                            @endunless
                        </button>
                        @if ($isVendor && $canUseCustomer)
                            <div class="my-1 border-t border-border"></div>
                            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="repeat" class="h-4 w-4" />
                                </span>
                                <span>{{ __('Customer view') }}</span>
                                <x-icon name="arrow-up-right" class="ml-auto h-3.5 w-3.5 text-muted" />
                            </a>
                        @elseif (! $isVendor && $canUseVendor)
                            <div class="my-1 border-t border-border"></div>
                            <a href="{{ route('vendor.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 font-label text-label-md font-semibold text-ink transition hover:bg-soft focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-soft text-primary">
                                    <x-icon name="repeat" class="h-4 w-4" />
                                </span>
                                <span>{{ __('Vendor studio') }}</span>
                                <x-icon name="arrow-up-right" class="ml-auto h-3.5 w-3.5 text-muted" />
                            </a>
                        @endif
                        <div class="my-1 border-t border-border"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-left font-label text-label-md font-semibold text-error transition hover:bg-[#FEF2F2] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus" role="menuitem">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#FEF2F2] text-error">
                                    <x-icon name="log-out" class="h-4 w-4" />
                                </span>
                                <span>{{ __('Log out') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
