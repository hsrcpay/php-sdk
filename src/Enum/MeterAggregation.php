<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a meter turns the events of one customer into a usage value.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MeterAggregation
{
    /** Sum of the values. */
    public const SUM = 'sum';
    /** Number of events. */
    public const COUNT = 'count';
    /** The latest value. */
    public const LAST = 'last';
    /** The highest value. */
    public const MAX = 'max';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SUM, self::COUNT, self::LAST, self::MAX];
    }
}
