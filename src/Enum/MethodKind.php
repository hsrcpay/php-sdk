<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Kind of payment method.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MethodKind
{
    /** A card. */
    public const CARD = 'card';
    /** A wallet such as Cash App Pay or Papara. */
    public const WALLET = 'wallet';
    /** A bank debit such as SEPA or ACH. */
    public const BANK_DEBIT = 'bank_debit';
    /** A bank transfer. */
    public const BANK_TRANSFER = 'bank_transfer';
    /** A crypto asset on one network. */
    public const CRYPTO = 'crypto';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CARD, self::WALLET, self::BANK_DEBIT, self::BANK_TRANSFER, self::CRYPTO];
    }
}
