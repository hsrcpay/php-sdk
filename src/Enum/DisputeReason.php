<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why the cardholder disputes the charge.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DisputeReason
{
    /** The cardholder did not authorize the charge. */
    public const FRAUDULENT = 'fraudulent';
    /** The cardholder was charged twice. */
    public const DUPLICATE = 'duplicate';
    /** The goods or service never arrived. */
    public const PRODUCT_NOT_RECEIVED = 'product_not_received';
    /** The goods or service were not as described. */
    public const PRODUCT_UNACCEPTABLE = 'product_unacceptable';
    /** A canceled subscription was still charged. */
    public const SUBSCRIPTION_CANCELED = 'subscription_canceled';
    /** A promised refund was not made. */
    public const CREDIT_NOT_PROCESSED = 'credit_not_processed';
    /** The cardholder does not recognize the charge. */
    public const UNRECOGNIZED = 'unrecognized';
    /** Any other reason. */
    public const GENERAL = 'general';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::FRAUDULENT, self::DUPLICATE, self::PRODUCT_NOT_RECEIVED, self::PRODUCT_UNACCEPTABLE, self::SUBSCRIPTION_CANCELED, self::CREDIT_NOT_PROCESSED, self::UNRECOGNIZED, self::GENERAL];
    }
}
