<?php

namespace App\Enums;

enum OtpPurpose: string
{
    case PhoneVerification = 'phone_verification';
    case Login = 'login';
    case PasswordReset = 'password_reset';

    /**
     * Get the human-readable label for the OTP purpose.
     */
    public function label(): string
    {
        return match ($this) {
            self::PhoneVerification => 'Phone verification',
            self::Login => 'Login',
            self::PasswordReset => 'Password reset',
        };
    }
}
