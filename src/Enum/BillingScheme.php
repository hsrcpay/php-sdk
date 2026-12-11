<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How the amount of a price is computed.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class BillingScheme
{
    /** One amount per unit. */
    public const PER_UNIT = 'per_unit';
    /** Amounts from a tier table. */
    public const TIERED = 'tiered';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PER_UNIT, self::TIERED];
    }
}
