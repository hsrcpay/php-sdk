<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Window of a rate limit.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class RateWindow
{
    /** Per second. */
    public const SECOND = 'second';
    /** Per minute. */
    public const MINUTE = 'minute';
    /** Per hour. */
    public const HOUR = 'hour';
    /** Per day. */
    public const DAY = 'day';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SECOND, self::MINUTE, self::HOUR, self::DAY];
    }
}
