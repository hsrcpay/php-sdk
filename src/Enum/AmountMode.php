<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where the amount of a checkout session or payment link comes from.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AmountMode
{
    /** A fixed amount. */
    public const FIXED = 'FIXED';
    /** The payer enters the amount within bounds. */
    public const CUSTOMER_INPUT = 'CUSTOMER_INPUT';
    /** The sum of catalog line items. */
    public const LINE_ITEMS = 'LINE_ITEMS';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::FIXED, self::CUSTOMER_INPUT, self::LINE_ITEMS];
    }
}
