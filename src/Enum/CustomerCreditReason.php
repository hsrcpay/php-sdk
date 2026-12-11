<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why credit was issued or adjusted.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CustomerCreditReason
{
    /** A subscription was downgraded with proration. */
    public const PRORATION_DOWNGRADE = 'PRORATION_DOWNGRADE';
    /** Unused time of a paid period, returned when a subscription was canceled with proration. */
    public const PRORATION_CANCELLATION = 'PRORATION_CANCELLATION';
    /** Issued or adjusted by hand. */
    public const MANUAL = 'MANUAL';
    /** Applied to an invoice. */
    public const INVOICE_APPLY = 'INVOICE_APPLY';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PRORATION_DOWNGRADE, self::PRORATION_CANCELLATION, self::MANUAL, self::INVOICE_APPLY];
    }
}
