<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a rule orders its configs.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class RoutingStrategy
{
    /** In the listed order. */
    public const ORDERED = 'ordered';
    /** Cheapest first. */
    public const CHEAPEST = 'cheapest';
    /** Randomly by `weights`. */
    public const WEIGHTED = 'weighted';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ORDERED, self::CHEAPEST, self::WEIGHTED];
    }
}
