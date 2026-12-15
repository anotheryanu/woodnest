<?php

namespace App\Support;

/**
 * WoodNest transacts in Indonesian Rupiah only. Rupiah has no minor unit,
 * so every amount is stored, calculated and sent to Midtrans as an integer.
 */
final class Money
{
    public const CURRENCY = 'IDR';

    /**
     * Format an integer rupiah amount for display, e.g. 1500000 -> Rp1.500.000.
     */
    public static function format(int|float|string|null $amount): string
    {
        return 'Rp'.number_format(self::toInteger($amount), 0, ',', '.');
    }

    /**
     * Normalise any stored amount into whole rupiah.
     */
    public static function toInteger(int|float|string|null $amount): int
    {
        if ($amount === null) {
            return 0;
        }

        return (int) round((float) $amount);
    }

    /**
     * Amount exactly as Midtrans expects it: an integer, no decimals.
     */
    public static function toMidtransAmount(int|float|string|null $amount): int
    {
        return self::toInteger($amount);
    }

    /**
     * Parse a user supplied rupiah string such as "1.500.000" or "Rp 1.500.000".
     */
    public static function parse(string $value): int
    {
        $digits = preg_replace('/[^0-9]/', '', $value) ?? '';

        return $digits === '' ? 0 : (int) $digits;
    }
}
