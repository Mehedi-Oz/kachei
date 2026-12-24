<?php

namespace App\Support;

class PhoneNormalizer
{
    /**
     * Normalize a Bangladeshi mobile number to E.164 format (+8801XXXXXXXXX).
     */
    public static function normalize(?string $phone): string
    {
        $raw = trim((string) $phone);

        if ($raw === '') {
            return '';
        }

        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if (str_starts_with($digits, '00880')) {
            $digits = substr($digits, 2);
        }

        $local = match (true) {
            strlen($digits) === 13 && str_starts_with($digits, '880') => '0'.substr($digits, 3),
            strlen($digits) === 11 && str_starts_with($digits, '01') => $digits,
            strlen($digits) === 10 && str_starts_with($digits, '1') => '0'.$digits,
            default => null,
        };

        if ($local === null || preg_match('/^01[3-9]\d{8}$/', $local) !== 1) {
            return $raw;
        }

        return '+880'.substr($local, 1);
    }
}
