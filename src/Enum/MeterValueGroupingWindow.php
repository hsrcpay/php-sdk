<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Size of the windows of event summaries. Windows are aligned to UTC hours or UTC days.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MeterValueGroupingWindow
{
    /** One UTC hour. */
    public const HOUR = 'hour';
    /** One UTC day. */
    public const DAY = 'day';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::HOUR, self::DAY];
    }
}
