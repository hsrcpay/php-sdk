<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a fractional number of packages becomes a whole one.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TransformQuantityRound
{
    /** Round up. */
    public const UP = 'up';
    /** Round down. */
    public const DOWN = 'down';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::UP, self::DOWN];
    }
}
