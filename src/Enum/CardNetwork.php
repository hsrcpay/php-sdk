<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A card network, in lowercase.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CardNetwork
{
    /** Visa. */
    public const VISA = 'visa';
    /** Mastercard. */
    public const MASTERCARD = 'mastercard';
    /** Troy. */
    public const TROY = 'troy';
    /** American Express. */
    public const AMEX = 'amex';
    /** Discover. */
    public const DISCOVER = 'discover';
    /** Maestro. */
    public const MAESTRO = 'maestro';
    /** UnionPay. */
    public const UNIONPAY = 'unionpay';
    /** Diners Club. */
    public const DINERS = 'diners';
    /** JCB. */
    public const JCB = 'jcb';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::VISA, self::MASTERCARD, self::TROY, self::AMEX, self::DISCOVER, self::MAESTRO, self::UNIONPAY, self::DINERS, self::JCB];
    }
}
