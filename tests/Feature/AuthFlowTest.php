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

it('keeps the Fortify auth routes as the single owner of their names', function () {
  expect(Route::has('login'))->toBeTrue()
    ->and(Route::has('logout'))->toBeTrue()
    ->and(Route::has('password.request'))->toBeTrue()
    ->and(Route::has('password.email'))->toBeTrue()
    ->and(Route::has('password.update'))->toBeTrue()
    ->and(Route::has('verification.notice'))->toBeTrue()
    ->and(Route::has('verification.send'))->toBeTrue();
});
