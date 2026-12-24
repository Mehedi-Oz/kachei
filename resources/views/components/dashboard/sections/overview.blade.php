@props([
    'mode' => 'customer',
    'data' => [],
    'emailVerified' => true,
])

@php
    $isVendor = $mode === 'vendor';
    $hero = $data['hero'] ?? [];
    $stats = $data['stats'] ?? [];
@endphp

<section data-dashboard-panel="overview" data-subtitle="{{ __('A snapshot of your activity on Kachei.') }}" class="flex flex-col gap-5 lg:gap-6">
    <article class="hero-gradient relative overflow-hidden rounded-panel-sm p-5 text-white shadow-[0_24px_50px_-28px_rgba(7,42,39,0.6)] sm:p-7 lg:rounded-panel lg:p-8">
        <div class="hero-grid-pattern pointer-events-none absolute inset-0" aria-hidden="true"></div>

        @if ($isVendor)
            <div class="relative grid gap-6 lg:grid-cols-[minmax(0,1.1fr)_minmax(300px,1fr)] lg:items-end">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 font-label text-label-sm font-semibold text-white/90">
                            <x-icon name="calendar-check" class="h-3.5 w-3.5 text-saffron" />
                            <span>{{ __('Today’s schedule') }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-saffron px-3 py-1 font-label text-label-sm font-semibold text-on-saffron">
                            <span>{{ __(':count visits', ['count' => count($hero['appointments'] ?? [])]) }}</span>
                        </span>
                    </div>

                    <h2 class="mt-5 max-w-lg text-balance font-display text-[28px] font-extrabold leading-[1.15] tracking-[-0.025em] sm:text-[34px]">{{ __(':count appointments on today’s calendar', ['count' => count($hero['appointments'] ?? [])]) }}</h2>
                    <p class="mt-3 max-w-lg font-body text-[15px] leading-6 text-white/75">
                        <span class="font-semibold text-saffron">{{ __('Next up') }}</span>:
                        {{ $hero['nextService'] ?? '' }} with {{ $hero['nextName'] ?? '' }} at {{ $hero['nextTime'] ?? '' }}.
                    </p>

                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <button type="button" data-nav-target="bookings" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-surface px-5 py-2.5 font-label text-label-md font-semibold text-primary-dark transition hover:bg-mint-50 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark">
                            <span>{{ __('Open bookings') }}</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                        <button type="button" data-nav-target="messages" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-white/20 bg-white/[0.07] px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                            <x-icon name="message-circle" class="h-4 w-4" />
                            <span>{{ __('Message customer') }}</span>
                        </button>
                    </div>
                </div>

                <div class="rounded-[20px] border border-white/12 bg-white/[0.08] p-4 backdrop-blur-sm lg:p-5">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-label text-label-sm font-semibold text-white/65">{{ __('Today’s appointments') }}</p>
                        <span class="font-label text-label-sm font-semibold text-white/50">{{ $hero['date'] ?? '' }}</span>
                    </div>
                    <ul class="mt-3 flex flex-col divide-y divide-white/10">
                        @foreach ($hero['appointments'] ?? [] as $appointment)
                            <li class="flex items-start gap-3 py-3 first:pt-1 last:pb-1">
                                <span class="w-[68px] shrink-0 font-label text-label-sm font-semibold text-saffron">{{ $appointment['time'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-label text-label-md font-semibold text-white">{{ $appointment['name'] }}</p>
                                    <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-white/65">{{ $appointment['service'] }}</p>
                                </div>
                                <span class="mt-0.5 inline-flex shrink-0 items-center gap-1.5 font-label text-[11px] font-semibold {{ $appointment['pending'] ? 'text-saffron' : 'text-white/70' }}">
                                    <span class="h-1.5 w-1.5 rounded-full {{ $appointment['pending'] ? 'bg-saffron' : 'bg-[#5EEAD4]' }}" aria-hidden="true"></span>
                                    <span>{{ __($appointment['status']) }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @else
            <div class="relative grid gap-6 lg:grid-cols-[minmax(0,1.35fr)_minmax(260px,1fr)] lg:items-end">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-white/15 bg-white/10 px-3 py-1 font-label text-label-sm font-semibold text-white/90">
                            <x-icon name="calendar-check" class="h-3.5 w-3.5 text-saffron" />
                            <span>{{ __('Next appointment') }}</span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-saffron px-3 py-1 font-label text-label-sm font-semibold text-on-saffron">
                            <span class="h-1.5 w-1.5 rounded-full bg-on-saffron" aria-hidden="true"></span>
                            <span>{{ __('Confirmed') }}</span>
                        </span>
                    </div>

                    <h2 class="mt-5 max-w-xl text-balance font-display text-[28px] font-extrabold leading-[1.15] tracking-[-0.025em] sm:text-[34px]">{{ $hero['service'] ?? '' }}</h2>
                    <p class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1 font-body text-[15px] text-white/75">
                        <span>{{ __('with :name', ['name' => $hero['provider'] ?? '']) }}</span>
                        <span class="inline-flex items-center gap-1 font-label text-label-sm font-semibold text-saffron">
                            <x-icon name="star" class="h-3.5 w-3.5 fill-current" />
                            {{ $hero['rating'] ?? '' }}
                        </span>
                        <span class="text-white/35" aria-hidden="true">•</span>
                        <span>{{ __('Verified pro') }}</span>
                    </p>

                    <dl class="mt-6 grid gap-3 sm:grid-cols-2">
                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/[0.07] p-3.5">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-saffron" aria-hidden="true">
                                <x-icon name="calendar" class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="font-label text-label-sm text-white/55">{{ __('When') }}</dt>
                                <dd class="mt-0.5 font-label text-label-md font-semibold text-white">{{ $hero['when'] ?? '' }}</dd>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 rounded-2xl border border-white/10 bg-white/[0.07] p-3.5">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-white/10 text-saffron" aria-hidden="true">
                                <x-icon name="map-pin" class="h-4 w-4" />
                            </span>
                            <div>
                                <dt class="font-label text-label-sm text-white/55">{{ __('Where') }}</dt>
                                <dd class="mt-0.5 font-label text-label-md font-semibold text-white">{{ $hero['where'] ?? '' }}</dd>
                            </div>
                        </div>
                    </dl>

                    <div class="mt-6 flex flex-wrap items-center gap-2.5">
                        <button type="button" data-nav-target="bookings" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-surface px-5 py-2.5 font-label text-label-md font-semibold text-primary-dark transition hover:bg-mint-50 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron focus-visible:ring-offset-2 focus-visible:ring-offset-primary-dark">
                            <span>{{ __('View booking') }}</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                        <button type="button" data-nav-target="messages" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full border border-white/20 bg-white/[0.07] px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron">
                            <x-icon name="message-circle" class="h-4 w-4" />
                            <span>{{ __('Message pro') }}</span>
                        </button>
                    </div>
                </div>

                <div class="rounded-[20px] border border-white/12 bg-white/[0.08] p-4 backdrop-blur-sm lg:p-5">
                    <div class="flex items-center justify-between gap-3">
                        <p class="font-label text-label-sm font-semibold text-white/65">{{ __('Booking summary') }}</p>
                        <span class="font-label text-label-sm font-semibold text-white/50">{{ $hero['reference'] ?? '' }}</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <span class="font-body text-body-sm text-white/70">{{ __('Service') }}</span>
                        <span class="font-label text-label-md font-semibold text-white">{{ $hero['summaryService'] ?? '' }}</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-3 border-b border-white/10 pb-3">
                        <span class="font-body text-body-sm text-white/70">{{ __('Duration') }}</span>
                        <span class="font-label text-label-md font-semibold text-white">{{ $hero['duration'] ?? '' }}</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-3">
                        <span class="font-body text-body-sm text-white/70">{{ __('Total') }}</span>
                        <span class="font-display text-[22px] font-extrabold leading-none text-white">{{ $hero['total'] ?? '' }}</span>
                    </div>
                    <p class="mt-2.5 flex items-center gap-1.5 font-body text-[12px] leading-5 text-white/60">
                        <x-icon name="shield-check" class="h-3.5 w-3.5 shrink-0 text-saffron" />
                        <span>{{ __('Pay securely after the service') }}</span>
                    </p>
                </div>
            </div>
        @endif
    </article>

    @unless ($emailVerified)
        <x-verify-banner :audience="$isVendor ? 'vendor' : 'client'" />
    @endunless

    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4 xl:gap-4">
        @foreach ($stats as $stat)
            <article class="flex flex-col gap-4 rounded-panel-sm border border-border bg-surface p-4 shadow-sm sm:p-5">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl {{ $stat['iconClass'] }}" aria-hidden="true">
                    <x-icon :name="$stat['icon']" class="h-[18px] w-[18px]" />
                </span>
                <div>
                    <p class="font-display {{ $isVendor ? 'text-[26px] sm:text-[28px]' : 'text-[28px]' }} font-extrabold leading-none tracking-[-0.02em] text-ink">{{ $stat['value'] }}</p>
                    <p class="mt-2 font-label text-label-md font-semibold text-ink">{{ __($stat['label']) }}</p>
                    <p class="mt-0.5 font-body text-[13px] leading-5 text-muted">{{ __($stat['note']) }}</p>
                </div>
            </article>
        @endforeach
    </div>

    @if ($isVendor)
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.15fr)_minmax(320px,1fr)] xl:items-start xl:gap-6">
            <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="font-title text-title-lg text-ink">{{ __('Pending requests') }}</h3>
                        <p class="mt-1 font-body text-body-sm text-muted">{{ __('Respond quickly to keep your calendar full') }}</p>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]">{{ __(':count waiting', ['count' => count($data['pendingRequests'] ?? [])]) }}</span>
                </div>

                <ul class="mt-4 flex flex-col gap-3">
                    @foreach ($data['pendingRequests'] ?? [] as $request)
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
                                    <button type="button" class="inline-flex min-h-9 items-center justify-center rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-body transition hover:border-error/30 hover:text-error focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">{{ __('Decline') }}</button>
                                    <button type="button" class="inline-flex min-h-9 items-center justify-center gap-1.5 rounded-full bg-primary px-3.5 py-1.5 font-label text-label-sm font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">{{ __('Accept') }}</button>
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
                        <span class="font-semibold text-ink">{{ __('92% response rate') }}</span>
                        <span class="block">{{ __('Replying within 2 hours keeps your profile at the top of local search.') }}</span>
                    </p>
                </div>
            </article>

            <div class="flex flex-col gap-5 xl:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-lg text-ink">{{ __('Earnings snapshot') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('This week at a glance') }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-mint-50 text-primary" aria-hidden="true">
                            <x-icon name="wallet" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <div class="mt-4 flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="font-body text-[13px] leading-5 text-muted">{{ __('This week') }}</p>
                            <p class="mt-1 font-display text-[34px] font-extrabold leading-none tracking-[-0.03em] text-ink">৳18,500</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-mint-50 px-2.5 py-1 font-label text-label-sm font-semibold text-success">
                            <x-icon name="trending-up" class="h-3.5 w-3.5" />
                            +18%
                        </span>
                    </div>

                    <div class="mt-5">
                        <div class="flex h-24 items-end gap-2" aria-hidden="true">
                            @foreach ($data['earningsBars'] ?? [] as $bar)
                                <div class="flex h-full flex-1 flex-col justify-end gap-1.5">
                                    <span class="block w-full rounded-t-lg {{ ! empty($bar['highlight']) ? 'bg-primary' : 'bg-mint-200' }}" style="height: {{ $bar['height'] }}%"></span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-2 flex gap-2">
                            @foreach ($data['earningsBars'] ?? [] as $bar)
                                <span class="flex-1 text-center font-label text-[10px] font-semibold text-muted">{{ $bar['label'] }}</span>
                            @endforeach
                        </div>
                    </div>

                    <dl class="mt-4 flex flex-col gap-2.5 border-t border-border pt-4">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="font-body text-body-sm text-body">{{ __('Pending payout') }}</dt>
                            <dd class="font-label text-label-md font-semibold text-ink">৳5,500</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="font-body text-body-sm text-body">{{ __('Next payout') }}</dt>
                            <dd class="font-label text-label-md font-semibold text-ink">{{ __($data['nextPayout'] ?? 'Sunday, 28 Dec') }}</dd>
                        </div>
                    </dl>
                </article>

                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-lg text-ink">{{ __('Rating trend') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('Last 5 months') }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1 rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                            <x-icon name="star" class="h-3.5 w-3.5 fill-saffron text-saffron" />
                            {{ $data['average'] ?? '4.9' }}
                        </span>
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <p class="font-display text-[38px] font-extrabold leading-none tracking-[-0.03em] text-ink">{{ $data['average'] ?? '4.9' }}</p>
                        <div>
                            <div class="flex items-center gap-0.5" aria-label="{{ __(':rating out of 5 stars', ['rating' => $data['average'] ?? '4.9']) }}">
                                @for ($i = 0; $i < 5; $i++)
                                    <x-icon name="star" class="h-4 w-4 fill-saffron text-saffron" />
                                @endfor
                            </div>
                            <p class="mt-1 font-body text-[13px] leading-5 text-muted">{{ __($data['countLabel'] ?? 'Based on 48 reviews') }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="flex h-20 items-end gap-2.5" aria-hidden="true">
                            @foreach ($data['ratingBars'] ?? [] as $bar)
                                <div class="flex h-full flex-1 flex-col justify-end">
                                    <span class="block w-full rounded-t-lg {{ ! empty($bar['highlight']) ? 'bg-saffron' : 'bg-saffron-tint' }}" style="height: {{ $bar['height'] }}%"></span>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-2 flex gap-2.5">
                            @foreach ($data['ratingBars'] ?? [] as $bar)
                                <span class="flex-1 text-center font-label text-[10px] font-semibold text-muted">{{ $bar['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </article>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1.5fr)_minmax(300px,1fr)] xl:gap-6">
            <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h3 class="font-title text-title-lg text-ink">{{ __('Active bookings') }}</h3>
                        <p class="mt-1 font-body text-body-sm text-muted">{{ __('Your next visits at a glance') }}</p>
                    </div>
                    <button type="button" data-nav-target="bookings" class="inline-flex min-h-10 shrink-0 items-center gap-1.5 rounded-full px-3.5 font-label text-label-sm font-semibold text-primary transition hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                        <span>{{ __('See all') }}</span>
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </button>
                </div>

                <ul class="mt-4 flex flex-col divide-y divide-border">
                    @foreach ($data['activeBookings'] ?? [] as $booking)
                        <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                            <div class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-soft py-2 text-center">
                                <span class="font-display text-[20px] font-extrabold leading-none text-ink">{{ $booking['day'] }}</span>
                                <span class="mt-1 font-label text-[11px] font-semibold text-muted">{{ $booking['month'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="font-label text-label-md font-semibold text-ink">{{ $booking['title'] }}</p>
                                <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $booking['meta'] }}</p>
                            </div>
                            <div class="flex items-center justify-between gap-3 sm:justify-end">
                                <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $booking['chip'] }}">{{ __($booking['status']) }}</span>
                                <span class="font-label text-label-md font-semibold text-ink">{{ $booking['price'] }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </article>

            <div class="flex flex-col gap-5 xl:gap-6">
                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-lg text-ink">{{ __('Quick rebook') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('Pros you have booked before') }}</p>
                        </div>
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-saffron-tint text-[#92400E]" aria-hidden="true">
                            <x-icon name="repeat" class="h-[18px] w-[18px]" />
                        </span>
                    </div>

                    <ul class="mt-4 flex flex-col gap-2.5">
                        @foreach ($data['quickRebook'] ?? [] as $item)
                            <li class="flex items-center gap-3 rounded-2xl border border-border bg-canvas/70 p-3">
                                <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-surface text-primary shadow-sm" aria-hidden="true">
                                    <x-icon :name="$item['icon']" class="h-5 w-5" />
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate font-label text-label-md font-semibold text-ink">{{ $item['service'] }}</p>
                                    <p class="mt-0.5 truncate font-body text-[13px] leading-5 text-muted">{{ $item['meta'] }}</p>
                                </div>
                                <a href="{{ url('/') }}#services" class="inline-flex min-h-9 shrink-0 items-center rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-primary transition hover:border-primary/30 hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                    <span>{{ __('Book again') }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </article>

                <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h3 class="font-title text-title-lg text-ink">{{ __('Unread messages') }}</h3>
                            <p class="mt-1 font-body text-body-sm text-muted">{{ __('Replies from your pros') }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full bg-saffron-tint px-2.5 py-1 font-label text-label-sm font-semibold text-[#92400E]">{{ __('3 new') }}</span>
                    </div>

                    <ul class="mt-4 flex flex-col divide-y divide-border">
                        @foreach ($data['unreadMessages'] ?? [] as $message)
                            <li class="flex items-start gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $message['initials'] }}</span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate font-label text-label-md font-semibold text-ink">{{ $message['name'] }}</p>
                                        <span class="shrink-0 font-body text-[12px] leading-4 text-muted">{{ $message['time'] }}</span>
                                    </div>
                                    <p class="mt-0.5 line-clamp-1 font-body text-[13px] leading-5 text-body">{{ $message['snippet'] }}</p>
                                </div>
                                <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-saffron" aria-hidden="true"></span>
                            </li>
                        @endforeach
                    </ul>

                    <button type="button" data-nav-target="messages" class="mt-4 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-full border border-border bg-surface px-4 py-2 font-label text-label-md font-semibold text-primary transition hover:border-primary/30 hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                        <span>{{ __('Open inbox') }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </article>
            </div>
        </div>
    @endif
</section>
