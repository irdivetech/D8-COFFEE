<?php

namespace App\Helpers;

class Format
{
    /**
     * Format number to Indonesian Rupiah representation: RP 25,000.00
     */
    public static function rupiah(float $amount, bool $withDecimal = true): string
    {
        if ($withDecimal) {
            return 'RP ' . number_format($amount, 2, '.', ',');
        }
        return 'RP ' . number_format($amount, 0, '.', ',');
    }

    /**
     * Generate unique D8 order code e.g. D8-9842
     */
    public static function generateOrderCode(): string
    {
        return 'D8-' . date('ymd') . '-' . strtoupper(substr(uniqid(), -4));
    }
}
