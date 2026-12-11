<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Period of a metered allowance or a credit grant.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class EntitlementPeriod
{
    /** Per day. */
    public const DAY = 'day';
    /** Per week. */
    public const WEEK = 'week';
    /** Per month. */
    public const MONTH = 'month';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DAY, self::WEEK, self::MONTH];
    }
}
