<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\AccountType;
use App\Enums\IntendedType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleUserSeeder extends Seeder
{
  /**
   * Staff permissions kept deliberately coarse for Phase 1.
   *
   * @var list<string>
   */
  private array $permissions = [
    'verify-vendors',
    'resolve-disputes',
    'moderate-reviews',
    'view-audit-log',
    'manage-users',
    'view-financials',
    'manage-categories',
    'manage-settings',
  ];

  /**
   * Seed staff roles, permissions, and the four Phase 1 demo accounts.
   */
  public function run(): void
  {
    $guard = config('auth.defaults.guard', 'web');

    foreach ($this->permissions as $permission) {
      Permission::findOrCreate($permission, $guard);
    }

    app(PermissionRegistrar::class)->forgetCachedPermissions();

    Role::findOrCreate('admin', $guard)
      ->syncPermissions(Permission::whereIn('name', $this->permissions)->get());

    Role::findOrCreate('support', $guard)
      ->syncPermissions(
        Permission::whereIn('name', ['resolve-disputes', 'moderate-reviews'])->get()
      );

    app(PermissionRegistrar::class)->forgetCachedPermissions();

    $this->seedUser(
      name: 'Kachei Admin',
      email: 'admin@kachei-internal.test',
      accountType: AccountType::Staff,
      intendedType: null,
      role: 'admin',
    );

    $this->seedUser(
      name: 'Kachei Support',
      email: 'support@kachei-internal.test',
      accountType: AccountType::Staff,
      intendedType: null,
      role: 'support',
    );

    $this->seedUser(
      name: 'Nusrat Client',
      email: 'client@kachei.test',
      accountType: AccountType::Marketplace,
      intendedType: IntendedType::Client,
      role: null,
    );

    $this->seedUser(
      name: 'Rafiq Vendor',
      email: 'vendor@kachei.test',
      accountType: AccountType::Marketplace,
      intendedType: IntendedType::Vendor,
      role: null,
    );
  }

  /**
   * Create a verified demo account and attach the Spatie role when one is given.
   */
  private function seedUser(
    string $name,
    string $email,
    AccountType $accountType,
    ?IntendedType $intendedType,
    ?string $role,
  ): void {
    $user = User::firstOrCreate(
      ['email' => $email],
      [
        'name' => $name,
        'phone' => null,
        'password' => 'password',
        'account_type' => $accountType,
        'intended_type' => $intendedType,
        'status' => AccountStatus::Active,
        'locale' => 'en',
        'email_verified_at' => now(),
      ],
    );

    if ($role !== null) {
      $user->assignRole($role);
    }
  }
}
