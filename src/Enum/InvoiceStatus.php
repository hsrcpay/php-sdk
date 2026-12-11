<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of an invoice.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class InvoiceStatus
{
    /** Editable; not billed yet. */
    public const DRAFT = 'draft';
    /** Finalized and waiting for payment. */
    public const OPEN = 'open';
    /** Paid. */
    public const PAID = 'paid';
    /** Voided. */
    public const VOID = 'void';
    /** Its payment window ended. */
    public const EXPIRED = 'expired';
    /** Written off; can still be paid or voided. */
    public const UNCOLLECTIBLE = 'uncollectible';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DRAFT, self::OPEN, self::PAID, self::VOID, self::EXPIRED, self::UNCOLLECTIBLE];
    }
}
