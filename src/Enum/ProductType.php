<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Kind of product. Fixed at creation.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ProductType
{
    /** Anything that is not a physical good. */
    public const SERVICE = 'service';
    /** A physical good: the shipping fields are allowed. */
    public const GOOD = 'good';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SERVICE, self::GOOD];
    }
}
