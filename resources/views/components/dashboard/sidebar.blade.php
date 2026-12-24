@props([
    'mode' => 'customer',
    'badges' => ['bookings' => 0, 'messages' => 0],
    'emailVerified' => false,
])

@php
    $isVendor = $mode === 'vendor';
@endphp

<aside class="hidden lg:sticky lg:top-[92px] lg:flex lg:w-[248px] lg:shrink-0 lg:flex-col lg:gap-4" aria-label="{{ __('Dashboard navigation') }}">
    <nav class="flex flex-col gap-1 rounded-panel-sm border border-border bg-surface p-3 shadow-sm">
        <p class="px-3 pb-2 pt-1 font-label text-label-sm font-semibold text-muted">{{ __('Menu') }}</p>
        <button type="button" data-nav-item="overview" aria-current="page" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="home" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Overview') }}</span>
        </button>
        <button type="button" data-nav-item="bookings" aria-current="false" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="calendar" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Bookings') }}</span>
            <span class="dashboard-nav-badge">{{ $badges['bookings'] ?? 0 }}</span>
        </button>
        <button type="button" data-nav-item="messages" aria-current="false" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="message-circle" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Messages') }}</span>
            <span class="dashboard-nav-badge">{{ $badges['messages'] ?? 0 }}</span>
        </button>
        <button type="button" data-nav-item="reviews" aria-current="false" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="star" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Reviews') }}</span>
        </button>
        <button type="button" data-nav-item="account" aria-current="false" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="user" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Account') }}</span>
        </button>
        <button type="button" data-nav-item="verification" aria-current="false" class="dashboard-nav-item">
            <span class="dashboard-nav-icon"><x-icon name="shield-check" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Verification') }}</span>
            @unless ($emailVerified)
                <span class="dashboard-nav-badge">!</span>
            @endunless
        </button>
    </nav>

    @if ($isVendor)
        <div class="rounded-panel-sm border border-border bg-soft p-5">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-saffron text-on-saffron shadow-sm" aria-hidden="true">
                <x-icon name="trending-up" class="h-5 w-5" />
            </span>
            <h2 class="mt-4 font-title text-title-lg text-ink">{{ __('Profile strength') }}</h2>
            <p class="mt-1.5 font-body text-body-sm text-body">{{ __('Add 2 portfolio photos to stand out in Dhanmondi search.') }}</p>
            <div class="mt-4">
                <div class="flex items-center justify-between gap-2 font-label text-label-sm font-semibold">
                    <span class="text-body">{{ __('80% complete') }}</span>
                    <span class="text-primary">4/5</span>
                </div>
                <span class="mt-1.5 block h-2 overflow-hidden rounded-full bg-surface">
                    <span class="block h-full w-[80%] rounded-full bg-primary"></span>
                </span>
            </div>
            <button type="button" data-nav-target="account" class="mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                <span>{{ __('Complete profile') }}</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </button>
        </div>
    @else
        <div class="rounded-panel-sm border border-border bg-soft p-5">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-saffron text-on-saffron shadow-sm" aria-hidden="true">
                <x-icon name="sparkles" class="h-5 w-5" />
            </span>
            <h2 class="mt-4 font-title text-title-lg text-ink">{{ __('Need a hand?') }}</h2>
            <p class="mt-1.5 font-body text-body-sm text-body">{{ __('Browse trusted pros near you or talk to our support team.') }}</p>
            <a href="{{ url('/') }}#services" class="mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-soft">
                <span>{{ __('Find a service') }}</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    @endif
</aside>
