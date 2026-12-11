<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How several sources of one feature merge into one value.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class FeatureAggregation
{
    /** On when any source is on. */
    public const ANY = 'any';
    /** The source with the highest priority wins. */
    public const PRIORITY = 'priority';
    /** All values together. */
    public const UNION = 'union';
    /** The highest value. */
    public const MAX = 'max';
    /** The lowest value. */
    public const MIN = 'min';
    /** The sum of the values. */
    public const SUM = 'sum';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ANY, self::PRIORITY, self::UNION, self::MAX, self::MIN, self::SUM];
    }
}
