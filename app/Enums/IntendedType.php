<?php

namespace App\Enums;

enum IntendedType: string
{
    case Client = 'client';
    case Vendor = 'vendor';

    /**
     * Get the human-readable label for the intended marketplace type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Client => 'Client',
            self::Vendor => 'Vendor',
        };
    }
}
