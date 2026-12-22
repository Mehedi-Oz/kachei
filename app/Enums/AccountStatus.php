<?php

namespace App\Enums;

enum AccountStatus: string
{
    case Active = 'active';
    case Suspended = 'suspended';
    case Banned = 'banned';

    /**
     * Get the human-readable label for the account status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Active',
            self::Suspended => 'Suspended',
            self::Banned => 'Banned',
        };
    }

    /**
     * Determine if the account may use the application right now.
     */
    public function isActive(): bool
    {
        return $this === self::Active;
    }

    /**
     * Determine if the status blocks authentication and every authenticated request.
     */
    public function isBlocked(): bool
    {
        return ! $this->isActive();
    }
}
