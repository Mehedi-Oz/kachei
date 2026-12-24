@props([
    'audience' => 'client',
])

@php
    $isVendor = $audience === 'vendor';
    $verificationSent = session('status') === 'verification-link-sent';

    $copy = $isVendor
        ? [
            'eyebrow' => 'Unverified vendor',
            'title' => 'Confirm your email to start winning work',
            'body' => 'You can browse your studio right away. Requests, payouts and customer messages unlock once your email is confirmed, and business documents are reviewed next.',
            'cta' => 'Finish verification',
            'later' => 'Verify later',
        ]
        : [
            'eyebrow' => 'Unverified account',
            'title' => 'Confirm your email to start booking',
            'body' => 'You can explore your dashboard right away. Booking a service needs a confirmed email address, and it only takes one click.',
            'cta' => 'Send verification email',
            'later' => 'Verify later',
        ];
@endphp

<article
    data-verify-banner
    class="flex flex-col gap-4 rounded-panel-sm border border-saffron/35 bg-saffron-tint p-4 shadow-[0_12px_28px_-22px_rgba(15,23,42,0.45)] sm:flex-row sm:items-center sm:justify-between sm:gap-5 sm:p-5"
    role="status">
    <div class="flex items-start gap-3">
        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-[#92400E]" aria-hidden="true">
            <x-icon name="shield-check" class="h-[18px] w-[18px]" />
        </span>

        <div class="min-w-0">
            <p class="font-label text-label-sm font-semibold uppercase tracking-[0.08em] text-[#92400E]">
                {{ $copy['eyebrow'] }}
            </p>
            <h2 class="mt-1 font-title text-title-md text-ink">
                {{ $copy['title'] }}
            </h2>
            <p class="mt-1 max-w-2xl font-body text-[13px] leading-5 text-body">
                {{ $verificationSent ? 'A fresh verification link is on its way to ' . (auth()->user()?->email ?? 'your inbox') . '. Open it to finish setting up your account.' : $copy['body'] }}
            </p>
        </div>
    </div>

    <div class="flex shrink-0 flex-wrap items-center gap-2 sm:justify-end">
        @if ($verificationSent)
            <span class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-surface/80 px-4 py-2 font-label text-label-md font-semibold text-[#92400E]">
                <x-icon name="check-circle" class="h-4 w-4" />
                <span>Email sent</span>
            </span>
        @elseif ($isVendor)
            <button type="button" data-nav-target="verification"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-[#92400E] px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-[#7C360C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-saffron-tint">
                <span>{{ $copy['cta'] }}</span>
                <x-icon name="arrow-right" class="h-4 w-4" />
            </button>
        @else
            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <button type="submit"
                    class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-[#92400E] px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-[#7C360C] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-saffron-tint">
                    <span>{{ $copy['cta'] }}</span>
                    <x-icon name="send" class="h-4 w-4" />
                </button>
            </form>
        @endif

        <button type="button" data-verify-dismiss
            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full border border-[#92400E]/25 bg-surface/70 px-4 py-2 font-label text-label-md font-semibold text-[#92400E] transition hover:bg-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-saffron-tint">
            <span>{{ $copy['later'] }}</span>
        </button>
    </div>
</article>
