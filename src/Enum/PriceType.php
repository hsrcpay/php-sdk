<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Whether a price is paid once or on a schedule.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PriceType
{
    /** Billed on a schedule. */
    public const RECURRING = 'recurring';
    /** Paid once. */
    public const ONE_TIME = 'one_time';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::RECURRING, self::ONE_TIME];
    }
}
