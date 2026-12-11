<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A warning on a passing check.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class EntitlementWarning
{
    /** Usage is above the limit and billed as overage. */
    public const OVERAGE = 'overage';
    /** Usage is close to the limit. */
    public const NEAR_LIMIT = 'near_limit';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::OVERAGE, self::NEAR_LIMIT];
    }
}
