<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How the quantity of a recurring price is known.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class UsageType
{
    /** A quantity fixed in advance, such as seats. */
    public const LICENSED = 'licensed';
    /** Usage reported through a meter. */
    public const METERED = 'metered';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::LICENSED, self::METERED];
    }
}
