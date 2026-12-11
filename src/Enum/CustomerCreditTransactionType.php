<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What a credit transaction did.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CustomerCreditTransactionType
{
    /** Credit was granted. */
    public const ISSUE = 'ISSUE';
    /** Credit was applied to an invoice. */
    public const APPLY = 'APPLY';
    /** The balance was corrected by hand. */
    public const ADJUST = 'ADJUST';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ISSUE, self::APPLY, self::ADJUST];
    }
}
