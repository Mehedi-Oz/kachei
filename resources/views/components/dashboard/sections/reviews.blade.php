@props([
    'mode' => 'customer',
    'data' => [],
])

@php
    $isVendor = $mode === 'vendor';
    $average = $data['average'] ?? '4.9';
@endphp

<section data-dashboard-panel="reviews" data-subtitle="{{ __('Ratings and feedback from completed jobs.') }}" hidden class="flex flex-col gap-5 lg:gap-6">
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(280px,0.8fr)_minmax(0,1.4fr)] xl:gap-6">
        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
            <p class="font-label text-label-sm font-semibold text-primary">{{ $isVendor ? __('Your studio rating') : __('Your rating snapshot') }}</p>
            <div class="mt-3 flex items-end gap-3">
                <p class="font-display text-[56px] font-extrabold leading-none tracking-[-0.04em] text-ink">{{ $average }}</p>
                <div class="pb-1.5">
                    <div class="flex items-center gap-0.5" aria-label="{{ __(':rating out of 5 stars', ['rating' => $average]) }}">
                        @for ($i = 0; $i < 5; $i++)
                            <x-icon name="star" class="h-4 w-4 fill-saffron text-saffron" />
                        @endfor
                    </div>
                    <p class="mt-1 font-body text-[13px] leading-5 text-muted">{{ __($data['countLabel'] ?? '') }}</p>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-2.5">
                @foreach ($data['distribution'] ?? [] as $row)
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

            @if ($isVendor)
                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-border bg-soft p-4">
                    <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                        <x-icon name="trending-up" class="h-4 w-4" />
                    </span>
                    <p class="font-body text-[13px] leading-5 text-body">
                        <span class="font-semibold text-ink">{{ __('+0.3 this year') }}</span>
                        <span class="block">{{ __('Replying to reviews within a day lifts repeat bookings.') }}</span>
                    </p>
                </div>
            @else
                <button type="button" data-nav-target="bookings" class="mt-6 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                    <span>{{ __('Review a booking') }}</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </button>
            @endif
        </article>

        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="font-title text-title-lg text-ink">{{ __('Recent reviews') }}</h2>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ $isVendor ? __('What customers said after their visits.') : __('What you and your pros said after the job.') }}</p>
                </div>
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                    <x-icon name="star" class="h-[18px] w-[18px]" />
                </span>
            </div>

            <ul class="mt-4 flex flex-col divide-y divide-border">
                @foreach ($data['items'] ?? [] as $review)
                    <li class="py-4 first:pt-0 last:pb-0">
                        <div class="flex items-start gap-3">
                            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mint-100 font-label text-label-sm font-bold text-primary-dark" aria-hidden="true">{{ $review['initials'] }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                                    <div>
                                        <p class="font-label text-label-md font-semibold text-ink">{{ $review['name'] }}</p>
                                        <p class="mt-0.5 font-body text-[12px] leading-4 text-muted">{{ $review['service'] }} · {{ $review['date'] }}</p>
                                    </div>
                                    <div class="flex items-center gap-0.5" aria-label="{{ __(':rating out of 5 stars', ['rating' => $review['rating']]) }}">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <x-icon name="star" class="h-3.5 w-3.5 {{ $i <= $review['rating'] ? 'fill-saffron text-saffron' : 'text-border' }}" />
                                        @endfor
                                    </div>
                                </div>
                                <p class="mt-2 font-body text-body-sm text-body text-pretty">“{{ $review['quote'] }}”</p>
                                @if ($isVendor)
                                    <button type="button" class="mt-2.5 inline-flex min-h-9 items-center gap-1.5 rounded-full border border-border bg-surface px-3.5 py-1.5 font-label text-label-sm font-semibold text-primary transition hover:border-primary/30 hover:bg-mint-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                                        <x-icon name="message-circle" class="h-3.5 w-3.5" />
                                        <span>{{ __('Reply') }}</span>
                                    </button>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </article>
    </div>
</section>
