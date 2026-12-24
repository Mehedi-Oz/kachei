@props([
    'mode' => 'customer',
    'profile' => [],
    'data' => [],
    'emailVerified' => false,
])

@php
    $isVendor = $mode === 'vendor';
    $phoneVerified = $profile['phoneVerified'] ?? false;
    $verificationSent = $profile['verificationSent'] ?? false;
@endphp

<section data-dashboard-panel="verification" data-subtitle="{{ $isVendor ? __('Confirm your email, add a phone number, and send business documents for review.') : __('Confirm the email address on your account.') }}" hidden class="flex flex-col gap-5 lg:gap-6">
    <div class="flex flex-col gap-2">
        <h2 class="font-title text-title-lg text-ink">{{ $isVendor ? __('Get verified') : __('Verification') }}</h2>
        <p class="max-w-2xl font-body text-body-sm text-muted">
            {{ $isVendor ? __('Verified vendors appear higher in search and can accept bookings. Email is required — phone and documents can wait.') : __('A confirmed email keeps every booking receipt and pro reply reachable. It only takes one click.') }}
        </p>
    </div>

    {{-- Email --}}
    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $emailVerified ? 'bg-mint-50 text-primary' : 'bg-saffron-tint text-[#92400E]' }}" aria-hidden="true">
                    <x-icon name="mail" class="h-[18px] w-[18px]" />
                </span>
                <div class="min-w-0">
                    <h3 class="font-title text-title-md text-ink">{{ __('Email address') }}</h3>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ __('We send booking confirmations and payout notices here.') }}</p>
                </div>
            </div>

            @if ($emailVerified)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                    <span>{{ __('Verified') }}</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full border border-saffron/30 bg-saffron-tint px-3 py-1 font-label text-label-sm font-semibold text-[#92400E]">
                    <x-icon name="alert-circle" class="h-3.5 w-3.5" />
                    <span>{{ __('Not confirmed') }}</span>
                </span>
            @endif
        </div>

        <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="min-w-0 break-words font-label text-label-md font-semibold text-ink">{{ $profile['email'] ?? '' }}</p>

            @if ($emailVerified)
                <p class="font-body text-[13px] leading-5 text-success">{{ __('Confirmed — nothing else to do here.') }}</p>
            @elseif ($verificationSent)
                <p class="inline-flex items-center gap-1.5 font-body text-[13px] leading-5 text-success" role="status">
                    <x-icon name="check-circle" class="h-4 w-4" />
                    <span>{{ __('A fresh link is on its way.') }}</span>
                </p>
            @else
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-10 items-center justify-center gap-2 rounded-full bg-primary px-4 py-2 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-canvas">
                        <x-icon name="send" class="h-4 w-4" />
                        <span>{{ __('Send verification email') }}</span>
                    </button>
                </form>
            @endif
        </div>
    </article>

    {{-- Phone --}}
    <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $phoneVerified ? 'bg-mint-50 text-primary' : 'bg-soft text-primary' }}" aria-hidden="true">
                    <x-icon name="phone" class="h-[18px] w-[18px]" />
                </span>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-title text-title-md text-ink">{{ __('Phone number') }}</h3>
                        <span class="inline-flex items-center rounded-full bg-soft px-2 py-0.5 font-label text-[11px] font-semibold text-muted">{{ __('Optional') }}</span>
                    </div>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ __('Customers see this only after a booking is confirmed.') }}</p>
                </div>
            </div>

            @if ($phoneVerified)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-mint-200 bg-mint-50 px-3 py-1 font-label text-label-sm font-semibold text-primary">
                    <x-icon name="check-circle" class="h-3.5 w-3.5" />
                    <span>{{ __('Verified') }}</span>
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 rounded-full border border-border bg-soft px-3 py-1 font-label text-label-sm font-semibold text-body">
                    <x-icon name="clock" class="h-3.5 w-3.5" />
                    <span>{{ __('Add later') }}</span>
                </span>
            @endif
        </div>

        <div class="mt-4 flex flex-col gap-3 rounded-2xl border border-border bg-canvas/70 p-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="min-w-0 break-words font-label text-label-md font-semibold text-ink">{{ $profile['phone'] ?? '' }}</p>

            @unless ($phoneVerified)
                <button type="button" disabled
                    class="inline-flex min-h-10 cursor-not-allowed items-center justify-center gap-2 rounded-full border border-border bg-surface px-4 py-2 font-label text-label-md font-semibold text-muted"
                    title="{{ __('SMS verification is not switched on yet') }}">
                    <x-icon name="phone" class="h-4 w-4" />
                    <span>{{ __('Verify by SMS soon') }}</span>
                </button>
            @endunless
        </div>

        <p class="mt-3 flex items-start gap-2 font-body text-[13px] leading-5 text-muted">
            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-muted" />
            <span>{{ __('You can keep working without this. SMS codes switch on shortly — we will email you when they do.') }}</span>
        </p>
    </article>

    @if ($isVendor)
        <article class="rounded-panel-sm border border-border bg-surface p-5 shadow-sm sm:p-6">
            <div class="flex items-start gap-3">
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-soft text-primary" aria-hidden="true">
                    <x-icon name="file-text" class="h-[18px] w-[18px]" />
                </span>
                <div class="min-w-0">
                    <h3 class="font-title text-title-md text-ink">{{ __('Business documents') }}</h3>
                    <p class="mt-1 font-body text-body-sm text-muted">{{ __('A local reviewer checks these once. Upload what you have — one document is enough to start.') }}</p>
                </div>
            </div>

            <div data-verify-documents>
                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    @foreach ($data['documents'] ?? [] as $document)
                        <label class="flex cursor-pointer flex-col gap-2 rounded-2xl border border-dashed border-border-input bg-canvas/60 p-4 transition hover:border-primary/50 hover:bg-mint-50/40 focus-within:ring-2 focus-within:ring-focus focus-within:ring-offset-2 focus-within:ring-offset-surface">
                            <span class="font-label text-label-md font-semibold text-ink">{{ __($document['label']) }}</span>
                            <span class="inline-flex items-center gap-2 font-label text-label-sm font-semibold text-primary">
                                <x-icon name="upload" class="h-4 w-4" />
                                <span>{{ __('Choose file') }}</span>
                            </span>
                            <span class="truncate font-body text-[12px] leading-4 text-muted" data-verify-file-name data-verify-file-none>{{ __('No file chosen') }}</span>
                            <span class="font-body text-[11px] leading-4 text-muted">{{ __($document['hint']) }}</span>
                            <input type="file" accept="image/*,.pdf" class="sr-only" data-verify-file>
                        </label>
                    @endforeach
                </div>

                <div class="mt-5 flex flex-col gap-3 border-t border-border pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="max-w-md font-body text-[13px] leading-5 text-muted">{{ __('Documents stay private. Only the verification team can open them.') }}</p>
                    <button type="button" data-verify-documents-submit
                        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-full bg-primary px-5 py-2.5 font-label text-label-md font-semibold text-white transition hover:bg-primary-hover focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-focus focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                        <span>{{ __('Submit for review') }}</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </div>

                <p data-verify-doc-hint hidden class="mt-3 font-body text-[13px] leading-5 text-error" role="alert">{{ __('Choose at least one file before submitting.') }}</p>
            </div>

            <div data-verify-documents-pending hidden class="mt-5 flex items-start gap-3 rounded-2xl border border-mint-200 bg-mint-50 p-4" role="status">
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-surface text-primary" aria-hidden="true">
                    <x-icon name="check-circle" class="h-[18px] w-[18px]" />
                </span>
                <div class="min-w-0">
                    <p class="font-label text-label-md font-semibold text-ink">{{ __('Documents received') }}</p>
                    <p class="mt-1 font-body text-[13px] leading-5 text-body">{{ __('A reviewer looks at them within about 1 business day. You will get an email the moment your profile shows the verified badge.') }}</p>
                </div>
            </div>
        </article>
    @endif
</section>
