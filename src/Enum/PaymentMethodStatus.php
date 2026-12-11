<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Whether a payment method can be used.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PaymentMethodStatus
{
    /** Can be used. */
    public const ACTIVE = 'ACTIVE';
    /** Can no longer be used. */
    public const INACTIVE = 'INACTIVE';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::INACTIVE];
    }
}
