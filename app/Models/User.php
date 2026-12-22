<?php

namespace App\Models;

use App\Enums\AccountStatus;
use App\Enums\AccountType;
use App\Enums\IntendedType;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name',
    'email',
    'phone',
    'password',
    'account_type',
    'intended_type',
    'status',
    'locale',
    'avatar_path',
    'suspended_at',
    'suspension_reason',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'phone_verified_at' => 'datetime',
            'suspended_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'account_type' => AccountType::class,
            'intended_type' => IntendedType::class,
            'status' => AccountStatus::class,
        ];
    }

    /**
     * Determine if the account belongs to internal staff.
     */
    public function isStaff(): bool
    {
        return $this->account_type === AccountType::Staff;
    }

    /**
     * Determine if the account may use the application right now.
     */
    public function isActive(): bool
    {
        return $this->status === AccountStatus::Active;
    }

    /**
     * Resolve the dashboard route the user should land on after authentication.
     */
    public function redirectHomeRoute(): string
    {
        if ($this->isStaff()) {
            return $this->hasRole('admin') ? 'admin.dashboard' : 'support.dashboard';
        }

        return $this->intended_type === IntendedType::Vendor
            ? 'vendor.dashboard'
            : 'customer.dashboard';
    }
}
