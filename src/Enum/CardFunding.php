<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a card is funded.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CardFunding
{
    /** Credit card. */
    public const CREDIT = 'credit';
    /** Debit card. */
    public const DEBIT = 'debit';
    /** Prepaid card. */
    public const PREPAID = 'prepaid';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CREDIT, self::DEBIT, self::PREPAID];
    }
}
