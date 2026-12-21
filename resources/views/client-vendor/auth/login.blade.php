<x-client-vendor.layouts.app title="Sign in | Kachei" body="bg-sand-paper text-on-sand-paper" page="sign-in">
    <!-- Minimal Auth Header -->
      <header class="w-full max-w-5xl mx-auto px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between">
        <a href="/" class="inline-flex items-center rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
          <x-brand.logo class="h-6 w-auto" sizes="6rem" />
        </a>
    
        <!-- Bilingual Toggle -->
        <div class="inline-flex items-center rounded-full bg-surface-secondary border border-outline-variant p-1" role="group" aria-label="Language switcher">
          <button type="button" data-lang-btn="en" class="px-gutter-sm py-1 rounded-full bg-surface text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">EN</button>
          <button type="button" data-lang-btn="bn" class="px-gutter-sm py-1 rounded-full text-muted hover:text-on-surface font-label text-label-sm transition-colors duration-state-change" data-design-text-token="label-sm">বাংলা</button>
        </div>
      </header>
    
      <!-- Two-Pane Auth Shell -->
      <main class="w-full max-w-5xl mx-auto px-page-margin py-gutter-md flex-1 flex items-center">
        <div class="w-full bg-surface text-on-surface rounded-lg border border-outline-variant overflow-hidden grid grid-cols-1 lg:grid-cols-12">
    
          <!-- Left: Form Pane -->
          <section class="lg:col-span-6 p-gutter-lg sm:p-gutter-xl flex flex-col gap-gutter-lg bg-surface">
    
            <!-- Role Toggle (Pill Segmented Control) -->
            <div class="grid grid-cols-2 rounded-full bg-surface-secondary border border-outline-variant p-1 gap-gutter-xs" role="group" aria-label="Account role">
              <button type="button" data-role-btn="customer" aria-pressed="true" class="min-h-[44px] px-gutter-md py-2 rounded-full bg-secondary text-on-secondary font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary" data-i18n="role_customer" data-design-text-token="label-md">
                I&#39;m a Customer
              </button>
              <button type="button" data-role-btn="vendor" aria-pressed="false" class="min-h-[44px] px-gutter-md py-2 rounded-full text-ink-secondary hover:text-on-surface font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary" data-i18n="role_vendor" data-design-text-token="label-md">
                I&#39;m a Vendor
              </button>
            </div>
    
            <!-- Mode Tabs (Sign in / Create account) -->
            <div class="grid grid-cols-2 border-b border-outline-variant" role="tablist" aria-label="Authentication mode">
              <a href="/login" role="tab" aria-selected="true" class="min-h-[44px] flex items-center justify-center border-b-2 border-secondary text-on-surface font-label text-label-lg" data-i18n="tab_signin" data-design-text-token="label-lg">
                Sign in
              </a>
              <a href="/register" id="mode-register-link" role="tab" aria-selected="false" class="min-h-[44px] flex items-center justify-center border-b-2 border-transparent text-muted hover:text-on-surface font-label text-label-lg transition-colors duration-state-change" data-i18n="tab_register" data-design-text-token="label-lg">
                Create account
              </a>
            </div>
    
            <!-- Heading & Role Orientation -->
            <div class="flex flex-col gap-gutter-xs">
              <h1 class="font-headline text-headline-md text-on-surface text-balance" data-i18n="signin_title" data-design-text-token="headline-md">
                Welcome back
              </h1>
              <p id="role-hint" class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="signin_sub_customer" data-i18n-vendor="signin_sub_vendor" data-design-text-token="body-sm">
                Sign in to book verified local services in Dhaka.
              </p>
            </div>
    
            <!-- Sign In Form -->
            <form method="POST" action="{{ route('login.store') }}" id="signin-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <!-- Email or Phone -->
              <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface" data-i18n="label_identifier" data-design-text-token="label-md">Email or phone number</span>
                <input id="signin-identifier" name="email" type="text" autocomplete="username" value="{{ old('email') }}" required placeholder="+880 1712-345678 or name&#64;email.com" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
              </label>

              <!-- Password with Show/Hide & Forgot Password -->
              <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between gap-gutter-sm">
                  <label for="signin-password" class="font-label text-label-md text-on-surface" data-i18n="label_password" data-design-text-token="label-md">Password</label>
                  <a href="{{ route('password.request') }}" id="forgot-link" class="font-label text-label-sm text-primary hover:underline" data-i18n="link_forgot" data-design-text-token="label-sm">
                    Forgot password?
                  </a>
                </div>
                <div class="relative flex items-center">
                  <input id="signin-password" name="password" type="password" autocomplete="current-password" required placeholder="Enter your password" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface pl-gutter-md pr-12 py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                  <button type="button" id="toggle-password-btn" data-password-toggle="signin-password" aria-label="Show password" class="absolute right-2 w-9 h-9 inline-flex items-center justify-center rounded-sm text-muted hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                  </button>
                </div>
              </div>

              <!-- Remember Me -->
              <label class="inline-flex items-center gap-gutter-sm cursor-pointer min-h-[44px]">
                <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-outline text-secondary focus:ring-secondary">
                <span class="font-body text-body-sm text-ink-secondary" data-i18n="label_remember" data-design-text-token="body-sm">Keep me signed in on this device</span>
              </label>
    
              <!-- Primary Submit -->
              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" id="signin-submit-btn" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span id="signin-btn-text" data-i18n="btn_signin_customer" data-i18n-vendor="btn_signin_vendor" data-design-text-token="label-lg">Sign in as customer</span>
              </button>
    
              <p id="signin-success" hidden class="font-body text-body-sm text-success bg-accent-soft px-gutter-md py-2.5 rounded-sm" data-design-text-token="body-sm"></p>
            </form>
    
            <!-- Bottom Switch Prompt -->
            <p class="text-center font-body text-body-sm text-ink-secondary">
              <span data-i18n="new_to_kachei" data-design-text-token="body-sm">New to Kachei?</span>
              <a href="/register" id="bottom-register-link" class="font-label text-label-md text-primary hover:underline ml-1" data-i18n="link_create_account" data-design-text-token="label-md">
                Create an account
              </a>
            </p>
    
            <!-- Mobile Collapsible Content Disclosure (< 1024px) -->
            <details class="group lg:hidden border-t border-outline-variant pt-gutter-md">
              <summary class="flex items-center justify-between gap-gutter-sm cursor-pointer list-none min-h-[44px] font-label text-label-md text-primary">
                <span id="mobile-disclosure-title" data-i18n="pane_customer.mobTitle" data-i18n-vendor="pane_vendor.mobTitle" data-design-text-token="label-md">Why join as a customer?</span>
                <span class="material-symbols-outlined text-title-md transition-transform duration-state-change group-open:rotate-180" aria-hidden="true">expand_more</span>
              </summary>
              <div class="pt-gutter-sm flex flex-col gap-gutter-sm">
                <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-ink-secondary">
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b1" data-i18n="pane_customer.b1" data-i18n-vendor="pane_vendor.b1" data-design-text-token="body-sm">Search verified electricians, plumbers, tutors and more near you</span></li>
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b2" data-i18n="pane_customer.b2" data-i18n-vendor="pane_vendor.b2" data-design-text-token="body-sm">Upfront pricing with itemised digital invoices</span></li>
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b3" data-i18n="pane_customer.b3" data-i18n-vendor="pane_vendor.b3" data-design-text-token="body-sm">Only real, verified bookings can leave a review</span></li>
                </ul>
                <p id="mob-quote" class="font-body text-body-sm text-ink-secondary bg-surface-secondary rounded-sm p-gutter-sm" data-design-text-token="body-sm">&#34;Our AC was fixed same afternoon, no surprises on price.&#34; — Nusrat, Dhanmondi</p>
              </div>
            </details>
          </section>
    
          <!-- Right: Toggle-Aware Content Pane (Desktop >= 1024px) -->
          <aside class="hidden lg:flex lg:col-span-6 bg-accent-soft text-on-accent-soft border-l border-outline-variant p-gutter-xl flex-col justify-between gap-gutter-lg">
            <div data-role-pane="customer" class="flex flex-col gap-gutter-md">
              <div class="rounded-md overflow-hidden border border-outline-variant bg-surface">
                <img id="pane-photo" data-pane="customer" data-pane-field="photo" src="/assets/client-vendor/images/stitch/image_1.png" alt="Dhaka homeowner welcoming a verified Kachei technician" class="w-full aspect-[16/9] object-cover">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <h2 id="pane-headline" data-pane="customer" data-pane-field="headlineHtml" data-i18n-html="pane_customer.headlineHtml" class="font-display text-headline-lg text-on-accent-soft text-balance" data-design-text-token="headline-lg">
                  Good help. <em class="italic text-primary">Close to home.</em>
                </h2>
              </div>

              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b1" data-i18n="pane_customer.b1" data-design-text-token="body-md">Search verified electricians, plumbers, tutors and more near you</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b2" data-i18n="pane_customer.b2" data-design-text-token="body-md">Upfront pricing with itemised digital invoices</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b3" data-i18n="pane_customer.b3" data-design-text-token="body-md">Only real, verified bookings can leave a review</span>
                </li>
              </ul>
            </div>

            <div hidden data-role-pane="vendor" class="flex flex-col gap-gutter-md">
              <div class="rounded-md overflow-hidden border border-outline-variant bg-surface">
                <img data-pane="vendor" data-pane-field="photo" src="/assets/client-vendor/images/stitch/signin_1.png" alt="Verified Kachei service professional in Dhaka" class="w-full aspect-[16/9] object-cover">
              </div>

              <div class="flex flex-col gap-gutter-xs">
                <h2 data-pane="vendor" data-pane-field="headlineHtml" data-i18n-html="pane_vendor.headlineHtml" class="font-display text-headline-lg text-on-accent-soft text-balance" data-design-text-token="headline-lg">
                  Steady local work, <em class="italic text-primary">direct to your phone.</em>
                </h2>
              </div>

              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b1" data-design-text-token="body-md">Receive job requests from nearby Dhaka neighbourhoods</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b2" data-design-text-token="body-md">Clear job scopes with direct BDT payouts after completion</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b3" data-design-text-token="body-md">Build trust with verified NID badges and real customer reviews</span>
                </li>
              </ul>
            </div>
    
            <div class="flex flex-col gap-gutter-md">
              <!-- Trust Stat Strip -->
              <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-xs pt-gutter-sm border-t border-outline">
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                  <span id="pane-t1" data-i18n="pane_customer.t1" data-i18n-vendor="pane_vendor.t1" data-design-text-token="label-md">Verified professionals</span>
                </span>
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">receipt_long</span>
                  <span id="pane-t2" data-i18n="pane_customer.t2" data-i18n-vendor="pane_vendor.t2" data-design-text-token="label-md">Upfront, transparent rates</span>
                </span>
              </div>
    
              <!-- Quote Card -->
              <blockquote class="bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                <p id="pane-quote" data-i18n="pane_customer.quote" data-i18n-vendor="pane_vendor.quote" class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                  &#34;Our AC was fixed same afternoon, no surprises on price.&#34;
                </p>
                <footer id="pane-author" data-i18n="pane_customer.author" data-i18n-vendor="pane_vendor.author" class="font-label text-label-sm text-muted" data-design-text-token="label-sm">
                  Nusrat · Dhanmondi
                </footer>
              </blockquote>
            </div>
          </aside>
        </div>
      </main>
    
      <footer class="w-full max-w-5xl mx-auto px-page-margin py-gutter-lg text-center">
        <p class="font-body text-body-sm text-muted" data-i18n="footer_note" data-design-text-token="body-sm">
          Dhaka, Bangladesh · Support: +880 1700-000000
        </p>
      </footer>
</x-client-vendor.layouts.app>
