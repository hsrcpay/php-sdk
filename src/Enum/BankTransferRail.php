<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A bank transfer rail.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class BankTransferRail
{
    /** EFT. */
    public const EFT = 'eft';
    /** FAST. */
    public const FAST = 'fast';
    /** SWIFT. */
    public const SWIFT = 'swift';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::EFT, self::FAST, self::SWIFT];
    }
}
