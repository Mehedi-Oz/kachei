<x-admin.layouts.app title="Admin initial setup | Kachei" body="bg-primary-deep text-on-primary-deep">
    <!-- Minimal Internal Header -->
      <header class="w-full max-w-md mx-auto px-page-margin pt-gutter-xl pb-gutter-md flex items-center justify-between">
        <div class="flex items-center gap-gutter-sm">
          <x-brand.logo class="h-6 w-auto" tone="light" sizes="6rem" />
        </div>
        <span class="font-label text-label-sm text-on-primary-deep px-gutter-sm py-1 rounded-sm border border-leaf" data-design-text-token="label-sm">
          One-time
        </span>
      </header>
    
      <main class="w-full max-w-md mx-auto px-page-margin py-gutter-md flex-1 flex flex-col justify-center gap-gutter-md">
        <section data-step-flow="gate" class="w-full bg-surface text-on-surface rounded-sm border border-outline p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg">

          <!-- One-Time Bootstrap Warning -->
          <div class="bg-surface-secondary border border-outline rounded-sm p-gutter-md flex items-start gap-gutter-sm">
            <span class="material-symbols-outlined text-warning text-title-md shrink-0 mt-0.5" aria-hidden="true">warning</span>
            <p class="font-body text-body-sm text-on-surface-secondary text-pretty" data-design-text-token="body-sm">
              This setup link can only be used once. After the first administrator is created, <span class="font-label text-on-surface">/admin/setup</span> is permanently disabled.
            </p>
          </div>
    
          <!-- Step 1: Deploy Setup Code -->
          <div id="setup-gate" data-step="gate" data-step-next="create" class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Bootstrap first admin</h1>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                Enter the one-time setup code printed in the deployment output.
              </p>
            </div>
    
            <form id="setup-code-form" class="flex flex-col gap-gutter-md" novalidate>
              <div class="flex flex-col gap-gutter-xs">
                <label for="setup-code" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Deploy setup code</label>
                <input id="setup-code" type="text" autocomplete="off" spellcheck="false" placeholder="KACHEI-BOOT-XXXX-XXXX" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md tabular-nums focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <p id="setup-code-err" hidden class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                Invalid or already consumed setup code.
              </p>
    
              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-design-text-token="label-lg">Verify setup code</span>
              </button>
            </form>
          </div>
    
          <!-- Step 2: Create First Admin -->
          <div id="setup-create" data-step="create" hidden class="flex flex-col gap-gutter-lg">
            <div class="flex flex-col gap-gutter-xs">
              <span class="font-label text-label-sm text-success" data-design-text-token="label-sm">Setup code accepted</span>
              <h2 class="font-headline text-headline-md text-on-surface" data-design-text-token="headline-md">Create primary admin</h2>
              <p class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                You will be prompted to enroll an authenticator app immediately after saving.
              </p>
            </div>
    
            <form id="setup-admin-form" class="flex flex-col gap-gutter-md" novalidate>
              <div class="flex flex-col gap-gutter-xs">
                <label for="first-admin-email" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Admin email</label>
                <input id="first-admin-email" type="email" placeholder="founder&#64;kachei.bd" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
              <div class="flex flex-col gap-gutter-xs">
                <label for="first-admin-pw" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Password (12+ characters)</label>
                <input id="first-admin-pw" type="password" placeholder="Create strong password" class="w-full min-h-12 px-gutter-md py-2.5 rounded-sm bg-surface text-on-surface border border-outline placeholder:text-muted font-body text-body-md focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
              </div>
    
              <p id="setup-admin-err" hidden class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                Enter a valid email and a password of at least 12 characters.
              </p>
    
              <button type="submit" class="w-full min-h-12 inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-2.5 rounded-sm bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span data-design-text-token="label-lg">Create account &amp; disable setup</span>
              </button>
    
              <p id="setup-done" data-step-confirm hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm">
                First admin created. Setup route is now permanently disabled.
              </p>
            </form>
          </div>
        </section>
      </main>
    
      <footer class="w-full max-w-md mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-on-primary-deep" data-design-text-token="body-sm">
          Kachei Deployment Bootstrap · Dhaka
        </p>
      </footer>
</x-admin.layouts.app>
