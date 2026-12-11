<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a subscription change.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionChangeStatus
{
    /** Not applied yet: waiting for its effective date, or for its proration invoice to be paid. */
    public const PENDING_PAYMENT = 'pending_payment';
    /** Applied to the subscription. */
    public const APPLIED = 'applied';
    /** Its proration invoice failed; the subscription kept its items. */
    public const PAYMENT_FAILED = 'payment_failed';
    /** Its proration invoice stayed unpaid; the subscription kept its items. */
    public const EXPIRED = 'expired';
    /** Canceled before it applied. */
    public const CANCELED = 'canceled';
    /** Replaced by a later change. */
    public const SUPERSEDED = 'superseded';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PENDING_PAYMENT, self::APPLIED, self::PAYMENT_FAILED, self::EXPIRED, self::CANCELED, self::SUPERSEDED];
    }
}
