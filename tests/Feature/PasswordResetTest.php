<?php

use App\Models\User;
use Database\Seeders\RoleUserSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;

beforeEach(function () {
  $this->seed(RoleUserSeeder::class);
});

it('renders the forgot password and reset password screens', function () {
  $this->get('/forgot-password')->assertOk()->assertSee('Reset your password');
  $this->get('/reset-password/example-token?email=client@kachei.test')
    ->assertOk()
    ->assertSee('Set a new password');
});

it('sends a reset link notification for a known email', function () {
  Notification::fake();

  $user = User::where('email', 'client@kachei.test')->firstOrFail();

  $this->post('/forgot-password', ['email' => $user->email])
    ->assertSessionHas('status');

  Notification::assertSentTo($user, ResetPassword::class);
});

it('does not reveal whether an unknown email exists', function () {
  Notification::fake();

  $this->post('/forgot-password', ['email' => 'nobody@kachei.test'])
    ->assertSessionHasErrors('email');

  Notification::assertNothingSent();
});

it('resets the password with a valid token', function () {
  $user = User::where('email', 'client@kachei.test')->firstOrFail();
  $token = Password::broker()->createToken($user);

  $this->post('/reset-password', [
    'token' => $token,
    'email' => $user->email,
    'password' => 'BrandNewPass1!',
    'password_confirmation' => 'BrandNewPass1!',
  ])->assertRedirect(route('login'));

  expect(Hash::check('BrandNewPass1!', $user->refresh()->password))->toBeTrue();
});

it('rejects a reset with an invalid token', function () {
  $user = User::where('email', 'client@kachei.test')->firstOrFail();

  $this->post('/reset-password', [
    'token' => 'not-a-real-token',
    'email' => $user->email,
    'password' => 'BrandNewPass1!',
    'password_confirmation' => 'BrandNewPass1!',
  ])->assertSessionHasErrors('email');

  expect(Hash::check('password', $user->refresh()->password))->toBeTrue();
});
