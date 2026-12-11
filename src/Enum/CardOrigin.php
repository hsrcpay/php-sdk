<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where a card was issued, relative to the account.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CardOrigin
{
    /** Issued in the account's country. */
    public const DOMESTIC = 'domestic';
    /** Issued abroad. */
    public const INTERNATIONAL = 'international';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::DOMESTIC, self::INTERNATIONAL];
    }
}
