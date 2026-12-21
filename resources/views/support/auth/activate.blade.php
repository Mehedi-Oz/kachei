<x-support.layouts.app title="Activate your account | Kachei" body="bg-sand-paper text-on-sand-paper">
    <!-- Workspace Header -->
      <header class="w-full max-w-lg mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" sizes="6rem" />
          <span class="font-label text-label-sm text-ink-secondary" data-design-text-token="label-sm">Support</span>
        </div>
        <span class="font-label text-label-sm text-ink-secondary bg-surface-secondary border border-outline px-gutter-sm py-1 rounded-sm tabular-nums" data-design-text-token="label-sm">
          Invite expires in 70h
        </span>
      </header>
    
      <main class="w-full max-w-lg mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
        <section class="w-full bg-surface text-on-surface rounded-md border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">
          <div class="flex flex-col gap-gutter-xs">
            <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Activate your support account</h1>
            <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
              Confirm your name, set a password, and choose whether to enroll an authenticator app now or after your first shift.
            </p>
          </div>
    
          <!-- Invited Staff Summary -->
          <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md grid grid-cols-2 gap-gutter-sm">
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Staff email</span>
              <span class="font-label text-label-md text-on-surface-secondary" data-design-text-token="label-md">rashed&#64;kachei.bd</span>
            </div>
            <div class="flex flex-col">
              <span class="font-label text-label-sm text-muted" data-design-text-token="label-sm">Role tier</span>
              <span class="font-label text-label-md text-on-surface-secondary" data-design-text-token="label-md">Support Moderator</span>
            </div>
          </div>
    
          <form id="sup-activate-form" class="flex flex-col gap-gutter-md" novalidate>
            <div class="flex flex-col gap-gutter-xs">
              <label for="sup-name" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Full name</label>
              <input id="sup-name" type="text" value="Rashedul Karim" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
            </div>
    
            <div class="flex flex-col gap-gutter-xs">
              <label for="sup-pw1" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Set password</label>
              <input id="sup-pw1" type="password" placeholder="At least 10 characters" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
            </div>
    
            <div class="flex flex-col gap-gutter-xs">
              <label for="sup-pw2" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm password</label>
              <input id="sup-pw2" type="password" placeholder="Re-enter password" class="w-full min-h-[44px] px-gutter-md py-2 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
            </div>
    
            <!-- Optional MFA Choice (Encouraged, not forced on day 1) -->
            <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md flex flex-col gap-gutter-sm">
              <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Two-step verification (MFA)</span>
                <span class="font-label text-label-sm text-primary" data-design-text-token="label-sm">Recommended</span>
              </div>
    
              <label class="flex items-center gap-gutter-sm cursor-pointer">
                <input type="radio" name="mfa_choice" value="now" checked class="h-4 w-4 border-outline text-primary focus:ring-primary">
                <span class="font-body text-body-sm text-on-surface-secondary" data-design-text-token="body-sm">
                  Set up authenticator app now
                </span>
              </label>
    
              <label class="flex items-center gap-gutter-sm cursor-pointer">
                <input type="radio" name="mfa_choice" value="later" class="h-4 w-4 border-outline text-primary focus:ring-primary">
                <span class="font-body text-body-sm text-ink-secondary" data-design-text-token="body-sm">
                  Remind me after my first shift (unless required by an Admin)
                </span>
              </label>
            </div>
    
            <p id="sup-act-err" hidden class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
              Enter your name and matching passwords of at least 10 characters.
            </p>
    
            <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
              <span data-design-text-token="label-lg">Activate support account</span>
            </button>
    
            <p id="sup-act-ok" data-step-confirm hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm">
              Support account activated — routing to your shift queue.
            </p>
          </form>
        </section>
      </main>
    
      <footer class="w-full max-w-lg mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-design-text-token="body-sm">
          Kachei Support Portal · Invite-only staff onboarding
        </p>
      </footer>
</x-support.layouts.app>
