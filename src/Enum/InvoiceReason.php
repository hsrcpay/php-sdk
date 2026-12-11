<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why an invoice was created.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class InvoiceReason
{
    /** Created by hand. */
    public const MANUAL = 'manual';
    /** First invoice of a subscription. */
    public const SUBSCRIPTION_CREATE = 'subscription_create';
    /** Renewal of a subscription. */
    public const SUBSCRIPTION_RENEWAL = 'subscription_renewal';
    /** A change of a subscription. */
    public const SUBSCRIPTION_UPDATE = 'subscription_update';
    /** Proration of a subscription change. */
    public const PRORATION = 'proration';
    /** Closing invoice of a canceled subscription. */
    public const SUBSCRIPTION_CANCELLATION = 'subscription_cancellation';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::MANUAL, self::SUBSCRIPTION_CREATE, self::SUBSCRIPTION_RENEWAL, self::SUBSCRIPTION_UPDATE, self::PRORATION, self::SUBSCRIPTION_CANCELLATION];
    }
}
