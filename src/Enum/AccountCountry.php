<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Country of an account.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AccountCountry
{
    /** United States. */
    public const US = 'US';
    /** Türkiye. */
    public const TR = 'TR';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::US, self::TR];
    }
}
