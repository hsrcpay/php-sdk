<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A bank debit scheme.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class BankDebitScheme
{
    /** SEPA Direct Debit. */
    public const SEPA = 'sepa';
    /** ACH debit. */
    public const ACH = 'ach';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SEPA, self::ACH];
    }
}
