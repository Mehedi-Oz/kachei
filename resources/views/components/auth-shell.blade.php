@props([
'mode' => 'signin',
'role' => null,
])

@php
$mode = $mode === 'register' ? 'register' : 'signin';
$isRegister = $mode === 'register';

$initialRole = $role === 'vendor' || request()->query('role') === 'vendor' ? 'vendor' : 'customer';
$isVendor = $isRegister && $initialRole === 'vendor';

$loginUrl = route('login', [], false);
$registerUrl = route('register.customer.show', [], false);
$registerVendorUrl = route('register.vendor.show', [], false);
$loginVendorUrl = $loginUrl.'?intended='.rawurlencode('/vendor/onboarding/business');
$registerAction = $isVendor ? route('register.vendor.store') : route('register.customer.store');

$customerBullets = [
'Browse and compare before you book - no obligation',
'Clear rates upfront with easy BDT payments via bKash, Nagad & cards',
'Bangla and English, built for Bangladesh',
];

$vendorBullets = [
'Create your profile in minutes - NID & trade review comes next',
'Set clear upfront rates and get paid directly in BDT',
'Manage requests in Bangla or English from your phone',
];

$unifiedBullets = [
'Book verified electricians, plumbers, tutors and more across Dhaka',
'Offer your skill and manage vendor work from the same account',
'Upfront pricing with digital invoices and direct BDT payouts',
];
@endphp

<div class="auth-shell mx-auto flex min-h-screen w-full max-w-[1480px] flex-col gap-3 p-3 sm:p-4 lg:grid lg:grid-cols-[minmax(0,0.94fr)_minmax(0,1.06fr)] lg:items-start lg:gap-4 lg:p-4"
    data-auth-shell data-auth-login-url="{{ $loginUrl }}" data-auth-login-vendor-url="{{ $loginVendorUrl }}"
    data-register-url="{{ route('register.customer.store') }}"
    data-register-vendor-url="{{ route('register.vendor.store') }}" data-auth-mode="{{ $mode }}"
    data-initial-role="{{ $initialRole }}">
    {{-- Stage: unified on sign in, role-specific on registration --}}
    <aside
        class="auth-stage hero-gradient relative isolate flex flex-col overflow-hidden rounded-panel-sm p-5 text-white sm:p-7 lg:sticky lg:top-4 lg:h-[calc(100vh-2rem)] lg:rounded-panel lg:p-9 xl:p-10">
        <div class="hero-grid-pattern pointer-events-none absolute inset-0 -z-10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 -top-20 -z-10 h-56 w-56 rounded-full bg-saffron/15 blur-3xl"
            aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 -z-10 h-64 w-64 rounded-full bg-primary/25 blur-3xl"
            aria-hidden="true"></div>

        {{-- Stage header: brand lockup and the language switch share one row so
        neither costs the form a row of its own. --}}
        <div class="auth-stage-head relative z-10">
            <a href="{{ url('/') }}"
                class="inline-flex min-h-[44px] w-fit items-center rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-saffron"
                aria-label="Kachei home">
                <x-brand-logo tone="light" class="h-5 w-auto lg:h-6" sizes="(min-width: 1024px) 6rem, 5rem" />
            </a>

            <div class="auth-lang auth-lang-stage" role="group" aria-label="Language switcher">
                <button type="button" data-lang-btn="en" aria-pressed="true">EN</button>
                <button type="button" data-lang-btn="bn" aria-pressed="false">বাংলা</button>
            </div>
        </div>

        <div class="auth-stage-body relative z-10 flex flex-1 flex-col justify-center">
            @if ($isRegister)
            {{-- Customer pane --}}
            <div data-role-pane="customer" @if ($isVendor) hidden @endif class="flex flex-col gap-4 lg:gap-5">
                <div class="auth-art w-full">
                    <x-illustration-customer />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    <h2 class="auth-stage-title" data-i18n="pane_customer.headline">Find verified help, right nearby.
                    </h2>

                    <ul class="auth-stage-bullets">
                        @foreach ($customerBullets as $index => $bullet)
                        <li>
                            <span class="auth-stage-check" aria-hidden="true">
                                <x-icon name="check" :strokeWidth="3" />
                            </span>
                            <span data-i18n="pane_customer.b{{ $index + 1 }}">{{ $bullet }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="pane_customer.quote">&#34;Our AC was fixed same afternoon, no surprises
                            on price.&#34;</blockquote>
                        <figcaption data-i18n="pane_customer.author">Nusrat &middot; Dhanmondi</figcaption>
                    </figure>
                </div>
            </div>

            {{-- Vendor pane --}}
            <div data-role-pane="vendor" @if (! $isVendor) hidden @endif class="flex flex-col gap-4 lg:gap-5">
                <div class="auth-art w-full">
                    <x-illustration-vendor />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    <h2 class="auth-stage-title" data-i18n="pane_vendor.headline">Reach nearby households looking for
                        your skill.</h2>

                    <ul class="auth-stage-bullets">
                        @foreach ($vendorBullets as $index => $bullet)
                        <li>
                            <span class="auth-stage-check" aria-hidden="true">
                                <x-icon name="check" :strokeWidth="3" />
                            </span>
                            <span data-i18n="pane_vendor.b{{ $index + 1 }}">{{ $bullet }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="pane_vendor.quote">&#34;Kachei keeps my weekly schedule full without
                            middleman cuts.&#34;</blockquote>
                        <figcaption data-i18n="pane_vendor.author">Kamrul &middot; Mirpur</figcaption>
                    </figure>
                </div>
            </div>
            @else
            {{-- Unified sign in stage --}}
            <div class="flex flex-col gap-4 lg:gap-5">
                <div class="auth-art w-full">
                    <x-illustration-customer />
                </div>

                <div class="flex flex-col gap-3.5 lg:gap-4">
                    <h2 class="auth-stage-title" data-i18n-html="pane_unified.headlineHtml">One account. <em
                            class="italic text-primary">Book help or offer your skill.</em></h2>

                    <ul class="auth-stage-bullets">
                        @foreach ($unifiedBullets as $index => $bullet)
                        <li>
                            <span class="auth-stage-check" aria-hidden="true">
                                <x-icon name="check" :strokeWidth="3" />
                            </span>
                            <span data-i18n="pane_unified.b{{ $index + 1 }}">{{ $bullet }}</span>
                        </li>
                        @endforeach
                    </ul>

                    <figure class="auth-stage-quote">
                        <blockquote data-i18n="pane_unified.quote">&#34;Our AC was fixed same afternoon, no surprises on
                            price.&#34;</blockquote>
                        <figcaption data-i18n="pane_unified.author">Nusrat &middot; Dhanmondi</figcaption>
                    </figure>
                </div>
            </div>
            @endif
        </div>
    </aside>

    {{-- Panel --}}
    <main
        class="auth-panel flex flex-col rounded-panel-sm border border-border bg-surface px-5 py-5 shadow-[0_24px_60px_-32px_rgba(15,23,42,0.28)] sm:px-8 sm:py-7 lg:min-h-[calc(100dvh-2rem)] lg:rounded-panel lg:px-12 lg:py-7 xl:px-16">
        <div class="auth-panel-body flex flex-1 flex-col justify-center py-4 sm:py-5">
            <div class="mx-auto flex w-full {{ $isRegister ? 'max-w-[540px]' : 'max-w-[430px]' }} flex-col gap-4">

                @if ($isRegister)
                {{-- Role switch: the account is shared, registration path chooses the starting intent --}}
                <div class="auth-role-switch" role="group" aria-label="Registration path">
                    <span class="auth-role-thumb" aria-hidden="true"></span>
                    <button type="button" data-role-btn="customer" aria-pressed="{{ $isVendor ? 'false' : 'true' }}"
                        class="auth-role-btn">
                        <x-icon name="user" />
                        <span data-i18n="role_customer">I&#39;m a Customer</span>
                    </button>
                    <button type="button" data-role-btn="vendor" aria-pressed="{{ $isVendor ? 'true' : 'false' }}"
                        class="auth-role-btn">
                        <x-icon name="briefcase" />
                        <span data-i18n="role_vendor">I&#39;m a Vendor</span>
                    </button>
                </div>

                <div class="auth-intro flex flex-col gap-1.5">
                    <h1 id="register-heading" data-auth-heading tabindex="-1" class="auth-title outline-none"
                        data-i18n="reg_title_customer" data-i18n-vendor="reg_title_vendor">{{ $isVendor ? 'Create your vendor account' : 'Create your account' }}</h1>
                    <p id="register-sub" class="auth-subtitle" data-i18n="reg_sub_customer"
                        data-i18n-vendor="reg_sub_vendor">{{ $isVendor ? 'Create your account, then verify your trade.' : 'Book verified local pros in minutes.' }}</p>
                </div>

                <form method="POST" action="{{ $registerAction }}" id="register-form" data-register-form
                    class="auth-form-grid">
                    @csrf

                    @if ($errors->any())
                    <p class="auth-alert auth-alert-error auth-field-full" role="alert">
                        <x-icon name="alert-circle" />
                        <span>{{ $errors->first() }}</span>
                    </p>
                    @endif

                    <label class="auth-field auth-field-full">
                        <span id="name-label" class="auth-label" data-i18n="label_name_customer"
                            data-i18n-vendor="label_name_vendor">{{ $isVendor ? 'Full name or business name' : 'Full
                            name' }}</span>
                        <span class="auth-control">
                            <x-icon name="user" class="auth-control-icon" />
                            <input id="reg-name" name="name" type="text" autocomplete="name" value="{{ old('name') }}"
                                required placeholder="e.g. Nusrat Jahan" @error('name') aria-invalid="true" @enderror
                                class="auth-input has-icon">
                        </span>
                    </label>

                    <label class="auth-field">
                        <span class="auth-label" data-i18n="label_email">Email</span>
                        <span class="auth-control">
                            <x-icon name="mail" class="auth-control-icon" />
                            <input id="reg-email" name="email" type="email" autocomplete="email"
                                value="{{ old('email') }}" required placeholder="name&#64;email.com" @error('email')
                                aria-invalid="true" @enderror class="auth-input has-icon">
                        </span>
                    </label>

                    <label class="auth-field">
                        <span class="auth-label" data-i18n="label_phone">Phone number</span>
                        <span class="auth-control">
                            <x-icon name="phone" class="auth-control-icon" />
                            <input id="reg-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel"
                                value="{{ old('phone') }}" required placeholder="01712-345678" @error('phone')
                                aria-invalid="true" @enderror class="auth-input has-icon">
                        </span>
                    </label>

                    <div class="auth-field">
                        <label for="reg-password" class="auth-label" data-i18n="label_password">Password</label>
                        <div class="auth-control">
                            <x-icon name="lock" class="auth-control-icon" />
                            <input id="reg-password" name="password" type="password" autocomplete="new-password"
                                required placeholder="At least 8 characters" @error('password') aria-invalid="true"
                                @enderror class="auth-input has-icon has-trailing">
                            <button type="button" id="toggle-reg-pw" data-password-toggle="reg-password"
                                aria-label="Show password" class="auth-password-toggle">
                                <x-icon name="eye" data-password-icon="show" class="h-[18px] w-[18px]" />
                                <x-icon name="eye-off" data-password-icon="hide" class="h-[18px] w-[18px]" hidden />
                            </button>
                        </div>
                        <p id="pw-strength-hint" class="auth-hint" data-i18n="hint_password">Use 8+ characters with
                            letters and numbers.</p>
                    </div>

                    <div class="auth-field">
                        <label for="reg-password-confirm" class="auth-label" data-i18n="label_confirm_password">Confirm
                            password</label>
                        <div class="auth-control">
                            <x-icon name="lock" class="auth-control-icon" />
                            <input id="reg-password-confirm" name="password_confirmation" type="password"
                                autocomplete="new-password" required placeholder="Re-enter password"
                                class="auth-input has-icon">
                        </div>
                    </div>

                    <label class="auth-consent auth-field-full">
                        <input id="reg-terms" name="terms" type="checkbox" value="1" required @checked(old('terms'))
                            class="auth-checkbox">
                        <span class="auth-consent-text" data-i18n="terms_base">I agree to Kachei&#39;s Terms &amp; Privacy Policy.</span>
                    </label>

                    <button type="submit" id="register-submit-btn" class="auth-submit auth-field-full">
                        <span id="reg-btn-text" data-i18n="btn_reg_customer" data-i18n-vendor="btn_reg_vendor">{{
                            $isVendor ? 'Create vendor account' : 'Create customer account' }}</span>
                        <span class="auth-submit-icon" aria-hidden="true">
                            <x-icon name="arrow-right" />
                        </span>
                    </button>
                </form>

                <p class="auth-switch-prompt">
                    <span data-i18n="already_account" data-i18n-vendor="already_account_vendor">{{ $isVendor ? 'Already
                        have a Kachei account?' : 'Already have an account?' }}</span>
                    <a href="{{ $isVendor ? $loginVendorUrl : $loginUrl }}" data-auth-login-link class="auth-link"
                        data-i18n="link_login" data-i18n-vendor="link_login_vendor">{{ $isVendor ? 'Log in to activate your vendor profile' : 'Log in' }}</a>
                    <span class="block" data-role-only="customer" data-i18n="already_hint" @if ($isVendor) hidden
                        @endif>One account can both book services and become a vendor.</span>
                </p>
                @else
                <div class="auth-intro flex flex-col gap-1.5">
                    <h1 id="signin-heading" data-auth-heading tabindex="-1" class="auth-title outline-none"
                        data-i18n="signin_title">Welcome back</h1>
                    <p class="auth-subtitle" data-i18n="signin_sub">Sign in to book local services or manage your vendor
                        work.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" id="signin-form" class="flex flex-col gap-4">
                    @csrf

                    @if ($errors->any())
                    <p class="auth-alert auth-alert-error" role="alert">
                        <x-icon name="alert-circle" />
                        <span>{{ $errors->first() }}</span>
                    </p>
                    @endif

                    <label class="auth-field">
                        <span class="auth-label" data-i18n="label_email">Email</span>
                        <span class="auth-control">
                            <x-icon name="mail" class="auth-control-icon" />
                            <input id="signin-identifier" name="email" type="email" autocomplete="username"
                                value="{{ old('email') }}" required placeholder="name&#64;email.com" @error('email')
                                aria-invalid="true" @enderror class="auth-input has-icon">
                        </span>
                    </label>

                    <div class="auth-field">
                        <div class="auth-label">
                            <label for="signin-password" data-i18n="label_password">Password</label>
                            <a href="{{ route('password.request', [], false) }}" id="forgot-link"
                                class="auth-link text-[12.5px]" data-i18n="link_forgot">Forgot password?</a>
                        </div>
                        <div class="auth-control">
                            <x-icon name="lock" class="auth-control-icon" />
                            <input id="signin-password" name="password" type="password" autocomplete="current-password"
                                required placeholder="Enter your password" @error('password') aria-invalid="true"
                                @enderror class="auth-input has-icon has-trailing">
                            <button type="button" id="toggle-password-btn" data-password-toggle="signin-password"
                                aria-label="Show password" class="auth-password-toggle">
                                <x-icon name="eye" data-password-icon="show" class="h-[18px] w-[18px]" />
                                <x-icon name="eye-off" data-password-icon="hide" class="h-[18px] w-[18px]" hidden />
                            </button>
                        </div>
                    </div>

                    <label class="auth-consent">
                        <input type="checkbox" name="remember" value="1" class="auth-checkbox"
                            @checked(old('remember'))>
                        <span class="auth-consent-text" data-i18n="label_remember">Keep me signed in on this device</span>
                    </label>

                    <button type="submit" id="signin-submit-btn" class="auth-submit">
                        <span id="signin-btn-text" data-i18n="btn_signin">Sign in</span>
                        <span class="auth-submit-icon" aria-hidden="true">
                            <x-icon name="arrow-right" />
                        </span>
                    </button>
                </form>

                <p class="auth-switch-prompt">
                    <span data-i18n="new_to_kachei">New to Kachei?</span>
                    <a href="{{ $registerUrl }}" class="auth-link ml-1" data-i18n="link_create_account">Create an account</a>
                </p>
                @endif
            </div>
        </div>

        <p class="auth-caption" data-i18n="footer_note">Dhaka, Bangladesh &middot; Support: +880 1700-000000</p>
    </main>
</div>
