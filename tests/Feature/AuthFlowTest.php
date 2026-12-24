<?php

use App\Models\User;
use Database\Seeders\RoleUserSeeder;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->seed(RoleUserSeeder::class);
});

it('seeds the four role accounts with staff-only Spatie roles', function () {
    $admin = User::where('email', 'admin@kachei-internal.test')->firstOrFail();
    $support = User::where('email', 'support@kachei-internal.test')->firstOrFail();
    $client = User::where('email', 'client@kachei.test')->firstOrFail();
    $vendor = User::where('email', 'vendor@kachei.test')->firstOrFail();

    expect($admin->isStaff())->toBeTrue()
        ->and($admin->hasRole('admin'))->toBeTrue()
        ->and($admin->hasPermissionTo('manage-settings'))->toBeTrue()
        ->and($support->isStaff())->toBeTrue()
        ->and($support->hasRole('support'))->toBeTrue()
        ->and($support->hasPermissionTo('resolve-disputes'))->toBeTrue()
        ->and($support->hasPermissionTo('manage-users'))->toBeFalse()
        ->and($client->isStaff())->toBeFalse()
        ->and($client->roles)->toBeEmpty()
        ->and($vendor->isStaff())->toBeFalse()
        ->and($vendor->roles)->toBeEmpty()
        ->and($client->hasVerifiedEmail())->toBeTrue();
});

it('lets each seeded account sign in and land on its own dashboard', function (string $email, string $routeName) {
    $this->post('/login', [
        'email' => $email,
        'password' => 'password',
    ])->assertRedirect('/home');

    $this->assertAuthenticated();

    $this->get('/home')->assertRedirect(route($routeName));
})->with([
    ['admin@kachei-internal.test', 'admin.dashboard'],
    ['support@kachei-internal.test', 'support.dashboard'],
    ['client@kachei.test', 'customer.dashboard'],
    ['vendor@kachei.test', 'vendor.dashboard'],
]);

it('rejects a wrong password without authenticating', function () {
    $this->post('/login', [
        'email' => 'client@kachei.test',
        'password' => 'not-the-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('logs a user out', function () {
    $user = User::where('email', 'client@kachei.test')->firstOrFail();

    $this->actingAs($user)
        ->post('/logout')
        ->assertRedirect('/');

    $this->assertGuest();
});

it('sends guests to login when they hit the dispatcher', function () {
    $this->get('/home')->assertRedirect(route('login'));
});

it('registers a new marketplace account with normalized credentials', function () {
    $this->post('/register', [
        'name' => 'Ayesha Rahman',
        'email' => 'Ayesha@Example.com',
        'phone' => '01712-345678',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
        'terms' => '1',
        'account_type' => 'staff',
        'intended_type' => 'vendor',
        'role' => 'admin',
    ])->assertRedirect(route('verification.notice'));

    $this->assertAuthenticated();

    $user = User::where('email', 'ayesha@example.com')->firstOrFail();

    expect($user->phone)->toBe('+8801712345678')
        ->and($user->account_type->value)->toBe('marketplace')
        ->and($user->intended_type->value)->toBe('client')
        ->and($user->status->value)->toBe('active')
        ->and($user->email_verified_at)->toBeNull();
});

it('registers a vendor-path account on the same marketplace identity', function () {
    $this->post('/register/vendor', [
        'name' => 'Rafiq Hasan',
        'email' => 'Rafiq@Example.com',
        'phone' => '+880 1812-345678',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
        'terms' => '1',
        'account_type' => 'staff',
        'role' => 'admin',
    ])->assertRedirect(route('verification.notice'));

    $this->assertAuthenticated();

    $user = User::where('email', 'rafiq@example.com')->firstOrFail();

    expect($user->phone)->toBe('+8801812345678')
        ->and($user->account_type->value)->toBe('marketplace')
        ->and($user->intended_type->value)->toBe('vendor');
});

it('uses a neutral duplicate-credential message without revealing the account path', function () {
    User::factory()->create([
        'email' => 'taken@example.com',
        'phone' => '+8801712345678',
    ]);

    $this->post('/register', [
        'name' => 'Duplicate Account',
        'email' => 'taken@example.com',
        'phone' => '01712-345678',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
        'terms' => '1',
    ])->assertSessionHasErrors([
        'email' => 'Already have an account? Log in — one account can both book services and become a vendor.',
        'phone' => 'Already have an account? Log in — one account can both book services and become a vendor.',
    ]);

    $this->assertGuest();
});

it('rejects registration without a valid phone number or accepted terms', function () {
    $this->post('/register', [
        'name' => 'Missing Fields',
        'email' => 'missing@example.com',
        'phone' => '',
        'password' => 'StrongPass123!',
        'password_confirmation' => 'StrongPass123!',
    ])->assertSessionHasErrors(['phone', 'terms']);

    $this->assertGuest();
});

it('shares a three-per-minute registration rate limit across both paths', function () {
    for ($attempt = 0; $attempt < 3; $attempt++) {
        $this->post('/register', [])->assertSessionHasErrors();
    }

    $this->post('/register/vendor', [])->assertStatus(429);
});

it('redirects authenticated marketplace users from vendor registration to onboarding and forbids staff', function () {
    $client = User::where('email', 'client@kachei.test')->firstOrFail();
    $admin = User::where('email', 'admin@kachei-internal.test')->firstOrFail();

    $this->actingAs($client)
        ->get('/register/vendor')
        ->assertRedirect('/vendor/onboarding/business');

    $this->actingAs($admin)
        ->get('/register/vendor')
        ->assertForbidden();
});

it('keeps the Fortify auth routes as the single owner of their names', function () {
    expect(Route::has('login'))->toBeTrue()
        ->and(Route::has('logout'))->toBeTrue()
        ->and(Route::has('password.request'))->toBeTrue()
        ->and(Route::has('password.email'))->toBeTrue()
        ->and(Route::has('password.update'))->toBeTrue()
        ->and(Route::has('verification.notice'))->toBeTrue()
        ->and(Route::has('verification.send'))->toBeTrue()
        ->and(Route::has('register'))->toBeFalse()
        ->and(Route::has('register.customer.show'))->toBeTrue()
        ->and(Route::has('register.customer.store'))->toBeTrue()
        ->and(Route::has('register.vendor.show'))->toBeTrue()
        ->and(Route::has('register.vendor.store'))->toBeTrue()
        ->and(Route::has('admin.login'))->toBeFalse()
        ->and(Route::has('admin.password.request'))->toBeFalse()
        ->and(Route::has('admin.activate'))->toBeFalse()
        ->and(Route::has('admin.setup'))->toBeFalse()
        ->and(Route::has('admin.reauthenticate'))->toBeFalse()
        ->and(Route::has('support.login'))->toBeFalse()
        ->and(Route::has('support.password.request'))->toBeFalse()
        ->and(Route::has('support.activate'))->toBeFalse();
});
