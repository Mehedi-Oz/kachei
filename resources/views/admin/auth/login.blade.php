<x-admin.layouts.app title="Admin sign in | Kachei" body="bg-primary-deep text-on-primary-deep">
    <!-- Minimal Internal Header -->
      <header class="w-full max-w-md mx-auto px-page-margin pt-gutter-xl pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" tone="light" sizes="6rem" />
        </div>
        <span class="font-label text-label-sm text-on-primary-deep px-gutter-sm py-1 rounded-sm border border-leaf" data-design-text-token="label-sm">
          Restricted
        </span>
      </header>
    
      <!-- Centered Security Console Card -->
      <main class="w-full max-w-md mx-auto px-page-margin py-gutter-md flex-1 flex flex-col justify-center gap-gutter-md">
        <section data-step-flow="credentials" class="w-full bg-surface text-on-surface rounded-sm border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
    
          <!-- Step 1: Email + Password -->
          <div id="step-credentials" data-step="credentials" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Administrator sign in</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Invite-only access. Every attempt is recorded in the audit log.
              </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" id="admin-cred-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <div class="flex flex-col gap-gutter-xs">
                <label for="admin-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Work email</label>
                <input id="admin-email" name="email" type="email" autocomplete="username" required value="{{ old('email') }}" placeholder="admin&#64;kachei.bd" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <label for="admin-password" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password</label>
                  <a href="{{ route('admin.password.request') }}" class="font-label text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
                    Forgot password?
                  </a>
                </div>
                <div class="relative">
                  <input id="admin-password" name="password" type="password" autocomplete="current-password" required placeholder="Enter password" class="w-full min-h-12 pl-gutter-md pr-12 py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                  <button type="button" id="toggle-admin-pw" data-password-toggle="admin-password" aria-label="Show password" class="absolute inset-y-0 right-0 px-gutter-md inline-flex items-center justify-center text-muted hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-design-text-token="label-lg">Continue to 2-step verification</span>
              </button>
            </form>

            <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
              <span class="font-body text-body-sm text-muted" data-design-text-token="body-sm">5 failed attempts lock account</span>
              <button type="button" data-step-target="totp" class="font-label text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
                Enter a 6-digit code
              </button>
            </div>
          </div>

          <!-- Step 2: Mandatory TOTP -->
          <div id="step-totp" data-step="totp" hidden class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Step 2 of 2 · Mandatory MFA</span>
                <button type="button" data-step-target="credentials" class="font-label text-label-sm text-ink-secondary hover:text-on-surface" data-design-text-token="label-sm">
                  Change account
                </button>
              </div>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Authenticator code</h2>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Enter the 6-digit code from your authenticator app. Device trust is disabled for Admin accounts.
              </p>
            </div>

            <form method="POST" action="{{ route('two-factor.login.store') }}" id="admin-totp-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <label class="flex flex-col gap-gutter-xs">
                <span class="sr-only">6-digit authenticator code</span>
                <input name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required placeholder="123456" class="w-full min-h-[50px] text-center rounded-sm bg-surface text-on-surface border border-outline font-headline text-title-lg tabular-nums tracking-[0.4em] focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </label>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-design-text-token="label-lg">Verify &amp; open console</span>
              </button>
            </form>
          </div>
        </section>
    
        <!-- Security / Session Notice (replaces marketing content pane) -->
        <aside class="w-full bg-primary text-on-primary-deep rounded-sm border border-leaf p-gutter-md flex items-start gap-gutter-sm" aria-label="Last sign-in notice">
          <span class="material-symbols-outlined text-title-md text-on-primary-deep shrink-0 mt-0.5" aria-hidden="true">history</span>
          <p class="font-body text-body-sm text-on-primary-deep text-pretty tabular-nums" data-design-text-token="body-sm">
            Last sign-in: Dec 17, 2026, 14:02 — Dhaka, Bangladesh (Chrome, Android). Not you? Contact another admin immediately.
          </p>
        </aside>
      </main>
    
      <footer class="w-full max-w-md mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-on-primary-deep" data-design-text-token="body-sm">
          Internal Admin Console · All sessions audit-logged
        </p>
      </footer>
</x-admin.layouts.app>
