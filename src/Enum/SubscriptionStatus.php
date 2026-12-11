<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a subscription.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionStatus
{
    /** Billing normally. */
    public const ACTIVE = 'active';
    /** In its trial period. */
    public const TRIALING = 'trialing';
    /** Created but not started yet. */
    public const PENDING = 'pending';
    /** A renewal payment failed and is being retried. */
    public const PAST_DUE = 'past_due';
    /** Dunning ended with `mark_unpaid`: suspended, no new invoices until the open one is paid. */
    public const UNPAID = 'unpaid';
    /** Ended. */
    public const CANCELED = 'canceled';
    /** The first payment has not succeeded yet. */
    public const INCOMPLETE = 'incomplete';
    /** The first payment never succeeded. */
    public const EXPIRED = 'expired';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::TRIALING, self::PENDING, self::PAST_DUE, self::UNPAID, self::CANCELED, self::INCOMPLETE, self::EXPIRED];
    }
}
