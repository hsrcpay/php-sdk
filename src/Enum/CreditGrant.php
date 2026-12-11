<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * When credits are granted.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CreditGrant
{
    /** Once. */
    public const ONCE = 'once';
    /** Every period. */
    public const PER_PERIOD = 'per_period';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ONCE, self::PER_PERIOD];
    }
}
