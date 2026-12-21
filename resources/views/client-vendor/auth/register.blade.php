<x-client-vendor.layouts.app title="Create account | Kachei" body="bg-sand-paper text-on-sand-paper" page="create-account">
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
    
            <!-- Role Toggle (Functional on Register: sets account role) -->
            <div class="grid grid-cols-2 rounded-full bg-surface-secondary border border-outline-variant p-1 gap-gutter-xs" role="group" aria-label="Account role">
              <button type="button" data-role-btn="customer" aria-pressed="true" class="min-h-[44px] px-gutter-md py-2 rounded-full bg-secondary text-on-secondary font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary" data-i18n="role_customer" data-design-text-token="label-md">
                I&#39;m a Customer
              </button>
              <button type="button" data-role-btn="vendor" aria-pressed="false" class="min-h-[44px] px-gutter-md py-2 rounded-full text-ink-secondary hover:text-on-surface font-label text-label-md transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary" data-i18n="role_vendor" data-design-text-token="label-md">
                I&#39;m a Vendor
              </button>
            </div>
    
            <!-- Mode Tabs -->
            <div class="grid grid-cols-2 border-b border-outline-variant" role="tablist" aria-label="Authentication mode">
              <a href="/login" id="mode-signin-link" role="tab" aria-selected="false" class="min-h-[44px] flex items-center justify-center border-b-2 border-transparent text-muted hover:text-on-surface font-label text-label-lg transition-colors duration-state-change" data-i18n="tab_signin" data-design-text-token="label-lg">
                Sign in
              </a>
              <a href="/register" role="tab" aria-selected="true" class="min-h-[44px] flex items-center justify-center border-b-2 border-secondary text-on-surface font-label text-label-lg" data-i18n="tab_register" data-design-text-token="label-lg">
                Create account
              </a>
            </div>
    
            <!-- Heading -->
            <div class="flex flex-col gap-gutter-xs">
              <h1 id="register-heading" class="font-headline text-headline-md text-on-surface text-balance" data-i18n="reg_title_customer" data-i18n-vendor="reg_title_vendor" data-design-text-token="headline-md">
                Create your account
              </h1>
              <p id="register-sub" class="font-body text-body-sm text-ink-secondary text-pretty" data-i18n="reg_sub_customer" data-i18n-vendor="reg_sub_vendor" data-design-text-token="body-sm">
                Quick sign-up — browse and book verified local pros in minutes.
              </p>
            </div>
    
            <!-- Registration Form -->
            <form method="POST" action="{{ route('register.store') }}" id="register-form" class="flex flex-col gap-gutter-md">
              @csrf

              @if ($errors->any())
                <p class="font-body text-body-sm text-danger bg-surface-secondary border border-outline px-gutter-md py-2.5 rounded-sm" role="alert" data-design-text-token="body-sm">
                  {{ $errors->first() }}
                </p>
              @endif

              <!-- Full Name / Business Name -->
              <label data-component-id="input-field-text" data-component-type="input-field" data-component-variant="text" class="flex flex-col gap-gutter-xs">
                <span id="name-label" class="font-label text-label-md text-on-surface" data-i18n="label_name_customer" data-i18n-vendor="label_name_vendor" data-design-text-token="label-md">Full name</span>
                <input id="reg-name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}" placeholder="e.g. Nusrat Jahan" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
              </label>

              <!-- Email or Phone -->
              <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface" data-i18n="label_identifier" data-design-text-token="label-md">Email or phone number</span>
                <input id="reg-identifier" name="email" type="text" autocomplete="username" required value="{{ old('email') }}" placeholder="+880 1712-345678 or name&#64;email.com" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                <span class="font-body text-body-sm text-muted" data-i18n="hint_identifier" data-design-text-token="body-sm">You can add the other later in settings.</span>
              </label>

              <!-- Vendor-only Fields (Primary Service Category & Area of Operation) -->
              <div id="vendor-fields" data-role-only="vendor" hidden class="flex flex-col gap-gutter-md">
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_category" data-design-text-token="label-md">Primary service category</span>
                  <select id="reg-category" name="service_category" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                    <option value="Electrician">Electrician</option>
                    <option value="Plumber">Plumber</option>
                    <option value="AC &amp; Appliance Repair">AC &amp; Appliance Repair</option>
                    <option value="Home Cleaning">Home Cleaning</option>
                    <option value="Home Tutoring">Home Tutoring</option>
                    <option value="Mechanic">Mechanic</option>
                    <option value="Painter">Painter</option>
                    <option value="Carpenter">Carpenter</option>
                    <option value="Pest Control">Pest Control</option>
                    <option value="Home Shifting">Home Shifting</option>
                  </select>
                </label>
    
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_vendor_area" data-design-text-token="label-md">City / area of operation</span>
                  <select id="reg-vendor-area" name="service_area" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                    <option value="Dhanmondi">Dhaka · Dhanmondi</option>
                    <option value="Gulshan &amp; Banani">Dhaka · Gulshan &amp; Banani</option>
                    <option value="Uttara">Dhaka · Uttara</option>
                    <option value="Mirpur">Dhaka · Mirpur</option>
                    <option value="Mohammadpur">Dhaka · Mohammadpur</option>
                    <option value="Bashundhara R/A">Dhaka · Bashundhara R/A</option>
                    <option value="All Dhaka">All Dhaka neighbourhoods</option>
                  </select>
                </label>
              </div>
    
              <!-- Customer-only Optional Area -->
              <div id="customer-area-field" data-role-only="customer" class="flex flex-col gap-gutter-xs">
                <label class="flex flex-col gap-gutter-xs">
                  <span class="font-label text-label-md text-on-surface" data-i18n="label_customer_area" data-design-text-token="label-md">Neighbourhood in Dhaka (optional)</span>
                  <select id="reg-customer-area" name="customer_area" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                    <option value>Choose later</option>
                    <option value="Dhanmondi">Dhanmondi</option>
                    <option value="Gulshan">Gulshan</option>
                    <option value="Banani">Banani</option>
                    <option value="Uttara">Uttara</option>
                    <option value="Mirpur">Mirpur</option>
                    <option value="Mohammadpur">Mohammadpur</option>
                    <option value="Bashundhara">Bashundhara R/A</option>
                  </select>
                </label>
              </div>
    
              <!-- Password -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="reg-password" class="font-label text-label-md text-on-surface" data-i18n="label_password" data-design-text-token="label-md">Password</label>
                <div class="relative flex items-center">
                  <input id="reg-password" name="password" type="password" autocomplete="new-password" required placeholder="At least 8 characters" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface pl-gutter-md pr-12 py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
                  <button type="button" id="toggle-reg-pw" data-password-toggle="reg-password" aria-label="Show password" class="absolute right-2 w-9 h-9 inline-flex items-center justify-center rounded-sm text-muted hover:text-on-surface focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
                  </button>
                </div>
                <p id="pw-strength-hint" class="font-body text-body-sm text-muted" data-i18n="hint_password" data-design-text-token="body-sm">Use 8+ characters with letters and numbers.</p>
              </div>

              <!-- Password Confirmation (required by Fortify) -->
              <div class="flex flex-col gap-gutter-xs">
                <label for="reg-password-confirm" class="font-label text-label-md text-on-surface" data-design-text-token="label-md">Confirm password</label>
                <input id="reg-password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required placeholder="Re-enter password" class="w-full min-h-[44px] rounded-sm border border-outline bg-surface px-gutter-md py-2.5 font-body text-body-md text-on-surface placeholder:text-muted focus:border-secondary focus:outline-none focus:ring-2 focus:ring-secondary">
              </div>

              <!-- Terms & Privacy (+ Vendor Verification Notice) -->
              <label class="flex items-start gap-gutter-sm cursor-pointer pt-gutter-xs">
                <input id="reg-terms" name="terms" type="checkbox" value="1" required @checked(old('terms')) class="mt-1 w-4 h-4 rounded border-outline text-secondary focus:ring-secondary">
                <span class="font-body text-body-sm text-ink-secondary text-pretty">
                  <span data-i18n="terms_base" data-design-text-token="body-sm">I agree to Kachei&#39;s Terms &amp; Privacy Policy.</span>
                  <span id="vendor-terms-note" data-role-only="vendor" hidden data-i18n="terms_vendor" data-design-text-token="body-sm"> I understand my profile and NID/trade documents will be reviewed before I appear in search results.</span>
                </span>
              </label>

              <!-- Primary Submit -->
              <button data-component-id="button-primary" data-component-type="button" data-component-variant="primary" type="submit" class="w-full min-h-[48px] inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-full bg-primary text-on-primary font-label text-label-lg transition-colors duration-state-change ease-state-change hover:bg-primary-deep focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-secondary focus-visible:ring-offset-2 focus-visible:ring-offset-surface">
                <span id="reg-btn-text" data-i18n="btn_reg_customer" data-i18n-vendor="btn_reg_vendor" data-design-text-token="label-lg">Create customer account</span>
              </button>
            </form>
    
            <!-- Bottom Switch Prompt -->
            <p class="text-center font-body text-body-sm text-ink-secondary">
              <span data-i18n="already_account" data-design-text-token="body-sm">Already have an account?</span>
              <a href="/login" id="bottom-signin-link" class="font-label text-label-md text-primary hover:underline ml-1" data-i18n="tab_signin" data-design-text-token="label-md">
                Sign in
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
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b1" data-i18n="pane_customer.b1" data-i18n-vendor="pane_vendor.b1" data-design-text-token="body-sm">Browse and compare before you book — no obligation</span></li>
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b2" data-i18n="pane_customer.b2" data-i18n-vendor="pane_vendor.b2" data-design-text-token="body-sm">Clear rates upfront with easy BDT payments via bKash, Nagad &amp; cards</span></li>
                  <li class="flex items-start gap-gutter-xs"><span class="material-symbols-outlined text-success text-title-md shrink-0" aria-hidden="true">check_circle</span><span id="mob-b3" data-i18n="pane_customer.b3" data-i18n-vendor="pane_vendor.b3" data-design-text-token="body-sm">Bangla and English, built for Bangladesh</span></li>
                </ul>
                <p id="mob-faq" class="font-body text-body-sm text-ink-secondary bg-surface-secondary rounded-sm p-gutter-sm" data-design-text-token="body-sm">Is there a fee to sign up? No — browsing and booking is free for customers.</p>
              </div>
            </details>
          </section>
    
          <!-- Right: Toggle-Aware Content Pane (Desktop >= 1024px) -->
          <aside class="hidden lg:flex lg:col-span-6 bg-accent-soft text-on-accent-soft border-l border-outline-variant p-gutter-xl flex-col justify-between gap-gutter-lg">
            <div data-role-pane="customer" class="flex flex-col gap-gutter-md">
              <div class="rounded-md overflow-hidden border border-outline-variant bg-surface">
                <img id="pane-photo" data-pane="customer" data-pane-field="photo" src="/assets/client-vendor/images/stitch/image_1.png" alt="Dhaka resident browsing Kachei services from home" class="w-full aspect-[16/9] object-cover">
              </div>

              <h2 id="pane-headline" data-pane="customer" data-pane-field="headline" data-i18n="pane_customer.headline" class="font-display text-headline-lg text-on-accent-soft text-balance" data-design-text-token="headline-lg">
                Find verified help, right nearby.
              </h2>

              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b1" data-i18n="pane_customer.b1" data-design-text-token="body-md">Browse and compare before you book — no obligation</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b2" data-i18n="pane_customer.b2" data-design-text-token="body-md">Clear rates upfront with easy BDT payments via bKash, Nagad &amp; cards</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span id="pane-b3" data-i18n="pane_customer.b3" data-design-text-token="body-md">Bangla and English, built for Bangladesh</span>
                </li>
              </ul>
            </div>

            <div hidden data-role-pane="vendor" class="flex flex-col gap-gutter-md">
              <div class="rounded-md overflow-hidden border border-outline-variant bg-surface">
                <img data-pane="vendor" data-pane-field="photo" src="/assets/client-vendor/images/stitch/signin_1.png" alt="Verified Kachei service professional in Dhaka" class="w-full aspect-[16/9] object-cover">
              </div>

              <h2 data-pane="vendor" data-pane-field="headline" data-i18n="pane_vendor.headline" class="font-display text-headline-lg text-on-accent-soft text-balance" data-design-text-token="headline-lg">
                Reach nearby households looking for your skill.
              </h2>

              <ul class="flex flex-col gap-gutter-sm">
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b1" data-design-text-token="body-md">Create your profile in minutes — NID &amp; trade review comes next</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b2" data-design-text-token="body-md">Set clear upfront rates and get paid directly in BDT</span>
                </li>
                <li class="flex items-start gap-gutter-sm font-body text-body-md text-ink-secondary">
                  <span class="material-symbols-outlined text-primary text-title-lg shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                  <span data-i18n="pane_vendor.b3" data-design-text-token="body-md">Manage requests in Bangla or English from your phone</span>
                </li>
              </ul>
            </div>

            <div class="flex flex-col gap-gutter-md">
              <!-- Trust Stat Strip -->
              <div class="flex flex-wrap items-center gap-x-gutter-lg gap-y-gutter-xs pt-gutter-sm border-t border-outline">
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                  <span id="pane-t1" data-design-text-token="label-md">Now live in Dhaka</span>
                </span>
                <span class="inline-flex items-center gap-gutter-xs font-label text-label-md text-primary">
                  <span class="material-symbols-outlined text-title-md" aria-hidden="true">verified_user</span>
                  <span id="pane-t2" data-design-text-token="label-md">100% NID-checked pros</span>
                </span>
              </div>
    
              <!-- Micro-FAQ Card -->
              <div class="bg-surface text-on-surface rounded-md border border-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                <span id="pane-faq-q" class="font-label text-label-md text-primary" data-design-text-token="label-md">Is there a fee to sign up?</span>
                <p id="pane-faq-a" class="font-body text-body-sm text-ink-secondary text-pretty" data-design-text-token="body-sm">
                  No — browsing and booking is free for customers.
                </p>
              </div>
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
