<?php

namespace App\Helpers;

class CurrencyHelper
{
    /**
     * Format amount with currency symbol
     *
     * @param float $amount
     * @param string $currency
     * @return string
     */
    public static function format(float $amount, string $currency = 'LKR'): string
    {
        return $currency . ' ' . number_format($amount, 2);
    }

    /**
     * Get currency symbol from config
     *
     * @return string
     */
    public static function symbol(): string
    {
        return config('app.currency.symbol', 'LKR');
    }

    /**
     * Get currency code from config
     *
     * @return string
     */
    public static function code(): string
    {
        return config('app.currency.code', 'LKR');
    }

    /**
     * Format amount with default currency from config
     *
     * @param float $amount
     * @return string
     */
    public static function formatDefault(float $amount): string
    {
        return self::format($amount, self::symbol());
    }
}