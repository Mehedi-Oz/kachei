@props(['mode' => 'customer'])

<nav class="fixed inset-x-0 bottom-0 z-40 px-3 pb-[max(0.75rem,env(safe-area-inset-bottom))] lg:hidden" aria-label="{{ __('Mobile navigation') }}">
    <div class="mx-auto flex max-w-md items-center justify-between gap-0.5 rounded-full border border-border bg-surface p-1.5 shadow-[0_18px_44px_-16px_rgba(15,23,42,0.28)]">
        <button type="button" data-mob-item="overview" aria-current="page" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="home" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Overview') }}</span>
        </button>
        <button type="button" data-mob-item="bookings" aria-current="false" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="calendar" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Bookings') }}</span>
        </button>
        <button type="button" data-mob-item="messages" aria-current="false" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="message-circle" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Messages') }}</span>
        </button>
        <button type="button" data-mob-item="reviews" aria-current="false" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="star" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Reviews') }}</span>
        </button>
        <button type="button" data-mob-item="account" aria-current="false" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="user" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Account') }}</span>
        </button>
        <button type="button" data-mob-item="verification" aria-current="false" class="dashboard-tab">
            <span class="dashboard-tab-icon"><x-icon name="shield-check" class="h-[18px] w-[18px]" /></span>
            <span>{{ __('Verification') }}</span>
        </button>
    </div>
</nav>
