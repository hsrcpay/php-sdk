<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Who initiates a payment with a saved method.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class Reuse
{
    /** The customer is present. */
    public const CUSTOMER_INITIATED = 'customer_initiated';
    /** The merchant charges without the customer. */
    public const MERCHANT_INITIATED = 'merchant_initiated';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CUSTOMER_INITIATED, self::MERCHANT_INITIATED];
    }
}
