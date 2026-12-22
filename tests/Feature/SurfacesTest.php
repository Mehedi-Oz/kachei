<?php

use App\Models\User;
use Illuminate\Support\Facades\Vite;

it('renders the public landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('Book a trusted professional near you');
});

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

it('renders the public sign in page', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('Welcome back');
});

it('renders the public sign in page with the vendor pane available', function () {
    $this->get('/login?role=vendor')
        ->assertOk()
        ->assertSee('Steady local work,')
        ->assertSee('Receive job requests from nearby Dhaka neighbourhoods');
});

it('renders the create account page with a working form', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('action="'.route('register.store').'"', false)
        ->assertSee('name="_token"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('data-role-only="vendor"', false);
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

it('renders the support sign in page without public chrome', function () {
    $response = $this->get('/support/login')->assertOk();

    $response->assertSee(Vite::asset('resources/css/support/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/client-vendor/app.css'));
    $response->assertDontSee('cv-topbar');
    $response->assertSee('action="'.route('login.store').'"', false);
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

it('renders the admin sign in page without public chrome', function () {
    $response = $this->get('/admin/login')->assertOk();

    $response->assertSee(Vite::asset('resources/css/admin/app.css'));
    $response->assertDontSee(Vite::asset('resources/css/client-vendor/app.css'));
    $response->assertDontSee('cv-topbar');
    $response->assertSee('action="'.route('login.store').'"', false);
    $response->assertSee('action="'.route('two-factor.login.store').'"', false);
});

it('renders the admin initial setup and activation flows', function () {
    $this->get('/admin/setup')
        ->assertOk()
        ->assertSee('data-step-flow="gate"', false)
        ->assertSee('data-step="create"', false);

    $this->get('/admin/activate')
        ->assertOk()
        ->assertSee('data-step-flow="identity"', false)
        ->assertSee('data-step="totp"', false);
});

it('renders every unauthenticated surface page', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/',
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password/example-token',
    '/support/login',
    '/support/forgot-password',
    '/support/activate',
    '/admin/login',
    '/admin/forgot-password',
    '/admin/activate',
    '/admin/setup',
]);

it('renders the session reauthentication page with a working confirm form', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/admin/reauthenticate')
        ->assertOk()
        ->assertSee('action="'.route('password.confirm.store').'"', false)
        ->assertSee('name="password"', false);
});
