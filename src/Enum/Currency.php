<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * ISO 4217 currency of an amount.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class Currency
{
    /** US dollar. */
    public const USD = 'USD';
    /** Turkish lira. */
    public const TRY = 'TRY';
    /** Euro. */
    public const EUR = 'EUR';
    /** Pound sterling. */
    public const GBP = 'GBP';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::USD, self::TRY, self::EUR, self::GBP];
    }
}
