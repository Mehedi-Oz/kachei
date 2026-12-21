<?php

use App\Models\User;
use Illuminate\Support\Facades\Vite;

it('renders the public landing page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee(Vite::asset('resources/css/client-vendor/app.css'))
        ->assertSee('Book a trusted professional near you');
});

it('serves landing photos as responsive webp', function () {
    $html = $this->get('/')->assertOk()->getContent();

    expect($html)
        ->toContain('hero-handshake-480.webp')
        ->toContain('hero-handshake-896.webp')
        ->toContain('service-tutoring-960.webp')
        ->not->toContain('images/landing/hero-electrician.png')
        ->not->toContain('images/landing/service-painting.png')
        ->not->toContain('images/landing/service-handyman.png')
        ->and(substr_count($html, '<img '))->toBe(10);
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

it('renders the verify contact page with phone and email channels', function () {
    $this->get('/verify-contact')
        ->assertOk()
        ->assertSee('data-channel-panel="phone"', false)
        ->assertSee('data-channel-panel="email"', false)
        ->assertSee('data-otp-group', false);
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
    '/verify-contact',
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
