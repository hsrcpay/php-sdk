<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why a payment was refunded.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class RefundReason
{
    /** No specific reason. */
    public const DEFAULT = 'DEFAULT';
    /** The customer asked for it. */
    public const CUSTOMER_REQUEST = 'CUSTOMER_REQUEST';
    /** The goods went back into stock. */
    public const RESTOCK = 'RESTOCK';
    /** The payment was fraudulent. */
    public const FRAUD = 'FRAUD';
    /** Another reason, described in `reason_other`. */
    public const OTHER = 'OTHER';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DEFAULT, self::CUSTOMER_REQUEST, self::RESTOCK, self::FRAUD, self::OTHER];
    }
}
