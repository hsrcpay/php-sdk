<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where a sample card's token comes from.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CardTokenSource
{
    /** A plain card (the default). */
    public const NONE = 'none';
    /** Apple Pay. */
    public const APPLE_PAY = 'apple_pay';
    /** Google Pay. */
    public const GOOGLE_PAY = 'google_pay';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NONE, self::APPLE_PAY, self::GOOGLE_PAY];
    }
}
