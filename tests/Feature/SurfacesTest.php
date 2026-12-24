<?php

use App\Enums\IntendedType;
use App\Models\User;
use Illuminate\Support\Facades\Vite;

it('renders the public landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('Book a trusted professional near you');
});

it('shows login and register links on the landing page for guests', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('href="/login"', false)
        ->assertSee('href="/register"', false)
        ->assertDontSee('data-i18n="nav_dashboard"', false);
});

it('replaces login and register links with the dashboard on the landing page for authenticated users', function (array $attributes, string $routeName) {
    $user = User::factory()->create($attributes);

    $this->actingAs($user)
        ->get('/')
        ->assertOk()
        ->assertSee('href="'.route($routeName, absolute: false).'"', false)
        ->assertSee('data-i18n="nav_dashboard"', false)
        ->assertDontSee('href="/login"', false)
        ->assertDontSee('href="/register"', false);
})->with([
    'customer' => [[], 'customer.dashboard'],
    'vendor' => [['intended_type' => IntendedType::Vendor], 'vendor.dashboard'],
]);

it('renders the landing page without editorial photos', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match_all('/<img\b[^>]*>/i', $html, $images);

    expect($html)
        ->not->toContain('webp')
        ->not->toContain('images/landing/')
        ->and($images[0])->toHaveCount(2);

    foreach ($images[0] as $image) {
        expect($image)->toContain('/brand/logo/');
    }
});

it('lists the featured services with a see all services card', function () {
    $html = $this->get('/')->assertOk()->getContent();

    preg_match('/<section id="services".*?<\/section>/s', $html, $servicesSection);

    expect($servicesSection)->not->toBeEmpty();

    $section = $servicesSection[0];

    foreach (['cleaning', 'electrician', 'plumber'] as $service) {
        expect($section)->toContain('href="/search?service='.$service.'"');
    }

    foreach (['ac-repair', 'tutor', 'mechanic', 'painting', 'handyman'] as $service) {
        expect($section)->not->toContain('href="/search?service='.$service.'"');
    }

    expect($section)
        ->toContain('data-i18n="services_view_all"')
        ->toMatch('/<h3[^>]*data-i18n="services_view_all"[^>]*>See all services<\/h3>/')
        ->toContain('href="/search"')
        ->and(substr_count($section, '<li class="flex">'))->toBe(4);
});

it('renders a unified public sign in page without role toggles', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('Welcome back')
        ->assertSee('action="'.route('login.store').'"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="remember"', false)
        ->assertSee('Create an account')
        ->assertDontSee('data-role-btn', false)
        ->assertDontSee('data-auth-mode-tab', false)
        ->assertDontSee("I'm a Customer")
        ->assertDontSee('Sign in as customer')
        ->assertDontSee('Sign in as vendor');
});

it('renders the same unified sign in form for any role query', function () {
    $this->get('/login?role=vendor')
        ->assertOk()
        ->assertSee('Welcome back')
        ->assertSee('action="'.route('login.store').'"', false)
        ->assertDontSee('data-role-btn', false)
        ->assertDontSee('Steady local work,')
        ->assertDontSee('Receive job requests from nearby Dhaka neighbourhoods');
});

it('renders the create account page with the role toggle and planning fields', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('action="'.route('register.customer.store').'"', false)
        ->assertSee('data-register-vendor-url="'.route('register.vendor.store').'"', false)
        ->assertSee('name="_token"', false)
        ->assertSee('data-role-btn="customer"', false)
        ->assertSee('data-role-btn="vendor"', false)
        ->assertDontSee('data-auth-mode-tab', false)
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="phone"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('name="terms"', false)
        ->assertSee('Already have an account?')
        ->assertSee('One account can both book services and become a vendor')
        ->assertDontSee('name="service_category"', false)
        ->assertDontSee('name="service_area"', false)
        ->assertDontSee('name="customer_area"', false);
});

it('renders the vendor registration variant at its own route', function () {
    $this->get('/register/vendor')
        ->assertOk()
        ->assertSee('action="'.route('register.vendor.store').'"', false)
        ->assertSee('Create your vendor account')
        ->assertSee('Create vendor account')
        ->assertSee('name="phone"', false)
        ->assertSee('Log in to activate your vendor profile')
        ->assertDontSee('name="service_category"', false);
});

it('renders the vendor registration variant when the role query targets vendors', function () {
    $this->get('/register?role=vendor')
        ->assertOk()
        ->assertSee('action="'.route('register.vendor.store').'"', false)
        ->assertSee('Create your vendor account')
        ->assertSee('Create vendor account')
        ->assertSee('name="phone"', false);
});

it('renders the reset password request page with a working form', function () {
    $this->get('/forgot-password')
        ->assertOk()
        ->assertSee('action="'.route('password.email').'"', false)
        ->assertSee('name="email"', false);
});

it('renders the email verification notice page with a resend form', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('verification.notice', absolute: false))
        ->assertOk()
        ->assertSee('action="'.route('verification.send').'"', false)
        ->assertSee($user->email);
});

it('renders the customer dashboard for a guest while no middleware is added', function () {
    $this->get('/customer')
        ->assertOk()
        ->assertSee('Welcome back, Nusrat');
});

it('renders the customer dashboard for a signed in user', function () {
    $user = User::factory()->create(['name' => 'Nusrat Jahan']);

    $this->actingAs($user)
        ->get('/customer')
        ->assertOk()
        ->assertSee('Welcome back, Nusrat Jahan')
        ->assertSee('data-dashboard-panel="bookings"', false)
        ->assertSee('action="'.route('logout').'"', false);
});

it('renders dashboard copy server-side without JS translation attributes', function (string $uri, array $copy) {
    $html = $this->get($uri)->assertOk()->getContent();

    expect($html)->not->toContain('data-i18n');

    foreach ($copy as $text) {
        expect($html)->toContain($text);
    }
})->with([
    'customer' => ['/customer', [
        'Your home, handled',
        'A snapshot of your activity on Kachei.',
        'Active bookings',
        'Send verification email',
    ]],
    'vendor' => ['/vendor', [
        'Vendor studio',
        'Earnings snapshot',
        'Business documents',
        'data-verify-file-name',
        'data-verify-file-none',
    ]],
]);

it('renders the support dashboard with its own stylesheet', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get('/support')
        ->assertOk()
        ->assertSee('Today');

    $response->assertSee(Vite::asset('resources/css/support/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/client-vendor/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/admin/app.css'));
});

it('renders the admin dashboard with its own stylesheet', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)
        ->get('/admin')
        ->assertOk()
        ->assertSee('Overview');

    $response->assertSee(Vite::asset('resources/css/admin/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/client-vendor/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/support/app.css'));
});

it('renders the shared confirm password page with the public stylesheet', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('password.confirm', absolute: false))
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('action="'.route('password.confirm.store').'"', false)
        ->assertSee('name="password"', false);
});

it('renders the shared two-factor challenge page during a challenged login', function () {
    $user = User::factory()->create();

    $this->withSession(['login.id' => $user->id])
        ->get(route('two-factor.login', absolute: false))
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('action="'.route('two-factor.login.store').'"', false)
        ->assertSee('name="code"', false)
        ->assertSee('name="recovery_code"', false);
});

it('does not expose retired portal auth pages', function (string $uri) {
    $this->get($uri)->assertNotFound();
})->with([
    '/support/login',
    '/support/forgot-password',
    '/support/activate',
    '/admin/login',
    '/admin/forgot-password',
    '/admin/activate',
    '/admin/setup',
    '/admin/reauthenticate',
]);

it('renders every unauthenticated surface page', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/',
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password/example-token',
]);
