<?php

use App\Models\Setting;

if (! function_exists('platform_fee_visible')) {
    /**
     * Admin-controlled switch: should the platform fee be shown to users?
     */
    function platform_fee_visible(): bool
    {
        return Setting::platformFeeVisible();
    }
}

if (! function_exists('inr_short')) {
    /**
     * Format an amount in rupees with a compact Indian unit suffix.
     *
     * 1,000        -> "5,000" style handled by plain number_format below
     * 5,000        -> "5k"
     * 500,000      -> "5L"
     * 21,00,000    -> "21L"
     * 2,10,00,000  -> "2.1Cr"
     */
    function inr_short($amount): string
    {
        $value = (float) $amount;
        $abs = abs($value);

        if ($abs >= 10000000) {
            return rtrim(rtrim(number_format($value / 10000000, 2, '.', ''), '0'), '.').'Cr';
        }

        if ($abs >= 100000) {
            return rtrim(rtrim(number_format($value / 100000, 2, '.', ''), '0'), '.').'L';
        }

        if ($abs >= 1000) {
            return rtrim(rtrim(number_format($value / 1000, 1, '.', ''), '0'), '.').'k';
        }

        return number_format($value, 0, '.', '');
    }
}
