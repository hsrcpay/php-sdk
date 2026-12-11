<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a subscription item.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionItemStatus
{
    /** Billed in the current period. */
    public const ACTIVE = 'active';
    /** Replaced by another item through a plan change. */
    public const REPLACED = 'replaced';
    /** Removed from the subscription. */
    public const CANCELED = 'canceled';
    /** Waiting for the payment of the change that added it. */
    public const PENDING_ACTIVATION = 'pending_activation';
    /** Added by a change that applies at the end of the period. */
    public const SCHEDULED = 'scheduled';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::REPLACED, self::CANCELED, self::PENDING_ACTIVATION, self::SCHEDULED];
    }
}
