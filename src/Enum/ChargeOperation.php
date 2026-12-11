<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Provider operation of an attempt.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ChargeOperation
{
    /** Authorize and capture in one call. */
    public const SALE = 'sale';
    /** Authorize only. */
    public const AUTHORIZE = 'authorize';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SALE, self::AUTHORIZE];
    }
}
