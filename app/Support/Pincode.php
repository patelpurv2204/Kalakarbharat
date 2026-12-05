<?php

namespace App\Support;

/**
 * Offline validation and labelling for Indian pincodes.
 *
 * The first digit identifies the India Post circle, which is enough to reject
 * obviously fake codes and to show a human-readable region without shipping a
 * 19,000-row postal database or calling a third-party API on every save.
 */
class Pincode
{
    public const CIRCLES = [
        '1' => 'Delhi, Haryana, Punjab, Himachal Pradesh & Jammu-Kashmir',
        '2' => 'Uttar Pradesh & Uttarakhand',
        '3' => 'Rajasthan & Gujarat',
        '4' => 'Maharashtra, Madhya Pradesh & Chhattisgarh',
        '5' => 'Telangana, Andhra Pradesh & Karnataka',
        '6' => 'Tamil Nadu & Kerala',
        '7' => 'West Bengal, Odisha, Assam & the North East',
        '8' => 'Bihar & Jharkhand',
    ];

    /**
     * A real Indian pincode is six digits and never starts with 0 or 9.
     */
    public static function isValid(?string $value): bool
    {
        return is_string($value) && preg_match('/^[1-8][0-9]{5}$/', $value) === 1;
    }

    public static function normalise(?string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $value);

        return $digits === '' ? null : $digits;
    }

    public static function circle(?string $value): ?string
    {
        if (! self::isValid($value)) {
            return null;
        }

        return self::CIRCLES[$value[0]] ?? null;
    }
}
