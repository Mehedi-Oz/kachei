<?php

namespace App\Enums;

enum AccountType: string
{
    case Marketplace = 'marketplace';
    case Staff = 'staff';

    /**
     * Get the human-readable label for the account type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Marketplace => 'Marketplace',
            self::Staff => 'Staff',
        };
    }

    /**
     * Determine if the account type belongs to internal staff.
     */
    public function isStaff(): bool
    {
        return $this === self::Staff;
    }
}
