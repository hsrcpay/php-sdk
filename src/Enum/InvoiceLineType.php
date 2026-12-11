<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Type of an invoice line. Only `custom`, `discount` and `tax` can be added by hand; the platform generates the
 * others.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class InvoiceLineType
{
    /** A subscription item for one period. */
    public const SUBSCRIPTION = 'subscription';
    /** Credit for the unused part of a period after a change. */
    public const PRORATION_CREDIT = 'proration_credit';
    /** Charge for the rest of a period after a change. */
    public const PRORATION_DEBIT = 'proration_debit';
    /** A custom amount. */
    public const CUSTOM = 'custom';
    /** A discount (negative amount). */
    public const DISCOUNT = 'discount';
    /** A tax. */
    public const TAX = 'tax';
    /** Customer credit applied to the invoice. */
    public const CREDIT = 'credit';
    /** Metered usage. */
    public const USAGE = 'usage';
    /** Usage above an included amount. */
    public const OVERAGE = 'overage';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SUBSCRIPTION, self::PRORATION_CREDIT, self::PRORATION_DEBIT, self::CUSTOM, self::DISCOUNT, self::TAX, self::CREDIT, self::USAGE, self::OVERAGE];
    }
}
