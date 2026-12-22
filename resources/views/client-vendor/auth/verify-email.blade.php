<x-client-vendor.layouts.app title="Verify your email | Kachei" body="bg-sand-paper text-on-sand-paper"
  page="verify-email">
  <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
    <a href="/"
      class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
      <x-brand.logo class="h-6 w-auto" sizes="6rem" />
    </a>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit" class="font-label text-label-md text-primary hover:underline min-h-[44px] px-gutter-sm">
        Sign out
      </button>
    </form>
  </header>

  <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
    <div
      class="w-full max-w-lg mx-auto bg-surface text-on-surface rounded-lg border border-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

      <div class="w-11 h-11 rounded-full bg-accent-soft text-on-accent-soft flex items-center justify-center">
        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">mark_email_unread</span>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-md text-on-surface text-balance" data-design-text-token="headline-md">
          Verify your email address
        </h1>
        <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
          We sent a verification link to
          <span class="font-label text-on-surface">{{ auth()->user()->email }}</span>.
          Open it to finish setting up your account.
        </p>
      </div>

      @if (session('status') === 'verification-link-sent')
      <p class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" role="status"
        data-design-text-token="body-sm">
        A fresh verification link is on its way.
      </p>
      @endif

      <form method="POST" action="{{ route('verification.send') }}" class="flex flex-col gap-gutter-md">
        @csrf

        <button type="submit"
          class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
          Resend verification link
        </button>
      </form>

      <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
        Wrong address? Update it from your account settings after signing in.
      </p>
    </div>
  </main>

  <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
    <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
      Dhaka, Bangladesh · Support: +880 1700-000000
    </p>
  </footer>
</x-client-vendor.layouts.app>
