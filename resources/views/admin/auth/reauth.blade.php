<x-admin.layouts.app title="Session locked | Kachei" body="bg-primary-deep text-on-primary-deep relative">
    <!-- Muted Background Console Context (Non-interactive while locked) -->
      <div class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg opacity-25 pointer-events-none select-none flex flex-col gap-gutter-lg" aria-hidden="true">
        <div class="flex items-center justify-between border-b border-leaf pb-gutter-md">
          <x-brand.logo class="h-6 w-auto" tone="light" sizes="6rem" />
          <span class="font-label text-label-sm text-on-primary-deep" data-design-text-token="label-sm">tariqul&#64;kachei.bd</span>
        </div>
        <div class="grid grid-cols-3 gap-gutter-md">
          <div class="bg-primary rounded-sm border border-leaf p-gutter-md">
            <span class="font-label text-label-sm text-on-primary-deep" data-design-text-token="label-sm">Verification Queue</span>
            <p class="font-headline text-headline-lg text-on-primary-deep tabular-nums" data-design-text-token="headline-lg">18</p>
          </div>
          <div class="bg-primary rounded-sm border border-leaf p-gutter-md">
            <span class="font-label text-label-sm text-on-primary-deep" data-design-text-token="label-sm">Payout Approvals</span>
            <p class="font-headline text-headline-lg text-on-primary-deep tabular-nums" data-design-text-token="headline-lg">7</p>
          </div>
          <div class="bg-primary rounded-sm border border-leaf p-gutter-md">
            <span class="font-label text-label-sm text-on-primary-deep" data-design-text-token="label-sm">Audit Events (24h)</span>
            <p class="font-headline text-headline-lg text-on-primary-deep tabular-nums" data-design-text-token="headline-lg">142</p>
          </div>
        </div>
      </div>
    
      <!-- Centered Idle Re-authentication Modal -->
      <main class="fixed inset-0 z-20 flex items-center justify-center px-page-margin py-gutter-lg bg-primary-deep/80">
        <section role="dialog" aria-modal="true" aria-labelledby="idle-title" class="w-full max-w-md bg-surface text-on-surface rounded-sm border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
          <div class="flex items-start gap-gutter-sm">
            <div class="w-10 h-10 rounded-sm bg-surface-secondary border border-outline text-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">lock_clock</span>
            </div>
            <div class="flex flex-col gap-gutter-xs">
              <h1 id="idle-title" class="font-headline text-headline-sm text-on-surface" data-design-text-token="headline-sm">
                Session locked for inactivity
              </h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty tabular-nums" data-design-text-token="body-sm">
                No activity for 20 minutes. Re-enter your authenticator code to resume as <span class="font-label text-on-surface">tariqul&#64;kachei.bd</span>.
              </p>
            </div>
          </div>
    
          <form method="POST" action="{{ route('password.confirm.store') }}" id="idle-reauth-form" class="flex flex-col gap-gutter-md">
            @csrf

            @if ($errors->any())
              <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                {{ $errors->first() }}
              </p>
            @endif

            <div class="flex flex-col gap-gutter-xs">
              <label for="idle-password" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Account password</label>
              <input id="idle-password" name="password" type="password" autocomplete="current-password" required placeholder="Re-enter your password" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
            </div>

            <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
              <span data-design-text-token="label-lg">Unlock session</span>
            </button>
          </form>

          <div class="pt-gutter-sm border-t border-outline-variant flex items-center justify-between gap-gutter-sm">
            <span class="font-body text-body-sm text-muted" data-design-text-token="body-sm">Not Tariqul?</span>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="font-label text-label-md text-primary hover:underline" data-design-text-token="label-md">
                Sign out &amp; switch account
              </button>
            </form>
          </div>
        </section>
      </main>
</x-admin.layouts.app>
