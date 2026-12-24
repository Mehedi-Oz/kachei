@extends('layouts.auth', [
    'title' => 'Two-factor authentication | Kachei',
    'body' => 'bg-sand-paper text-on-sand-paper',
    'page' => 'two-factor-challenge',
])

@section('content')
<header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
    <a href="/"
      class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
      <x-brand-logo class="h-6 w-auto" sizes="6rem" />
    </a>

    <a href="{{ route('login') }}"
      class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary hover:underline min-h-[44px]"
      data-design-text-token="label-md">
      <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
      <span>Back to sign in</span>
    </a>
  </header>

  <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
    <div
      class="w-full max-w-lg mx-auto bg-surface text-on-surface rounded-lg border border-outline-variant p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

      <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-md text-on-surface text-balance" data-design-text-token="headline-md">
          Two-factor authentication
        </h1>
        <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
          Enter the 6-digit code from your authenticator app, or use one of your recovery codes.
        </p>
      </div>

      <form method="POST" action="{{ route('two-factor.login.store') }}" class="flex flex-col gap-gutter-md">
        @csrf

        @if ($errors->any())
        <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm"
          role="alert" data-design-text-token="body-sm">
          {{ $errors->first() }}
        </p>
        @endif

        <label class="flex flex-col gap-gutter-xs">
          <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Authentication code</span>
          <input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" required
            placeholder="123456"
            class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface tabular-nums placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
        </label>

        <button type="submit"
          class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
          Verify code
        </button>
      </form>

      <details class="border-t border-outline-variant pt-gutter-md">
        <summary class="font-label text-label-md text-primary hover:underline cursor-pointer min-h-[44px] inline-flex items-center" data-design-text-token="label-md">
          Use a recovery code instead
        </summary>

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="flex flex-col gap-gutter-md pt-gutter-md mt-gutter-sm">
          @csrf

          <label class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Recovery code</span>
            <input id="recovery_code" name="recovery_code" type="text" autocomplete="one-time-code" required
              placeholder="Enter a recovery code"
              class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
          </label>

          <button type="submit"
            class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full border border-outline bg-surface text-on-surface font-label text-label-lg transition-colors duration-state-change hover:bg-surface-secondary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
            Use recovery code
          </button>
        </form>
      </details>
    </div>
  </main>

  <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
    <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
      Dhaka, Bangladesh – Support: +880 1700-000000
    </p>
  </footer>
@endsection
