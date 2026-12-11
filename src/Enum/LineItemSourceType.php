<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where a line item comes from.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class LineItemSourceType
{
    /** A custom line. */
    public const CUSTOM = 'CUSTOM';
    /** A catalog price. */
    public const PRODUCT_PRICE = 'PRODUCT_PRICE';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CUSTOM, self::PRODUCT_PRICE];
    }
}
