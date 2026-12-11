<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Billing period unit of a recurring price.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PriceInterval
{
    /** Days. */
    public const DAY = 'day';
    /** Weeks. */
    public const WEEK = 'week';
    /** Months. */
    public const MONTH = 'month';
    /** Years. */
    public const YEAR = 'year';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DAY, self::WEEK, self::MONTH, self::YEAR];
    }
}
