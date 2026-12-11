<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Type of a credit ledger entry.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CreditLedgerEntryType
{
    /** Credit was granted. */
    public const GRANT = 'GRANT';
    /** Credit was spent. */
    public const CONSUME = 'CONSUME';
    /** Credit expired. */
    public const EXPIRE = 'EXPIRE';
    /** Credit was carried into a new period. */
    public const ROLLOVER = 'ROLLOVER';
    /** The balance was corrected by hand. */
    public const ADJUST = 'ADJUST';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::GRANT, self::CONSUME, self::EXPIRE, self::ROLLOVER, self::ADJUST];
    }
}
