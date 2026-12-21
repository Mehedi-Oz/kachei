<x-support.layouts.app title="Support sign in | Kachei" body="bg-sand-paper text-on-sand-paper">
    <!-- Workspace Header -->
      <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" sizes="6rem" />
          <span class="font-label text-label-sm text-ink-secondary" data-design-text-token="label-sm">Support</span>
        </div>
        <span class="font-label text-label-sm text-ink-secondary bg-surface-secondary border border-outline px-gutter-sm py-1 rounded-sm" data-design-text-token="label-sm">
          Internal Workspace
        </span>
      </header>
    
      <!-- Two-Pane Workspace Auth Shell -->
      <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
        <div class="w-full bg-surface text-on-surface rounded-md border border-outline overflow-hidden grid grid-cols-1 lg:grid-cols-12">
    
          <!-- Left: Support Form Pane -->
          <section class="lg:col-span-6 p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg bg-surface">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Support desk sign in</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Invite-only staff access for moderation, verification queues, and booking support.
              </p>
            </div>
    
            <form method="POST" action="{{ route('login.store') }}" id="support-signin-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <div class="flex flex-col gap-gutter-xs">
                <label for="sup-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Staff email</label>
                <input id="sup-email" name="email" type="email" autocomplete="username" required value="{{ old('email') }}" placeholder="name&#64;kachei.bd" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <label for="sup-password" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password</label>
                  <a href="{{ route('support.password.request') }}" class="font-label text-label-sm text-primary hover:underline" data-design-text-token="label-sm">
                    Forgot password?
                  </a>
                </div>
                <div class="relative">
                  <input id="sup-password" name="password" type="password" autocomplete="current-password" required placeholder="Enter password" class="w-full min-h-[44px] pl-gutter-md pr-12 py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                  <button type="button" id="toggle-sup-pw" data-password-toggle="sup-password" aria-label="Show password" class="absolute inset-y-0 right-0 px-gutter-md inline-flex items-center justify-center text-muted hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-sm">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <!-- Shift-Friendly Remember Option -->
              <label class="inline-flex items-center gap-gutter-sm cursor-pointer select-none min-h-[44px]">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded-sm border-outline text-primary focus:ring-primary">
                <span class="font-body text-body-sm text-ink-secondary" data-design-text-token="body-sm">Stay signed in on this device for this shift (8h)</span>
              </label>

              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-design-text-token="label-lg">Sign in</span>
              </button>
            </form>
          </section>
    
          <!-- Right: Live "Today" Ops Snapshot Pane (No photography, no quotes) -->
          <aside class="lg:col-span-6 bg-surface-secondary text-on-surface-secondary border-t lg:border-t-0 lg:border-l border-outline p-gutter-lg sm:p-gutter-xl flex flex-col justify-between gap-gutter-lg">
            <div class="flex flex-col gap-gutter-md">
              <div class="flex items-center justify-between gap-gutter-sm border-b border-outline pb-gutter-sm">
                <div class="flex items-center gap-gutter-xs">
                  <span class="material-symbols-outlined text-primary text-title-md" aria-hidden="true">monitoring</span>
                  <h2 class="font-headline text-title-lg text-on-surface-secondary" data-design-text-token="title-lg">Today · Ops Snapshot</h2>
                </div>
                <span class="font-label text-label-sm text-ink-secondary tabular-nums" data-design-text-token="label-sm">Shift: 09:00–17:00 (Dhaka)</span>
              </div>
    
              <!-- Dense Operational Metrics -->
              <div class="flex flex-col gap-gutter-sm">
                <div class="bg-surface border border-outline rounded-sm p-gutter-md flex items-center justify-between gap-gutter-md">
                  <div class="flex flex-col">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Verification docs pending</span>
                    <span class="font-body text-body-sm text-muted" data-design-text-token="body-sm">NID &amp; trade license checks</span>
                  </div>
                  <span class="font-headline text-headline-md text-primary tabular-nums" data-design-text-token="headline-md">12</span>
                </div>
    
                <div class="bg-surface border border-outline rounded-sm p-gutter-md flex items-center justify-between gap-gutter-md">
                  <div class="flex flex-col">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Disputes awaiting response</span>
                    <span class="font-body text-body-sm text-danger font-label" data-design-text-token="body-sm">2 overdue past SLA</span>
                  </div>
                  <span class="font-headline text-headline-md text-danger tabular-nums" data-design-text-token="headline-md">4</span>
                </div>
    
                <div class="bg-surface border border-outline rounded-sm p-gutter-md flex items-center justify-between gap-gutter-md">
                  <div class="flex flex-col">
                    <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Unread booking chats</span>
                    <span class="font-body text-body-sm text-warning font-label" data-design-text-token="body-sm">3 flagged urgent</span>
                  </div>
                  <span class="font-headline text-headline-md text-warning tabular-nums" data-design-text-token="headline-md">9</span>
                </div>
              </div>
            </div>
    
            <div class="bg-surface border border-outline rounded-sm p-gutter-md flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-ink-secondary text-title-md shrink-0 mt-0.5" aria-hidden="true">info</span>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Scoped to moderation and ticket queues. Platform-wide settings and payout approvals are restricted to Admin.
              </p>
            </div>
          </aside>
        </div>
      </main>
    
      <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
          Kachei Support Portal · Dhaka Ops · All sign-ins logged
        </p>
      </footer>
</x-support.layouts.app>
