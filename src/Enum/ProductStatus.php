<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Lifecycle of a product.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ProductStatus
{
    /** Can be sold. */
    public const ACTIVE = 'active';
    /** Kept, but cannot be sold until made active again. */
    public const INACTIVE = 'inactive';
    /** Retired for good. */
    public const ARCHIVED = 'archived';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::INACTIVE, self::ARCHIVED];
    }
}
