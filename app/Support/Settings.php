<?php

namespace App\Support;

class Settings
{
    public const DEFAULTS = [
        'currency'        => '$',
        'low_stock_limit' => 10,
        'per_page'        => 8,
    ];

    /** Logged-in user ki setting, nahi mili to default */
    public static function get(string $key)
    {
        $user = auth()->user();
        $value = $user ? data_get($user->settings ?? [], $key) : null;

        return $value ?? self::DEFAULTS[$key];
    }

    public static function currency(): string
    {
        return (string) self::get('currency');
    }

    public static function lowStock(): int
    {
        return (int) self::get('low_stock_limit');
    }

    public static function perPage(): int
    {
        return max(5, (int) self::get('per_page'));
    }

    /** 1234567.5 -> ₹12,34,567.50  ya  $1,234,567.50 */
    public static function money(float|int|string|null $amount): string
    {
        $amount = (float) $amount;
        $symbol = self::currency();
        $sign = $amount < 0 ? '-' : '';
        $amount = abs($amount);

        $formatted = $symbol === '₹' ? self::indian($amount) : number_format($amount, 2);

        return $sign . $symbol . $formatted;
    }

    /** Bharat ka tareeka: aakhri 3 ank, phir 2-2 ank par comma */
    private static function indian(float $amount): string
    {
        [$int, $decimals] = explode('.', number_format($amount, 2, '.', ''));

        $last3 = substr($int, -3);
        $rest = substr($int, 0, -3);

        if ($rest !== '') {
            $int = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest) . ',' . $last3;
        }

        return $int . '.' . $decimals;
    }
}
