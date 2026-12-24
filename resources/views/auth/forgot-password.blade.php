@extends('layouts.auth', [
    'title' => 'Reset password | Kachei',
    'description' => 'Request a secure password reset link for your Kachei account.',
    'body' => 'bg-canvas text-ink font-body min-h-screen antialiased selection:bg-primary/15 selection:text-primary',
    'page' => 'forgot-password',
])

@push('head')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="/assets/fonts/landing-fonts.css">
@endpush

@section('content')
@php
    $resetReasons = [
        'We only ever send a reset link to the address already on your Kachei account.',
        'Links expire after 15 minutes, and using one signs out every other device.',
        'Your bookings, payouts and messages stay untouched while you reset.',
    ];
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
                    <h2 class="auth-stage-title" data-i18n="stage_reset_title">Locked out? <em class="italic text-saffron">Let&#39;s get you back in.</em></h2>

                    <ul class="auth-stage-bullets">
                        @foreach ($resetReasons as $index => $reason)
                            <li>
                                <span class="auth-stage-check" aria-hidden="true">
                                    <x-icon name="check" :strokeWidth="3" />
                                </span>
                                <span data-i18n="stage_reset_b{{ $index + 1 }}">{{ $reason }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="stage_reset_quote">&#34;Reset took less than a minute and my Thursday booking was still there.&#34;</blockquote>
                        <figcaption data-i18n="stage_reset_author">Sadia &middot; Mohammadpur</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </aside>

    <main
        class="auth-panel flex flex-col rounded-panel-sm border border-border bg-surface px-5 py-5 shadow-[0_24px_60px_-32px_rgba(15,23,42,0.28)] sm:px-8 sm:py-7 lg:min-h-[calc(100dvh-2rem)] lg:rounded-panel lg:px-12 lg:py-7 xl:px-16">
        <div class="auth-panel-body flex flex-1 flex-col justify-center py-4 sm:py-5">
            <div class="mx-auto flex w-full max-w-[430px] flex-col gap-4">
                <a href="{{ route('login', [], false) }}" class="auth-link inline-flex w-fit items-center gap-1.5 text-[13px]">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span data-i18n="back_signin">Back to sign in</span>
                </a>

                <div class="auth-intro flex flex-col gap-1.5">
                    <h1 class="auth-title" data-i18n="forgot_title">Reset your password</h1>
                    <p class="auth-subtitle" data-i18n="forgot_sub">Enter the email address linked to your Kachei account and we&#39;ll send a reset link.</p>
                </div>

                @if (session('status'))
                    <p class="auth-alert auth-alert-success" role="status">
                        <x-icon name="check-circle" />
                        <span>{{ session('status') }}</span>
                    </p>
                @endif

                @if ($errors->any())
                    <p class="auth-alert auth-alert-error" role="alert">
                        <x-icon name="alert-circle" />
                        <span>{{ $errors->first() }}</span>
                    </p>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
                    @csrf

                    <label class="auth-field">
                        <span class="auth-label" data-i18n="label_identifier">Email address</span>
                        <span class="auth-control">
                            <x-icon name="mail" class="auth-control-icon" />
                            <input id="reset-identifier" name="email" type="email" autocomplete="username"
                                value="{{ old('email', request()->query('email')) }}" required
                                placeholder="name&#64;email.com" @error('email') aria-invalid="true" @enderror
                                class="auth-input has-icon">
                        </span>
                    </label>

                    <button type="submit" class="auth-submit">
                        <span data-i18n="btn_send_reset">Send reset link</span>
                        <span class="auth-submit-icon" aria-hidden="true">
                            <x-icon name="arrow-right" />
                        </span>
                    </button>
                </form>

                <p class="auth-switch-prompt">
                    <span data-i18n="remembered">Remembered it?</span>
                    <a href="{{ route('login', [], false) }}" class="auth-link ml-1" data-i18n="link_login">Log in</a>
                    <span class="block" data-i18n="help_line">Still stuck? Call our Dhaka helpline at +880 1700-000000.</span>
                </p>
            </div>
        </div>

        <p class="auth-caption" data-i18n="footer_note">Dhaka, Bangladesh &middot; Support: +880 1700-000000</p>
    </main>
</div>
@endsection
