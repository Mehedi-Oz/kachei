<x-admin.layouts.app title="Activate admin account | Kachei" body="bg-primary-deep text-on-primary-deep">
    <!-- Minimal Internal Header -->
      <header class="w-full max-w-lg mx-auto px-page-margin pt-gutter-xl pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" tone="light" sizes="6rem" />
        </div>
        <span class="font-label text-label-sm text-on-primary-deep px-gutter-sm py-1 rounded-sm border border-leaf tabular-nums" data-design-text-token="label-sm">
          Invite expires in 71h
        </span>
      </header>
    
      <main class="w-full max-w-lg mx-auto px-page-margin py-gutter-md flex-1 flex flex-col justify-center">
        <section data-step-flow="identity" class="w-full bg-surface text-on-surface rounded-sm border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
    
          <!-- Step 1: Confirm Identity & Set Password -->
          <div id="activate-step-1" data-step="identity" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Step 1 of 2 · Account setup</span>
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Activate your admin account</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Confirm your invited profile details and set a strong password. TOTP enrollment is required next before this account can be used.
              </p>
            </div>
    
            <!-- Invited Identity Summary -->
            <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md grid grid-cols-2 gap-gutter-sm">
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Invited email</span>
                <span class="font-label text-label-md text-on-surface-secondary" data-design-text-token="label-md">tariqul&#64;kachei.bd</span>
              </div>
              <div class="flex flex-col">
                <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Assigned tier</span>
                <span class="font-label text-label-md text-on-surface-secondary" data-design-text-token="label-md">Platform Admin</span>
              </div>
            </div>
    
            <form id="activate-pw-form" class="flex flex-col gap-gutter-md" novalidate>
              <div class="flex flex-col gap-gutter-xs">
                <label for="admin-name" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Full name</label>
                <input id="admin-name" type="text" value="Tariqul Islam" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <div class="flex flex-col gap-gutter-xs">
                <label for="act-pw" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Set password</label>
                <input id="act-pw" type="password" placeholder="At least 12 characters" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <div class="flex flex-col gap-gutter-xs">
                <label for="act-pw-confirm" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm password</label>
                <input id="act-pw-confirm" type="password" placeholder="Re-enter password" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <p id="act-pw-err" hidden class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                Passwords must match and be at least 12 characters.
              </p>
    
              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-design-text-token="label-lg">Continue to authenticator setup</span>
              </button>
            </form>
    
            <button type="button" data-step-target="totp" class="font-label text-label-sm text-primary hover:underline self-end" data-design-text-token="label-sm">
              Preview Step 2 (TOTP enrollment)
            </button>
          </div>
    
          <!-- Step 2: Forced TOTP Enrollment + Recovery Codes -->
          <div id="activate-step-2" data-step="totp" hidden class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Step 2 of 2 · Required before activation</span>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Enroll authenticator app</h2>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Scan the QR code or enter the manual key in Google Authenticator, 1Password, or Bitwarden.
              </p>
            </div>
    
            <!-- QR + Manual Key -->
            <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md flex flex-col sm:flex-row items-center gap-gutter-md">
              <div class="w-24 h-24 bg-surface border border-outline rounded-sm p-gutter-xs shrink-0 grid grid-cols-5 gap-0.5" aria-label="Authenticator QR matrix">
                <span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-surface"></span><span class="bg-primary-deep"></span>
                <span class="bg-primary-deep"></span><span class="bg-surface"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-surface"></span>
                <span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-surface"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span>
                <span class="bg-surface"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-surface"></span><span class="bg-primary-deep"></span>
                <span class="bg-primary-deep"></span><span class="bg-surface"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span><span class="bg-primary-deep"></span>
              </div>
              <div class="flex flex-col gap-gutter-xs w-full">
                <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Manual setup key</span>
                <code class="font-label text-label-md text-on-surface bg-surface border border-outline rounded-sm px-gutter-sm py-1.5 tabular-nums" data-design-text-token="label-md">
                  KACH EI7X 4M9P 2Q8R
                </code>
              </div>
            </div>
    
            <!-- One-time Recovery Codes -->
            <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md flex flex-col gap-gutter-xs">
              <div class="flex items-center gap-gutter-xs">
                <span class="material-symbols-outlined text-warning text-title-md" aria-hidden="true">key</span>
                <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">One-time recovery codes</span>
              </div>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Store these recovery codes securely now — they will not be shown again.
              </p>
              <div class="grid grid-cols-2 gap-gutter-xs pt-gutter-xs font-label text-label-sm text-on-surface tabular-nums">
                <span class="bg-surface border border-outline-variant rounded-sm px-gutter-sm py-1" data-design-text-token="label-sm">8841-2903</span>
                <span class="bg-surface border border-outline-variant rounded-sm px-gutter-sm py-1" data-design-text-token="label-sm">4190-7721</span>
                <span class="bg-surface border border-outline-variant rounded-sm px-gutter-sm py-1" data-design-text-token="label-sm">6302-5518</span>
                <span class="bg-surface border border-outline-variant rounded-sm px-gutter-sm py-1" data-design-text-token="label-sm">9047-1184</span>
              </div>
            </div>
    
            <form id="activate-totp-form" class="flex flex-col gap-gutter-md" novalidate>
              <div class="flex flex-col gap-gutter-xs">
                <label for="enroll-code" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Verify 6-digit code</label>
                <input id="enroll-code" type="text" inputmode="numeric" maxlength="6" placeholder="000000" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-headline text-title-md tabular-nums focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <p id="enroll-err" hidden class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                Enter the 6-digit code from your authenticator app to complete activation.
              </p>
    
              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-design-text-token="label-lg">Complete activation</span>
              </button>
    
              <p id="enroll-ok" data-step-confirm hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm">
                Admin account activated and TOTP bound. Ready to sign in.
              </p>
            </form>
          </div>
        </section>
      </main>
    
      <footer class="w-full max-w-lg mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-on-primary-deep" data-design-text-token="body-sm">
          Kachei Internal · Invite-only provisioning
        </p>
      </footer>
</x-admin.layouts.app>
