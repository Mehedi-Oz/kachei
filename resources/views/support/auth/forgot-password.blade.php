<x-support.layouts.app title="Reset support password | Kachei" body="bg-sand-paper text-on-sand-paper">
    <!-- Workspace Header -->
      <header class="w-full max-w-md mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" sizes="6rem" />
          <span class="font-label text-label-sm text-ink-secondary" data-design-text-token="label-sm">Support</span>
        </div>
        <a href="/support/login" class="font-label text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
          Back to sign in
        </a>
      </header>
    
      <main class="w-full max-w-md mx-auto px-page-margin py-gutter-md flex-1 flex flex-col justify-center gap-gutter-md">
        <section data-step-flow="{{ request()->routeIs('password.reset') ? 'reset' : 'request' }}" class="w-full bg-surface text-on-surface rounded-md border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
    
          <!-- Step 1: Request Signed Reset Link -->
          <div id="sup-forgot-step-1" data-step="request" @if (request()->routeIs('password.reset')) hidden @endif class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Reset support password</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Enter your staff email to receive a signed password reset link.
              </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" id="sup-req-form" class="flex flex-col gap-gutter-md">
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
                <label for="sup-rec-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Staff email</label>
                <input id="sup-rec-email" name="email" type="email" required value="{{ old('email', request()->query('email')) }}" placeholder="name&#64;kachei.bd" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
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
          <div id="sup-forgot-step-2" data-step="reset" @unless (request()->routeIs('password.reset')) hidden @endunless class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Choose a new password</h2>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Pick a new password for your support account.
              </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" id="sup-reset-form" class="flex flex-col gap-gutter-md">
              @csrf

              <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <div class="flex flex-col gap-gutter-xs">
                <label for="sup-reset-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Staff email</label>
                <input id="sup-reset-email" name="email" type="email" required value="{{ old('email', request()->query('email')) }}" placeholder="name&#64;kachei.bd" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="sup-new-pw1" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">New password</label>
                <input id="sup-new-pw1" name="password" type="password" autocomplete="new-password" required placeholder="At least 10 characters" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <label for="sup-new-pw2" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm new password</label>
                <input id="sup-new-pw2" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Re-enter password" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                <span data-design-text-token="label-lg">Save new password</span>
              </button>
            </form>
          </div>
        </section>
    
        <!-- Admin MFA-Only Reset Guidance -->
        <aside class="w-full bg-surface-secondary border border-outline rounded-sm p-gutter-md flex items-start gap-gutter-sm">
          <span class="material-symbols-outlined text-primary text-title-md shrink-0 mt-0.5" aria-hidden="true">support_agent</span>
          <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
            Lost your authenticator app? An Admin can reset just your MFA factor from the Admin dashboard without recreating your account.
          </p>
        </aside>
      </main>
    
      <footer class="w-full max-w-md mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
          Kachei Support Portal · Dhaka Ops
        </p>
      </footer>
</x-support.layouts.app>
