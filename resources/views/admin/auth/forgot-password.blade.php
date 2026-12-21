<x-admin.layouts.app title="Admin password recovery | Kachei" body="bg-primary-deep text-on-primary-deep">
    <!-- Minimal Internal Header -->
      <header class="w-full max-w-md mx-auto px-page-margin pt-gutter-xl pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" tone="light" sizes="6rem" />
        </div>
        <a href="/admin/login" class="font-label text-label-sm text-on-primary-deep hover:underline" data-design-text-token="label-sm">
          Back to sign in
        </a>
      </header>
    
      <main class="w-full max-w-md mx-auto px-page-margin py-gutter-md flex-1 flex flex-col justify-center gap-gutter-md">
        <section data-step-flow="{{ request()->routeIs('password.reset') ? 'reset' : 'request' }}" class="w-full bg-surface text-on-surface rounded-sm border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

          <!-- Step 1: Request Reset Link -->
          <div id="admin-forgot-step-1" data-step="request" @if (request()->routeIs('password.reset')) hidden @endif class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Admin password recovery</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Enter your admin email to receive a signed reset link. Completing the reset still requires your authenticator code at sign-in.
              </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" id="admin-req-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if (session('status'))
                <p class="font-body text-body-sm text-ink-secondary bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="status" data-design-text-token="body-sm">
                  {{ session('status') }}
                </p>
              @endif

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <div class="flex flex-col gap-gutter-xs">
                <label for="rec-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Work email</label>
                <input id="rec-email" name="email" type="email" required value="{{ old('email', request()->query('email')) }}" placeholder="admin&#64;kachei.bd" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-design-text-token="label-lg">Send reset link</span>
              </button>
            </form>

            <button type="button" data-step-target="reset" class="font-label text-label-sm text-primary hover:underline self-end" data-design-text-token="label-sm">
              Already opened reset link?
            </button>
          </div>

          <!-- Step 2: Set New Password -->
          <div id="admin-forgot-step-2" data-step="reset" @unless (request()->routeIs('password.reset')) hidden @endunless class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Signed reset link</span>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Set new admin password</h2>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Enter the email on your admin account and choose a new password.
              </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" id="admin-reset-form" class="flex flex-col gap-gutter-md">
              @csrf

              <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <div class="flex flex-col gap-gutter-xs">
                <label for="rec-reset-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Work email</label>
                <input id="rec-reset-email" name="email" type="email" required value="{{ old('email', request()->query('email')) }}" placeholder="admin&#64;kachei.bd" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="rec-pw1" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">New password</label>
                <input id="rec-pw1" name="password" type="password" autocomplete="new-password" required placeholder="At least 10 characters" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="rec-pw2" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm new password</label>
                <input id="rec-pw2" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Re-enter password" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-design-text-token="label-lg">Update admin password</span>
              </button>
            </form>
          </div>
        </section>
    
        <!-- No Self-Service MFA Reset Policy Notice -->
        <aside class="w-full bg-primary text-on-primary-deep rounded-sm border border-leaf p-gutter-md flex items-start gap-gutter-sm" aria-label="MFA recovery policy">
          <span class="material-symbols-outlined text-title-md text-on-primary-deep shrink-0 mt-0.5" aria-hidden="true">shield_lock</span>
          <p class="font-body text-body-sm text-on-primary-deep text-pretty" data-design-text-token="body-sm">
            If you&#39;ve also lost access to your authenticator app, another admin must reset your MFA from the admin dashboard before you can regain access.
          </p>
        </aside>
      </main>
    
      <footer class="w-full max-w-md mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-on-primary-deep" data-design-text-token="body-sm">
          Kachei Security · Privileged account recovery
        </p>
      </footer>
</x-admin.layouts.app>
