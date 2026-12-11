<?php

namespace App\Support;

class PhoneValidator
{
    /**
     * Normalize and validate an Indian mobile number.
     * Accepts 10 digits starting with 6-9, optionally prefixed with +91, 91, or 0.
     *
     * @return string|null Normalized E.164 number (+91XXXXXXXXXX) or null if invalid.
     */
    public static function normalizeIndianPhone(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        // Remove spaces, hyphens, parentheses, and dots
        $cleaned = preg_replace('/[\s\-\(\)\.]+/', '', trim($phone));
        if ($cleaned === '') {
            return null;
        }

        if (str_starts_with($cleaned, '+91')) {
            $national = substr($cleaned, 3);
        } elseif (str_starts_with($cleaned, '91') && strlen($cleaned) === 12) {
            $national = substr($cleaned, 2);
        } elseif (str_starts_with($cleaned, '0') && strlen($cleaned) === 11) {
            $national = substr($cleaned, 1);
        } else {
            $national = $cleaned;
        }

        if (!preg_match('/^[6-9]\d{9}$/', $national)) {
            return null;
        }

        return '+91' . $national;
    }

    /**
     * Check if the given country name represents India.
     */
    public static function isIndia(?string $country): bool
    {
        return $country !== null && strcasecmp(trim($country), 'India') === 0;
    }
}
