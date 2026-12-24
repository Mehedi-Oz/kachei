@props([
    'mode' => 'customer',
    'rows' => [],
])

@php
    $isVendor = $mode === 'vendor';
@endphp

<section data-dashboard-panel="bookings" data-subtitle="{{ __('Upcoming and past service requests.') }}" hidden class="flex flex-col gap-5 lg:gap-6">
    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-title text-title-lg text-ink">{{ $isVendor ? __('Booking inbox') : __('All bookings') }}</h2>
                <p class="mt-1 font-body text-body-sm text-muted">{{ $isVendor ? __('Appointments and requests in one place.') : __('Track upcoming visits and revisit past receipts.') }}</p>
            </div>
            <div class="inline-flex w-fit flex-wrap items-center rounded-full border border-border bg-soft p-1" role="group" aria-label="{{ __('Booking filters') }}">
                <button type="button" aria-pressed="true" class="min-h-9 rounded-full bg-surface px-4 py-1.5 font-label text-label-sm font-semibold text-ink shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">{{ __('Upcoming') }}</button>
                <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">{{ __('Completed') }}</button>
                <button type="button" aria-pressed="false" class="min-h-9 rounded-full px-4 py-1.5 font-label text-label-sm font-semibold text-muted transition hover:text-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">{{ __('Cancelled') }}</button>
            </div>
        </div>

        <ul class="mt-5 flex flex-col divide-y divide-border">
            @foreach ($rows as $booking)
                <li class="flex flex-col gap-3 py-4 first:pt-0 last:pb-0 sm:flex-row sm:items-center">
                    <div class="flex w-14 shrink-0 flex-col items-center rounded-2xl bg-soft py-2 text-center">
                        <span class="font-display text-[20px] font-extrabold leading-none text-ink">{{ $booking['day'] }}</span>
                        <span class="mt-1 font-label text-[11px] font-semibold text-muted">{{ $booking['month'] }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-label text-label-md font-semibold text-ink">{{ $booking['title'] }}</p>
                        <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ $booking['meta'] }}</p>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 sm:justify-end">
                        <span class="inline-flex items-center rounded-full border px-2.5 py-1 font-label text-label-sm font-semibold {{ $booking['chip'] }}">{{ __($booking['status']) }}</span>
                        <span class="min-w-[64px] text-right font-label text-label-md font-semibold text-ink">{{ $booking['price'] }}</span>
                        <button type="button" class="inline-flex min-h-9 items-center gap-1 rounded-full border border-border bg-surface px-3 py-1.5 font-label text-label-sm font-semibold text-body transition hover:border-primary/30 hover:text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus">
                            <span>{{ __('Details') }}</span>
                            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>
    </article>
</section>
