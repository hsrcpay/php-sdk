<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a payment.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PaymentStatus
{
    /** Created, waiting for confirm. */
    public const CREATED = 'CREATED';
    /** No method yet, or the last attempt failed. */
    public const REQUIRES_PAYMENT_METHOD = 'REQUIRES_PAYMENT_METHOD';
    /** The payer must complete a step: 3D Secure, a redirect, a QR code or a transfer. */
    public const REQUIRES_ACTION = 'REQUIRES_ACTION';
    /** An attempt is running, or the provider has not finished. */
    public const PROCESSING = 'PROCESSING';
    /** Crypto funds arrived outside the quote tolerance: accept or refund them. */
    public const REQUIRES_REVIEW = 'REQUIRES_REVIEW';
    /** Collected. */
    public const SUCCEEDED = 'SUCCEEDED';
    /** Authorized, waiting for capture. */
    public const AUTHORIZED = 'AUTHORIZED';
    /** Canceled. */
    public const CANCELED = 'CANCELED';
    /** Refunded. */
    public const REFUNDED = 'REFUNDED';
    /** Expired. */
    public const EXPIRED = 'EXPIRED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CREATED, self::REQUIRES_PAYMENT_METHOD, self::REQUIRES_ACTION, self::PROCESSING, self::REQUIRES_REVIEW, self::SUCCEEDED, self::AUTHORIZED, self::CANCELED, self::REFUNDED, self::EXPIRED];
    }
}
