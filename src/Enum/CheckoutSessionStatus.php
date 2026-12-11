<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Lifecycle of a checkout session.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CheckoutSessionStatus
{
    /** Waiting for the payer. */
    public const PENDING = 'PENDING';
    /** Prepared: a payment is being confirmed. */
    public const PROCESSING = 'PROCESSING';
    /** Paid. */
    public const COMPLETED = 'COMPLETED';
    /** Ran out of time. */
    public const EXPIRED = 'EXPIRED';
    /** Cancelled. */
    public const CANCELLED = 'CANCELLED';
    /** The payment failed. */
    public const FAILED = 'FAILED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PENDING, self::PROCESSING, self::COMPLETED, self::EXPIRED, self::CANCELLED, self::FAILED];
    }
}
