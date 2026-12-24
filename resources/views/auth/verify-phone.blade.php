@extends('layouts.auth', [
    'title' => 'Verify your contact | Kachei',
    'body' => 'bg-sand-paper text-on-sand-paper',
    'page' => 'verify-contact',
])

@section('content')
<!-- Minimal Auth Header -->
      <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <a href="/" class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
          <x-brand-logo class="h-6 w-auto" sizes="6rem" />
        </a>
    
        <!-- Bilingual Toggle -->
        <div class="inline-flex items-center rounded-full bg-surface-secondary border border-outline-variant p-1" role="group" aria-label="Language switcher">
          <button type="button" data-lang-btn="en" class="px-gutter-sm py-1 rounded-full bg-surface text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">EN</button>
          <button type="button" data-lang-btn="bn" class="px-gutter-sm py-1 rounded-full text-muted hover:text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">বাংলা</button>
        </div>
      </header>
    
      <!-- Two-Pane Auth Shell -->
      <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
        <div class="w-full bg-surface text-on-surface rounded-lg border border-outline-variant overflow-hidden grid grid-cols-1 lg:grid-cols-12">
    
          <!-- Left: Verification Interstitial Form Pane -->
          <section class="lg:col-span-6 p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg bg-surface">
    
            <!-- Channel Switcher (Phone OTP vs Email Link) -->
            <div data-segmented="channel" class="grid grid-cols-2 rounded-full bg-surface-secondary border border-outline-variant p-1 gap-gutter-xs" role="group" aria-label="Verification channel">
              <button type="button" data-segment="phone" aria-pressed="true" class="min-h-[44px] px-gutter-md py-2 rounded-full bg-secondary text-on-secondary font-label text-label-md transition-colors duration-state-change" data-i18n="chan_phone" data-design-text-token="label-md">
                Phone OTP
              </button>
              <button type="button" data-segment="email" aria-pressed="false" class="min-h-[44px] px-gutter-md py-2 rounded-full text-ink-secondary hover:text-on-surface font-label text-label-md transition-colors duration-state-change" data-i18n="chan_email" data-design-text-token="label-md">
                Email link
              </button>
            </div>

            <!-- Phone OTP Panel -->
            <div id="phone-panel" data-channel-panel="phone" class="flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <div class="w-11 h-11 rounded-full bg-accent-soft text-on-accent-soft flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">sms</span>
                </div>
                <h1 class="font-headline text-headline-md text-on-surface text-balance" data-i18n="verify_phone_title" data-design-text-token="headline-md">
                  Verify your phone number
                </h1>
                <p class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="verify_phone_sub" data-design-text-token="body-sm">
                  Enter the 6-digit code sent to <span class="font-label text-on-surface tabular-nums">+880 17••-•••412</span>.
                </p>
              </div>

              <form id="otp-form" class="flex flex-col gap-gutter-md">
                <!-- 6-Digit OTP Inputs (Copper focus ring accent) -->
                <div data-otp-group class="grid grid-cols-6 gap-gutter-sm" role="group" aria-label="6-digit verification code">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 1" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 2" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 3" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 4" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 5" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                  <input type="text" inputmode="numeric" maxlength="1" aria-label="Digit 6" data-otp-box class="w-full h-12 text-center rounded-sm border border-outline bg-surface font-headline text-title-lg text-on-surface tabular-nums focus:border-copper focus:outline-none focus:ring-2 focus:ring-copper">
                </div>
    
                <p id="otp-error" hidden class="font-body text-body-sm text-danger" role="alert" data-i18n="err_otp" data-design-text-token="body-sm">
                  Please enter all 6 digits from your SMS.
                </p>
    
                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                  <span data-i18n="btn_verify" data-design-text-token="label-lg">Verify &amp; continue</span>
                </button>
    
                <p id="otp-success" hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm"></p>
              </form>
    
              <div class="flex flex-wrap items-center justify-between gap-gutter-sm pt-gutter-xs border-t border-outline-variant">
                <button type="button" id="resend-otp-btn" class="font-label text-label-md text-primary hover:underline min-h-[44px]" data-design-text-token="label-md">
                  Resend code (0:45)
                </button>
                <a href="/register" class="font-label text-label-md text-ink-secondary hover:text-primary min-h-[44px] inline-flex items-center" data-i18n="link_change_contact" data-design-text-token="label-md">
                  Use a different number
                </a>
              </div>
            </div>
    
            <!-- Email Verification Panel -->
            <div id="email-panel" data-channel-panel="email" hidden class="flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <div class="w-11 h-11 rounded-full bg-accent-soft text-on-accent-soft flex items-center justify-center mb-gutter-xs">
                  <span class="material-symbols-outlined text-title-lg" aria-hidden="true">mark_email_unread</span>
                </div>
                <h1 class="font-headline text-headline-md text-on-surface text-balance" data-i18n="verify_email_title" data-design-text-token="headline-md">
                  Check your email
                </h1>
                <p class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="verify_email_sub" data-design-text-token="body-sm">
                  We sent a verification link to <span class="font-label text-on-surface">nusrat.jahan&#64;gmail.com</span>. Open the link to activate your account.
                </p>
              </div>
    
              <button type="button" id="resend-email-btn" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-i18n="btn_resend_email" data-design-text-token="label-lg">Resend verification email</span>
              </button>
    
              <p id="email-resent-msg" hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm"></p>
    
              <div class="pt-gutter-xs border-t border-outline-variant text-center">
                <a href="/register" class="font-label text-label-md text-ink-secondary hover:text-primary min-h-[44px] inline-flex items-center" data-i18n="link_change_email" data-design-text-token="label-md">
                  Use a different email address
                </a>
              </div>
            </div>
          </section>
    
          <!-- Right: Role-Appropriate Context Pane (Desktop >= 1024px) -->
          <aside class="hidden lg:flex lg:col-span-6 bg-accent-soft text-on-accent-soft border-l border-outline-variant p-gutter-xl flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-md">
              <div class="rounded-md overflow-hidden border border-outline-variant bg-surface">
                <img src="/assets/client-vendor/images/stitch/image_1.png" alt="Verifying a Kachei account on a smartphone in Dhaka" class="w-full aspect-[16/9] object-cover">
              </div>
    
              <h2 class="font-display text-headline-lg text-on-accent-soft text-balance" data-design-text-token="headline-lg">
                One quick step before you start.
              </h2>
    
              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Keeps your bookings, messages, and invoices tied to a real contact</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Receive instant SMS updates when a professional confirms</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-design-text-token="body-md">Protects both customers and local tradespeople from spam</span>
                </li>
              </ul>
            </div>
    
            <div class="bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-md flex items-center gap-gutter-md">
              <span class="material-symbols-outlined text-primary text-headline-md shrink-0" aria-hidden="true">support_agent</span>
              <div class="flex flex-col">
                <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Need help with your code?</span>
                <span class="font-body text-body-sm text-ink-secondary tabular-nums" data-design-text-token="body-sm">Call our Dhaka helpline at +880 1700-000000</span>
              </div>
            </div>
          </aside>
        </div>
      </main>
    
      <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-i18n="footer_note" data-design-text-token="body-sm">
          Dhaka, Bangladesh · Support: +880 1700-000000
        </p>
      </footer>
@endsection
