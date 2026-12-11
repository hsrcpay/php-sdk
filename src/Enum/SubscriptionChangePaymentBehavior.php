<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What an immediate change that owes a proration does before its invoice is paid.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionChangePaymentBehavior
{
    /** The change waits for its invoice: applied once paid, ended when the invoice fails or expires. */
    public const PENDING_IF_INCOMPLETE = 'pending_if_incomplete';
    /** The change applies at once; the invoice is collected afterwards. */
    public const ALLOW_INCOMPLETE = 'allow_incomplete';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PENDING_IF_INCOMPLETE, self::ALLOW_INCOMPLETE];
    }
}
