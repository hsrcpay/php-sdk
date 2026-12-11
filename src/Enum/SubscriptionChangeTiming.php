<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * When a plan or quantity change takes effect.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionChangeTiming
{
    /** Now, with proration for the rest of the current period. */
    public const IMMEDIATE = 'immediate';
    /** At the end of the current period, before it renews; nothing is prorated. */
    public const PERIOD_END = 'period_end';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::IMMEDIATE, self::PERIOD_END];
    }
}
