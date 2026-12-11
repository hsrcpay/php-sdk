<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Billing period unit in a line item's catalog snapshot. Upper case, unlike `crate::prices::PriceInterval`.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class BillingInterval
{
    /** Days. */
    public const DAY = 'DAY';
    /** Weeks. */
    public const WEEK = 'WEEK';
    /** Months. */
    public const MONTH = 'MONTH';
    /** Years. */
    public const YEAR = 'YEAR';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DAY, self::WEEK, self::MONTH, self::YEAR];
    }
}
