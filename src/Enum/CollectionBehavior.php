<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How an invoice is collected.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CollectionBehavior
{
    /** The saved payment method is charged. */
    public const AUTO_CHARGE = 'auto_charge';
    /** The invoice is emailed to the customer for payment. */
    public const EMAIL = 'email';
    /** Nothing is sent or charged; the merchant collects it. */
    public const MANUAL = 'manual';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTO_CHARGE, self::EMAIL, self::MANUAL];
    }
}
