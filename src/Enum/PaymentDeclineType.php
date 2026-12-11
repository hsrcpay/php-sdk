<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Kind of the last payment decline.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PaymentDeclineType
{
    /** Retryable: insufficient funds, issuer unavailable, timeouts. */
    public const SOFT = 'soft';
    /** Not retryable with the same card: lost, stolen, closed or invalid card. */
    public const HARD = 'hard';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SOFT, self::HARD];
    }
}
