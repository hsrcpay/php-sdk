<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What an address is used for.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AddressType
{
    /** Billing address. */
    public const BILLING = 'BILLING';
    /** Shipping address. */
    public const SHIPPING = 'SHIPPING';
    /** Both billing and shipping. */
    public const BOTH = 'BOTH';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::BILLING, self::SHIPPING, self::BOTH];
    }
}
