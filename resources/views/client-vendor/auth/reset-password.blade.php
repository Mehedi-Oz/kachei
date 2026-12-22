<x-client-vendor.layouts.app title="Set a new password | Kachei" body="bg-sand-paper text-on-sand-paper"
  page="reset-password">
  <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
    <a href="/"
      class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
      <x-brand.logo class="h-6 w-auto" sizes="6rem" />
    </a>
  </header>

  <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
    <div
      class="w-full max-w-lg mx-auto bg-surface text-on-surface rounded-lg border border-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

      <div>
        <a href="{{ route('login') }}"
          class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:underline min-h-[44px]"
          data-design-text-token="label-md">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
          <span>Back to sign in</span>
        </a>
      </div>

      <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-md text-on-surface text-balance" data-design-text-token="headline-md">
          Set a new password
        </h1>
        <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
          Choose a new password for your Kachei account.
        </p>
      </div>

      <form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-gutter-md">
        @csrf

        <input type="hidden" name="token" value="{{ $token ?? request()->route('token') }}">

        @if ($errors->any())
        <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm"
          role="alert" data-design-text-token="body-sm">
          {{ $errors->first() }}
        </p>
        @endif

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Email address</span>
          <input name="email" type="email" autocomplete="username" required
            value="{{ old('email', $email ?? request()->query('email')) }}" placeholder="name@email.com"
            class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">New password</span>
          <input id="new-password" name="password" type="password" autocomplete="new-password" required
            placeholder="At least 8 characters"
            class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
        </label>

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm new
            password</span>
          <input id="confirm-password" name="password_confirmation" type="password" autocomplete="new-password" required
            placeholder="Re-enter new password"
            class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
        </label>

        <button type="submit"
          class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
          Save new password
        </button>
      </form>
    </div>
  </main>

  <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
    <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
      Dhaka, Bangladesh · Support: +880 1700-000000
    </p>
  </footer>
</x-client-vendor.layouts.app>
