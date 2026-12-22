@props([
    'mode' => 'signin',
])

@php
    $mode = $mode === 'register' ? 'register' : 'signin';
    $isRegister = $mode === 'register';
    $isVendor = request()->query('role') === 'vendor';

    $loginUrl = route('login', [], false);
    $registerUrl = route('register', [], false);
    $roleQuery = $isVendor ? '?role=vendor' : '';

    $customerBullets = $isRegister
        ? [
            'Browse and compare before you book - no obligation',
            'Clear rates upfront with easy BDT payments via bKash, Nagad & cards',
            'Bangla and English, built for Bangladesh',
        ]
        : [
            'Search verified electricians, plumbers, tutors and more near you',
            'Upfront pricing with itemised digital invoices',
            'Only real, verified bookings can leave a review',
        ];

    $vendorBullets = $isRegister
        ? [
            'Create your profile in minutes - NID & trade review comes next',
            'Set clear upfront rates and get paid directly in BDT',
            'Manage requests in Bangla or English from your phone',
        ]
        : [
            'Receive job requests from nearby Dhaka neighbourhoods',
            'Clear job scopes with direct BDT payouts after completion',
            'Build trust with verified NID badges and real customer reviews',
        ];
@endphp

<div
    class="auth-shell mx-auto flex min-h-screen w-full max-w-[1480px] flex-col gap-3 p-3 sm:p-4 lg:grid lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)] lg:items-start lg:gap-4 lg:p-4"
    data-auth-shell
    data-auth-login-url="{{ $loginUrl }}"
    data-auth-register-url="{{ $registerUrl }}"
    data-auth-mode="{{ $mode }}"
>
    {{-- Stage: illustration and copy that follow the chosen role --}}
    <aside class="auth-stage hero-gradient relative isolate flex flex-col overflow-hidden rounded-panel-sm p-5 text-white sm:p-7 lg:sticky lg:top-4 lg:h-[calc(100vh-2rem)] lg:rounded-panel lg:p-9 xl:p-10">
        <div class="hero-grid-pattern pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-56 w-56 rounded-full bg-saffron/15 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 -z-10 h-64 w-64 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>

        <a href="{{ url('/') }}" class="relative z-10 inline-flex w-fit items-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron" aria-label="Kachei home">
            <x-brand.logo tone="light" class="h-5 w-auto lg:h-6" sizes="(min-width: 1024px) 6rem, 5rem" />
        </a>

        <div class="relative z-10 mt-4 flex flex-1 flex-col justify-center sm:mt-5 lg:mt-6">
            {{-- Customer pane --}}
            <div
                data-role-pane="customer"
                @if ($isVendor) hidden @endif
                class="flex flex-col gap-4 lg:gap-5"
            >
                <div class="auth-art w-full">
                    <x-client-vendor.auth.illustration-customer />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    @if ($isRegister)
                        <h2 class="auth-stage-title" data-i18n="pane_customer.headline">Find verified help, right nearby.</h2>
                    @else
                        <h2 class="auth-stage-title" data-i18n-html="pane_customer.headlineHtml">Good help. <em class="italic text-primary">Close to home.</em></h2>
                    @endif

                    <ul class="auth-stage-bullets">
                        @foreach ($customerBullets as $index => $bullet)
                            <li>
                                <span class="auth-stage-check" aria-hidden="true">
                                    <x-client-vendor.icon name="check" :strokeWidth="3" />
                                </span>
                                <span data-i18n="pane_customer.b{{ $index + 1 }}">{{ $bullet }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="pane_customer.quote">&#34;Our AC was fixed same afternoon, no surprises on price.&#34;</blockquote>
                        <figcaption data-i18n="pane_customer.author">Nusrat &middot; Dhanmondi</figcaption>
                    </figure>
                </div>
            </div>

            {{-- Vendor pane --}}
            <div
                data-role-pane="vendor"
                @if (! $isVendor) hidden @endif
                class="flex flex-col gap-4 lg:gap-5"
            >
                <div class="auth-art w-full">
                    <x-client-vendor.auth.illustration-vendor />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    @if ($isRegister)
                        <h2 class="auth-stage-title" data-i18n="pane_vendor.headline">Reach nearby households looking for your skill.</h2>
                    @else
                        <h2 class="auth-stage-title" data-i18n-html="pane_vendor.headlineHtml">Steady local work, <em class="italic text-primary">direct to your phone.</em></h2>
                    @endif

                    <ul class="auth-stage-bullets">
                        @foreach ($vendorBullets as $index => $bullet)
                            <li>
                                <span class="auth-stage-check" aria-hidden="true">
                                    <x-client-vendor.icon name="check" :strokeWidth="3" />
                                </span>
                                <span data-i18n="pane_vendor.b{{ $index + 1 }}">{{ $bullet }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="pane_vendor.quote">&#34;Kachei keeps my weekly schedule full without middleman cuts.&#34;</blockquote>
                        <figcaption data-i18n="pane_vendor.author">Kamrul &middot; Mirpur</figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </aside>

    {{-- Panel: role switch, mode tabs and both forms --}}
    <main class="auth-panel flex flex-col rounded-panel-sm border border-border bg-surface px-5 py-5 shadow-[0_24px_60px_-32px_rgba(15,23,42,0.28)] sm:px-8 sm:py-7 lg:min-h-[calc(100vh-2rem)] lg:rounded-panel lg:px-12 lg:py-8 xl:px-16">
        <div class="flex items-center justify-end">
            <div class="auth-lang" role="group" aria-label="Language switcher">
                <button type="button" data-lang-btn="en" aria-pressed="true">EN</button>
                <button type="button" data-lang-btn="bn" aria-pressed="false">বাংলা</button>
            </div>
        </div>

        <div class="flex flex-1 flex-col justify-center py-5 sm:py-7 lg:py-8">
            <div class="mx-auto flex w-full max-w-[430px] flex-col gap-5 sm:gap-6">
                {{-- Role switch --}}
                <div class="auth-role-switch" role="group" aria-label="Account role">
                    <span class="auth-role-thumb" aria-hidden="true"></span>
                    <button type="button" data-role-btn="customer" aria-pressed="{{ $isVendor ? 'false' : 'true' }}" class="auth-role-btn">
                        <x-client-vendor.icon name="user" />
                        <span data-i18n="role_customer">I&#39;m a Customer</span>
                    </button>
                    <button type="button" data-role-btn="vendor" aria-pressed="{{ $isVendor ? 'true' : 'false' }}" class="auth-role-btn">
                        <x-client-vendor.icon name="briefcase" />
                        <span data-i18n="role_vendor">I&#39;m a Vendor</span>
                    </button>
                </div>

                {{-- Sign in / Create account tabs --}}
                <div class="auth-mode-tabs" role="tablist" aria-label="Authentication mode">
                    <a
                        href="{{ $loginUrl . $roleQuery }}"
                        id="auth-tab-signin"
                        role="tab"
                        data-auth-mode-tab="signin"
                        aria-selected="{{ $isRegister ? 'false' : 'true' }}"
                        aria-controls="auth-panel-signin"
                        class="auth-mode-tab"
                    >
                        <span data-i18n="tab_signin">Sign in</span>
                    </a>
                    <a
                        href="{{ $registerUrl . $roleQuery }}"
                        id="auth-tab-register"
                        role="tab"
                        data-auth-mode-tab="register"
                        aria-selected="{{ $isRegister ? 'true' : 'false' }}"
                        aria-controls="auth-panel-register"
                        class="auth-mode-tab"
                    >
                        <span data-i18n="tab_register">Create account</span>
                    </a>
                </div>

                {{-- Sign in panel --}}
                <div
                    id="auth-panel-signin"
                    role="tabpanel"
                    aria-labelledby="auth-tab-signin"
                    data-auth-mode-panel="signin"
                    @if ($isRegister) hidden @endif
                    class="flex flex-col gap-5"
                >
                    <div data-role-copy class="flex flex-col gap-2">
                        <h1 id="signin-heading" data-auth-heading tabindex="-1" class="auth-title outline-none" data-i18n="signin_title">Welcome back</h1>
                        <p id="role-hint" class="auth-subtitle" data-i18n="signin_sub_customer" data-i18n-vendor="signin_sub_vendor">{{ $isVendor ? 'Sign in to manage your bookings, profile, and payouts.' : 'Sign in to book verified local services in Dhaka.' }}</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" id="signin-form" class="flex flex-col gap-4">
                        @csrf

                        @if (! $isRegister && $errors->any())
                            <p class="auth-alert auth-alert-error" role="alert">
                                <x-client-vendor.icon name="alert-circle" />
                                <span>{{ $errors->first() }}</span>
                            </p>
                        @endif

                        <label class="flex flex-col gap-1.5">
                            <span class="auth-label" data-i18n="label_identifier">Email or phone number</span>
                            <span class="auth-control">
                                <x-client-vendor.icon name="mail" class="auth-control-icon" />
                                <input
                                    id="signin-identifier"
                                    name="email"
                                    type="text"
                                    autocomplete="username"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="+880 1712-345678 or name&#64;email.com"
                                    @error('email') aria-invalid="true" @enderror
                                    class="auth-input has-icon"
                                >
                            </span>
                        </label>

                        <div class="flex flex-col gap-1.5">
                            <div class="auth-label">
                                <label for="signin-password" data-i18n="label_password">Password</label>
                                <a href="{{ route('password.request', [], false) }}" id="forgot-link" class="auth-link text-[12.5px]" data-i18n="link_forgot">Forgot password?</a>
                            </div>
                            <div class="auth-control">
                                <x-client-vendor.icon name="lock" class="auth-control-icon" />
                                <input
                                    id="signin-password"
                                    name="password"
                                    type="password"
                                    autocomplete="current-password"
                                    required
                                    placeholder="Enter your password"
                                    class="auth-input has-icon has-trailing"
                                >
                                <button type="button" id="toggle-password-btn" data-password-toggle="signin-password" aria-label="Show password" class="auth-password-toggle">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-start gap-2.5">
                            <input type="checkbox" name="remember" value="1" class="auth-checkbox" @checked(old('remember'))>
                            <span class="font-body text-[13.5px] leading-[20px] text-body" data-i18n="label_remember">Keep me signed in on this device</span>
                        </label>

                        <button type="submit" id="signin-submit-btn" class="auth-submit">
                            <span id="signin-btn-text" data-i18n="btn_signin_customer" data-i18n-vendor="btn_signin_vendor">{{ $isVendor ? 'Sign in as vendor' : 'Sign in as customer' }}</span>
                            <span class="auth-submit-icon" aria-hidden="true">
                                <x-client-vendor.icon name="arrow-right" />
                            </span>
                        </button>

                        <p id="signin-success" hidden class="auth-alert auth-alert-success" role="status"></p>
                    </form>

                    <p class="auth-switch-prompt">
                        <span data-i18n="new_to_kachei">New to Kachei?</span>
                        <a href="{{ $registerUrl . $roleQuery }}" data-auth-mode-link="register" class="auth-link ml-1" data-i18n="link_create_account">Create an account</a>
                    </p>
                </div>

                {{-- Create account panel --}}
                <div
                    id="auth-panel-register"
                    role="tabpanel"
                    aria-labelledby="auth-tab-register"
                    data-auth-mode-panel="register"
                    @if (! $isRegister) hidden @endif
                    class="flex flex-col gap-5"
                >
                    <div data-role-copy class="flex flex-col gap-2">
                        <h1 id="register-heading" data-auth-heading tabindex="-1" class="auth-title outline-none" data-i18n="reg_title_customer" data-i18n-vendor="reg_title_vendor">{{ $isVendor ? 'Create your vendor account' : 'Create your account' }}</h1>
                        <p id="register-sub" class="auth-subtitle" data-i18n="reg_sub_customer" data-i18n-vendor="reg_sub_vendor">{{ $isVendor ? 'Set up your account first; NID and trade verification comes right after.' : 'Quick sign-up - browse and book verified local pros in minutes.' }}</p>
                    </div>

                    <form method="POST" action="{{ route('register.store') }}" id="register-form" class="flex flex-col gap-4">
                        @csrf

                        @if ($isRegister && $errors->any())
                            <p class="auth-alert auth-alert-error" role="alert">
                                <x-client-vendor.icon name="alert-circle" />
                                <span>{{ $errors->first() }}</span>
                            </p>
                        @endif

                        <label class="flex flex-col gap-1.5">
                            <span id="name-label" class="auth-label" data-i18n="label_name_customer" data-i18n-vendor="label_name_vendor">{{ $isVendor ? 'Full name or business name' : 'Full name' }}</span>
                            <span class="auth-control">
                                <x-client-vendor.icon name="user" class="auth-control-icon" />
                                <input
                                    id="reg-name"
                                    name="name"
                                    type="text"
                                    autocomplete="name"
                                    value="{{ old('name') }}"
                                    required
                                    placeholder="e.g. Nusrat Jahan"
                                    @error('name') aria-invalid="true" @enderror
                                    class="auth-input has-icon"
                                >
                            </span>
                        </label>

                        <label class="flex flex-col gap-1.5">
                            <span class="auth-label" data-i18n="label_identifier">Email or phone number</span>
                            <span class="auth-control">
                                <x-client-vendor.icon name="mail" class="auth-control-icon" />
                                <input
                                    id="reg-identifier"
                                    name="email"
                                    type="text"
                                    autocomplete="username"
                                    value="{{ old('email') }}"
                                    required
                                    placeholder="+880 1712-345678 or name&#64;email.com"
                                    @error('email') aria-invalid="true" @enderror
                                    class="auth-input has-icon"
                                >
                            </span>
                            <span class="auth-hint" data-i18n="hint_identifier">You can add the other later in settings.</span>
                        </label>

                        {{-- Vendor-only fields --}}
                        <div id="vendor-fields" data-role-only="vendor" @if (! $isVendor) hidden @endif class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-1.5">
                                <span class="auth-label" data-i18n="label_category">Primary service category</span>
                                <span class="auth-control">
                                    <select id="reg-category" name="service_category" class="auth-input auth-select">
                                        @foreach (['Electrician', 'Plumber', 'AC & Appliance Repair', 'Home Cleaning', 'Home Tutoring', 'Mechanic', 'Painter', 'Carpenter', 'Pest Control', 'Home Shifting'] as $category)
                                            <option value="{{ $category }}" @selected(old('service_category', 'Electrician') === $category)>{{ $category }}</option>
                                        @endforeach
                                    </select>
                                    <x-client-vendor.icon name="chevron-down" class="auth-select-chevron" />
                                </span>
                            </label>

                            <label class="flex flex-col gap-1.5">
                                <span class="auth-label" data-i18n="label_vendor_area">City / area of operation</span>
                                <span class="auth-control">
                                    <select id="reg-vendor-area" name="service_area" class="auth-input auth-select">
                                        @foreach (['Dhanmondi' => 'Dhaka · Dhanmondi', 'Gulshan & Banani' => 'Dhaka · Gulshan & Banani', 'Uttara' => 'Dhaka · Uttara', 'Mirpur' => 'Dhaka · Mirpur', 'Mohammadpur' => 'Dhaka · Mohammadpur', 'Bashundhara R/A' => 'Dhaka · Bashundhara R/A', 'All Dhaka' => 'All Dhaka neighbourhoods'] as $value => $label)
                                            <option value="{{ $value }}" @selected(old('service_area', 'Dhanmondi') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <x-client-vendor.icon name="chevron-down" class="auth-select-chevron" />
                                </span>
                            </label>
                        </div>

                        {{-- Customer-only neighbourhood --}}
                        <div id="customer-area-field" data-role-only="customer" @if ($isVendor) hidden @endif class="flex flex-col gap-1.5">
                            <label class="auth-label" for="reg-customer-area" data-i18n="label_customer_area">Neighbourhood in Dhaka (optional)</label>
                            <span class="auth-control">
                                <select id="reg-customer-area" name="customer_area" class="auth-input auth-select">
                                    <option value="" @selected(old('customer_area', '') === '')>Choose later</option>
                                    @foreach (['Dhanmondi', 'Gulshan', 'Banani', 'Uttara', 'Mirpur', 'Mohammadpur', 'Bashundhara'] as $area)
                                        <option value="{{ $area }}" @selected(old('customer_area') === $area)>{{ $area }}</option>
                                    @endforeach
                                </select>
                                <x-client-vendor.icon name="chevron-down" class="auth-select-chevron" />
                            </span>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="reg-password" class="auth-label" data-i18n="label_password">Password</label>
                            <div class="auth-control">
                                <x-client-vendor.icon name="lock" class="auth-control-icon" />
                                <input
                                    id="reg-password"
                                    name="password"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    placeholder="At least 8 characters"
                                    @error('password') aria-invalid="true" @enderror
                                    class="auth-input has-icon has-trailing"
                                >
                                <button type="button" id="toggle-reg-pw" data-password-toggle="reg-password" aria-label="Show password" class="auth-password-toggle">
                                    <span class="material-symbols-outlined" aria-hidden="true">visibility</span>
                                </button>
                            </div>
                            <p id="pw-strength-hint" class="auth-hint" data-i18n="hint_password">Use 8+ characters with letters and numbers.</p>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="reg-password-confirm" class="auth-label">Confirm password</label>
                            <div class="auth-control">
                                <x-client-vendor.icon name="lock" class="auth-control-icon" />
                                <input
                                    id="reg-password-confirm"
                                    name="password_confirmation"
                                    type="password"
                                    autocomplete="new-password"
                                    required
                                    placeholder="Re-enter password"
                                    class="auth-input has-icon"
                                >
                            </div>
                        </div>

                        <label class="flex cursor-pointer items-start gap-2.5 pt-0.5">
                            <input id="reg-terms" name="terms" type="checkbox" value="1" required @checked(old('terms')) class="auth-checkbox">
                            <span class="font-body text-[13px] leading-[20px] text-body text-pretty">
                                <span data-i18n="terms_base">I agree to Kachei&#39;s Terms &amp; Privacy Policy.</span>
                                <span id="vendor-terms-note" data-role-only="vendor" @if (! $isVendor) hidden @endif class="font-medium text-ink" data-i18n="terms_vendor">I understand my profile and NID/trade documents will be reviewed before I appear in search results.</span>
                            </span>
                        </label>

                        <button type="submit" id="register-submit-btn" class="auth-submit">
                            <span id="reg-btn-text" data-i18n="btn_reg_customer" data-i18n-vendor="btn_reg_vendor">{{ $isVendor ? 'Create vendor account' : 'Create customer account' }}</span>
                            <span class="auth-submit-icon" aria-hidden="true">
                                <x-client-vendor.icon name="arrow-right" />
                            </span>
                        </button>
                    </form>

                    <p class="auth-switch-prompt">
                        <span data-i18n="already_account">Already have an account?</span>
                        <a href="{{ $loginUrl . $roleQuery }}" data-auth-mode-link="signin" class="auth-link ml-1" data-i18n="tab_signin">Sign in</a>
                    </p>
                </div>
            </div>
        </div>

        <p class="auth-caption" data-i18n="footer_note">Dhaka, Bangladesh &middot; Support: +880 1700-000000</p>
    </main>
</div>
