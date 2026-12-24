@extends('layouts.auth', [
    'title' => 'Verify your email | Kachei',
    'description' => 'Confirm the email address on your Kachei account to unlock booking and vendor work.',
    'body' => 'bg-canvas text-ink font-body min-h-screen antialiased selection:bg-primary/15 selection:text-primary',
    'page' => 'verify-email',
])

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
@endpush

@section('content')
@php
    $verifyReasons = [
        'Confirmed emails keep every booking receipt and payout notice reachable.',
        'It is how we know a real person is behind each request.',
        'Takes one click — and you can keep browsing while you wait.',
    ];

    $verificationSent = session('status') === 'verification-link-sent';
    $currentUser = auth()->user();
@endphp

<div class="auth-shell mx-auto flex min-h-screen w-full max-w-[1480px] flex-col gap-3 p-3 sm:p-4 lg:grid lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)] lg:items-start lg:gap-4 lg:p-4"
    data-auth-login-url="{{ route('login', [], false) }}">
    <aside
        class="auth-stage hero-gradient relative isolate flex flex-col overflow-hidden rounded-panel-sm p-5 text-white sm:p-7 lg:sticky lg:top-4 lg:h-[calc(100vh-2rem)] lg:rounded-panel lg:p-9 xl:p-10">
        <div class="hero-grid-pattern pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-56 w-56 rounded-full bg-saffron/15 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 -z-10 h-64 w-64 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>

        <div class="auth-stage-head relative z-10">
            <a href="{{ url('/') }}"
                class="inline-flex min-h-[44px] w-fit items-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron"
                aria-label="Kachei home">
                <x-brand-logo tone="light" class="h-5 w-auto lg:h-6" sizes="(min-width: 1024px) 6rem, 5rem" />
            </a>

            <div class="auth-lang auth-lang-stage" role="group" aria-label="Language switcher">
                <button type="button" data-lang-btn="en" aria-pressed="true">EN</button>
                <button type="button" data-lang-btn="bn" aria-pressed="false">বাংলা</button>
            </div>
        </div>

        <div class="auth-stage-body relative z-10 flex flex-1 flex-col justify-center">
            <div class="flex flex-col gap-4 lg:gap-5">
                <div class="auth-art w-full">
                    <x-illustration-customer />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    <h2 class="auth-stage-title" data-i18n="stage_verify_title">One click. <em class="italic text-saffron">Then everything unlocks.</em></h2>

                    <ul class="auth-stage-bullets">
                        @foreach ($verifyReasons as $index => $reason)
                            <li>
                                <span class="auth-stage-check" aria-hidden="true">
                                    <x-icon name="check" :strokeWidth="3" />
                                </span>
                                <span data-i18n="stage_verify_b{{ $index + 1 }}">{{ $reason }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="stage_verify_quote">&#34;Confirmed my email and my first request came in the same evening.&#34;</blockquote>
                        <figcaption data-i18n="stage_verify_author">Kamrul &middot; Mirpur</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </aside>

    <main
        class="auth-panel flex flex-col rounded-panel-sm border border-border bg-surface px-5 py-5 shadow-[0_24px_60px_-32px_rgba(15,23,42,0.28)] sm:px-8 sm:py-7 lg:min-h-[calc(100dvh-2rem)] lg:rounded-panel lg:px-12 lg:py-7 xl:px-16">
        <div class="auth-panel-body flex flex-1 flex-col justify-center py-4 sm:py-5">
            <div class="mx-auto flex w-full max-w-[430px] flex-col gap-4">
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-mint-50 text-primary">
                    <x-icon name="mail" class="h-5 w-5" />
                </span>

                <div class="auth-intro flex flex-col gap-1.5">
                    <h1 class="auth-title" data-i18n="verify_title">Check your inbox</h1>
                    <p class="auth-subtitle">
                        <span data-i18n="verify_sub">We sent a verification link to</span>
                        <span class="font-semibold text-ink">{{ $currentUser?->email ?? 'your email address' }}</span>.
                        <span data-i18n="verify_sub_tail">Open it to finish setting up your account.</span>
                    </p>
                </div>

                @if ($verificationSent)
                    <p class="auth-alert auth-alert-success" role="status">
                        <x-icon name="check-circle" />
                        <span data-i18n="verify_sent">A fresh verification link is on its way.</span>
                    </p>
                @endif

                <form method="POST" action="{{ route('verification.send') }}" class="flex flex-col gap-4">
                    @csrf

                    <button type="submit" class="auth-submit">
                        <span data-i18n="btn_resend_email">Resend verification email</span>
                        <span class="auth-submit-icon" aria-hidden="true">
                            <x-icon name="arrow-right" />
                        </span>
                    </button>
                </form>

                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-border pt-4">
                    <p class="font-body text-[12.5px] leading-5 text-muted" data-i18n="verify_wrong">Wrong address? Update it from settings once you are in.</p>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="auth-link text-[13px]" data-i18n="btn_signout">Sign out</button>
                    </form>
                </div>
            </div>
        </div>

        <p class="auth-caption" data-i18n="footer_note">Dhaka, Bangladesh &middot; Support: +880 1700-000000</p>
    </main>
</div>
@endsection
