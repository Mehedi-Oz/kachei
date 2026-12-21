<x-client-vendor.layouts.app title="Reset password | Kachei" body="bg-sand-paper text-on-sand-paper" page="reset-password">
    <!-- Minimal Auth Header -->
      <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <a href="/" class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
          <x-brand.logo class="h-6 w-auto" sizes="6rem" />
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
    
          <!-- Left: Form Pane -->
          <section data-step-flow="{{ request()->routeIs('password.reset') ? 'reset' : 'request' }}" class="lg:col-span-6 p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg bg-surface">
    
            <!-- Back to Sign In -->
            <div>
              <a href="/login" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:underline min-h-[44px]" data-design-text-token="label-md">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span data-i18n="back_signin">Back to sign in</span>
              </a>
            </div>
    
            <!-- Step 1: Request Reset Link -->
            <div id="step-request" data-step="request" @if (request()->routeIs('password.reset')) hidden @endif class="flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-md text-on-surface text-balance" data-i18n="forgot_title" data-design-text-token="headline-md">
                  Reset your password
                </h1>
                <p class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="forgot_sub" data-design-text-token="body-sm">
                  Enter the email or phone number linked to your Kachei account.
                </p>
              </div>

              <form method="POST" action="{{ route('password.email') }}" id="request-form" class="flex flex-col gap-gutter-md">
                @csrf

                @if (session('status'))
                  <p class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" role="status" data-design-text-token="body-sm">
                    {{ session('status') }}
                  </p>
                @endif

                @if ($errors->any())
                  <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                    {{ $errors->first() }}
                  </p>
                @endif

                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_identifier" data-design-text-token="label-md">Email or phone number</span>
                  <input id="reset-identifier" name="email" type="email" autocomplete="username" required value="{{ old('email', request()->query('email')) }}" placeholder="+880 1712-345678 or name&#64;email.com" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                </label>

                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                  <span data-i18n="btn_send_reset" data-design-text-token="label-lg">Send reset code / link</span>
                </button>
              </form>

              <div class="text-center">
                <button type="button" data-step-target="reset" class="font-label text-label-md text-primary hover:underline min-h-[44px]" data-i18n="have_code" data-design-text-token="label-md">
                  Already have a 6-digit code?
                </button>
              </div>
            </div>

            <!-- Step 2: Reset Code + New Password -->
            <div id="step-reset" data-step="reset" @unless (request()->routeIs('password.reset')) hidden @endunless class="flex flex-col gap-gutter-lg">
              <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-md text-on-surface text-balance" data-i18n="reset_title" data-design-text-token="headline-md">
                  Set a new password
                </h1>
                <p id="reset-sent-msg" class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                  Paste the reset code from the email or SMS we sent you, then choose a new password.
                </p>
              </div>

              <form method="POST" action="{{ route('password.update') }}" id="reset-form" class="flex flex-col gap-gutter-md">
                @csrf

                {{-- Fortify verifies the token passed as a hidden field. --}}
                <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

                @if ($errors->any())
                  <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                    {{ $errors->first() }}
                  </p>
                @endif

                <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Email or phone number</span>
                  <input name="email" type="email" autocomplete="username" required value="{{ old('email', request()->query('email')) }}" placeholder="+880 1712-345678 or name&#64;email.com" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                </label>

                <!-- New Password -->
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_new_pw" data-design-text-token="label-md">New password</span>
                  <input id="new-password" name="password" type="password" autocomplete="new-password" required placeholder="At least 8 characters" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                </label>

                <!-- Confirm Password -->
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_confirm_pw" data-design-text-token="label-md">Confirm new password</span>
                  <input id="confirm-password" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Re-enter new password" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                </label>

                <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                  <span data-i18n="btn_save_pw" data-design-text-token="label-lg">Save new password</span>
                </button>
              </form>
            </div>
    
            <!-- Step 3: Success -->
            <div id="step-success" hidden class="flex flex-col gap-gutter-lg text-center items-center">
              <div class="w-12 h-12 rounded-full bg-accent-soft text-success flex items-center justify-center">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">check_circle</span>
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <h1 class="font-headline text-headline-md text-on-surface" data-i18n="done_title" data-design-text-token="headline-md">Password updated</h1>
                <p class="font-body text-body-sm text-ink-secondary" data-i18n="done_sub" data-design-text-token="body-sm">You can now sign in with your new password.</p>
              </div>
              <a href="/login" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-i18n="btn_signin_now" data-design-text-token="label-lg">Sign in now</span>
              </a>
            </div>
          </section>
    
          <!-- Right: Minimal Reassurance Pane (Desktop >= 1024px) -->
          <aside class="hidden lg:flex lg:col-span-6 bg-accent-soft text-on-accent-soft border-l border-outline-variant p-gutter-xl flex-col justify-center gap-gutter-lg">
            <div class="bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
              <div class="w-11 h-11 rounded-full bg-accent-soft text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">verified_user</span>
              </div>
              <p class="font-headline text-title-lg text-on-surface text-pretty" data-i18n="reassure_line" data-design-text-token="title-lg">
                Your account and payments stay protected while you reset your password.
              </p>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="reassure_sub" data-design-text-token="body-sm">
                Reset codes expire after 15 minutes. If you no longer have access to your phone or email, call our Dhaka helpline at +880 1700-000000.
              </p>
            </div>
          </aside>
        </div>
      </main>
    
      <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-i18n="footer_note" data-design-text-token="body-sm">
          Dhaka, Bangladesh · Support: +880 1700-000000
        </p>
      </footer>
</x-client-vendor.layouts.app>
