<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a charge.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ChargeStatus
{
    /** Created, not sent to the provider yet. */
    public const CREATED = 'CREATED';
    /** The customer must complete a step (3D Secure, a redirect, a QR code or a transfer). */
    public const REQUIRES_ACTION = 'REQUIRES_ACTION';
    /** Authorized by the issuer. */
    public const AUTHORIZED = 'AUTHORIZED';
    /** Authorized and waiting for capture. */
    public const REQUIRES_CAPTURE = 'REQUIRES_CAPTURE';
    /** Part of the authorized amount was captured. */
    public const PARTIALLY_CAPTURED = 'PARTIALLY_CAPTURED';
    /** Captured. */
    public const CAPTURED = 'CAPTURED';
    /** Canceled (voided). */
    public const CANCELED = 'CANCELED';
    /** Failed. */
    public const FAILED = 'FAILED';
    /** Refunded. */
    public const REFUNDED = 'REFUNDED';
    /** Expired. */
    public const EXPIRED = 'EXPIRED';
    /** Declined by the issuer or the provider. */
    public const DECLINED = 'DECLINED';
    /** Async methods: the provider saw the payment and it is not final yet. */
    public const PROCESSING = 'PROCESSING';
    /** Crypto: less than the quote arrived, outside the tolerance. */
    public const UNDERPAID = 'UNDERPAID';
    /** Crypto: more than the quote arrived, outside the tolerance. */
    public const OVERPAID = 'OVERPAID';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CREATED, self::REQUIRES_ACTION, self::AUTHORIZED, self::REQUIRES_CAPTURE, self::PARTIALLY_CAPTURED, self::CAPTURED, self::CANCELED, self::FAILED, self::REFUNDED, self::EXPIRED, self::DECLINED, self::PROCESSING, self::UNDERPAID, self::OVERPAID];
    }
}
