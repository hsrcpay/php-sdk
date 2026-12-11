<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Kind of feature. Fixed at creation; decides the shape of its `EntitlementValue`.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class FeatureType
{
    /** On or off. */
    public const BOOLEAN = 'boolean';
    /** A configuration value. */
    public const CONFIG = 'config';
    /** A number of units, such as seats. */
    public const CAPACITY = 'capacity';
    /** Usage allowance per period, measured by a meter. */
    public const METERED = 'metered';
    /** A rate limit. */
    public const RATE = 'rate';
    /** A credit balance. */
    public const CREDIT = 'credit';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::BOOLEAN, self::CONFIG, self::CAPACITY, self::METERED, self::RATE, self::CREDIT];
    }
}
