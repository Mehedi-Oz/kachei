@props([
    'mode' => 'customer',
    'profile' => [],
    'badges' => ['bookings' => 0, 'messages' => 0],
    'canUseCustomer' => true,
    'canUseVendor' => false,
])

@php
    $isVendor = $mode === 'vendor';
@endphp

<x-dashboard.navbar
    :mode="$mode"
    :profile="$profile"
    :can-use-customer="$canUseCustomer"
    :can-use-vendor="$canUseVendor"
/>

<div class="mx-auto flex w-full max-w-[1360px] flex-col gap-5 px-4 pb-28 pt-5 md:px-6 lg:flex-row lg:items-start lg:gap-6 lg:pb-10 lg:pt-7">
    <x-dashboard.sidebar
        :mode="$mode"
        :badges="$badges"
        :email-verified="$profile['emailVerified'] ?? false"
    />

    <main class="flex min-w-0 flex-1 flex-col gap-5 lg:gap-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="inline-flex items-center gap-2 font-label text-label-sm font-semibold text-primary">
                    <span class="inline-flex h-1.5 w-1.5 rounded-full bg-saffron" aria-hidden="true"></span>
                    <span>{{ $isVendor ? __('Vendor studio') : __('Your home, handled') }}</span>
                </p>
                <h1 id="page-greeting" class="mt-2 font-display text-[30px] font-extrabold leading-[1.1] tracking-[-0.03em] text-ink sm:text-[36px]">{{ __('Welcome back, :name', ['name' => $profile['name'] ?? '']) }}</h1>
                <p id="section-subtitle" class="mt-2 max-w-2xl font-body text-[15px] leading-6 text-body">{{ __('A snapshot of your activity on Kachei.') }}</p>
            </div>

            @if ($isVendor)
                <button type="button" data-nav-target="account" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-saffron px-5 py-2.5 font-label text-label-md font-semibold text-on-saffron shadow-[0_10px_24px_-12px_rgba(245,158,11,0.75)] transition hover:bg-saffron-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas sm:self-auto">
                    <x-icon name="eye" class="h-4 w-4" />
                    <span>{{ __('View profile') }}</span>
                </button>
            @else
                <a href="{{ url('/') }}#services" class="inline-flex min-h-11 shrink-0 items-center justify-center gap-2 self-start rounded-full bg-saffron px-5 py-2.5 font-label text-label-md font-semibold text-on-saffron shadow-[0_10px_24px_-12px_rgba(245,158,11,0.75)] transition hover:bg-saffron-hover active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas sm:self-auto">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>{{ __('Book a service') }}</span>
                </a>
            @endif
        </div>

        {{ $slot }}
    </main>
</div>

<x-dashboard.mobile-nav :mode="$mode" />
