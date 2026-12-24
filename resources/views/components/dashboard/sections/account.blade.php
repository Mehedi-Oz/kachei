@props([
    'mode' => 'customer',
    'profile' => [],
    'data' => [],
    'emailVerified' => false,
])

@php
    $isVendor = $mode === 'vendor';
@endphp

<section data-dashboard-panel="account" data-subtitle="{{ __('Profile, contact details, and preferences.') }}" hidden class="flex flex-col gap-5 lg:gap-6">
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.2fr)_minmax(320px,1fr)] xl:gap-6">
        <div class="flex flex-col gap-5 xl:gap-6">
            <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-primary font-display text-[22px] font-extrabold text-white" aria-hidden="true">{{ $profile['initials'] ?? 'K' }}</span>
                    <div class="min-w-0 flex-1">
                        <h2 class="font-title text-title-lg text-ink">{{ $isVendor ? ($profile['businessName'] ?? '') : ($profile['name'] ?? '') }}</h2>
                        <p class="mt-0.5 font-body text-body-sm text-muted">{{ $isVendor ? __('Vendor studio · Dhanmondi, Dhaka') : __('Customer account · Dhanmondi, Dhaka') }}</p>
                    </div>
                    @if ($emailVerified)
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                            <x-icon name="shield-check" class="h-3.5 w-3.5" />
                            <span>{{ __('Verified') }}</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-saffron/30 bg-saffron-tint px-3 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                            <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                            <span>{{ __('Unverified') }}</span>
                        </span>
                    @endif
                </div>

                <h3 class="mt-6 font-title text-title-md text-ink">{{ $isVendor ? __('Business profile') : __('Profile details') }}</h3>
                <dl class="mt-3 grid gap-x-6 gap-y-4 border-t border-border pt-4 sm:grid-cols-2">
                    @if ($isVendor)
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Business name') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $profile['businessName'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Owner') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $profile['name'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Primary category') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ __($data['category'] ?? '') }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Service area') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ __($data['serviceArea'] ?? '') }}</dd>
                        </div>
                    @else
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Full name') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $profile['name'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Email address') }}</dt>
                            <dd class="mt-1 break-words font-label text-label-md font-semibold text-ink">{{ $profile['email'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Phone number') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $profile['phone'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Default area') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $data['area'] ?? '' }}</dd>
                        </div>
                    @endif
                    @if ($isVendor)
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Email address') }}</dt>
                            <dd class="mt-1 break-words font-label text-label-md font-semibold text-ink">{{ $profile['email'] ?? '' }}</dd>
                        </div>
                        <div>
                            <dt class="font-label text-label-sm text-muted">{{ __('Phone number') }}</dt>
                            <dd class="mt-1 font-label text-label-md font-semibold text-ink">{{ $profile['phone'] ?? '' }}</dd>
                        </div>
                    @endif
                </dl>
            </article>

            @unless ($isVendor)
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-md text-ink">{{ __('Notifications') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('Choose what is worth interrupting your day.') }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                            <x-icon name="bell" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="mt-4 flex flex-col gap-2.5">
                        @foreach ($data['notifications'] ?? [] as $pref)
                            <label class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border border-border bg-canvas/70 p-4">
                                <span class="min-w-0">
                                    <span class="block font-label text-label-md font-semibold text-ink">{{ __($pref['title']) }}</span>
                                    <span class="mt-0.5 block font-body text-[13px] leading-5 text-muted">{{ __($pref['body']) }}</span>
                                </span>
                                <input type="checkbox" class="peer sr-only" @checked($pref['checked'])>
                                <span class="relative h-6 w-11 shrink-0 rounded-full bg-border transition peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-focus peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-surface after:shadow-sm after:transition peer-checked:after:translate-x-5" aria-hidden="true"></span>
                            </label>
                        @endforeach
                    </div>
                </article>
            @endunless
        </div>

        <div class="flex flex-col gap-5 xl:gap-6">
            @if ($isVendor)
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-md text-ink">{{ __('Payout details') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('Where your earnings are sent.') }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mint-50 text-primary" aria-hidden="true">
                            <x-icon name="banknote" class="h-[18px] w-[18px]" />
                        </span>
                    </div>
                    <dl class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="font-body text-body-sm text-body">{{ __('Method') }}</dt>
                            <dd class="font-label text-label-md font-semibold text-ink">{{ $data['payoutMethod'] ?? '' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="font-body text-body-sm text-body">{{ __('Next payout') }}</dt>
                            <dd class="font-label text-label-md font-semibold text-ink">{{ __($data['nextPayout'] ?? '') }}</dd>
                        </div>
                    </dl>
                    <p class="mt-3 font-body text-[13px] leading-5 text-muted">{{ __('Payouts are sent weekly after completed jobs clear.') }}</p>
                </article>
            @else
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <h3 class="font-title text-title-md text-ink">{{ __('Account security') }}</h3>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ __('Signed in with email and password.') }}</p>
                    <div class="mt-4 flex items-center gap-3 rounded-2xl border border-border bg-canvas/70 p-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mint-50 text-primary" aria-hidden="true">
                            <x-icon name="lock" class="h-[18px] w-[18px]" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-label text-label-md font-semibold text-ink">{{ $profile['email'] ?? '' }}</p>
                            <p class="mt-0.5 font-body text-[13px] leading-5 text-muted">{{ __($data['securityNote'] ?? '') }}</p>
                        </div>
                    </div>
                </article>
            @endif

            <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                <h3 class="font-title text-title-md text-ink">{{ __('Sign out') }}</h3>
                <p class="mt-1 font-body text-body-sm text-muted">{{ __('Use this device’s secure session and sign back in anytime.') }}</p>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full border border-border bg-surface px-5 py-2.5 font-label text-label-md font-semibold text-error transition hover:border-error/30 hover:bg-[#FEF2F2] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                        <x-icon name="log-out" class="h-4 w-4" />
                        <span>{{ __('Log out') }}</span>
                    </button>
                </form>
            </article>
        </div>
    </div>
</section>
