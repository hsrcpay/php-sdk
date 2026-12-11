<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of the dunning cycle of a subscription.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DunningStatus
{
    /** No failed payment is being retried. */
    public const NONE = 'none';
    /** Failed payments are being retried. */
    public const ACTIVE = 'active';
    /** Every retry was used. */
    public const EXHAUSTED = 'exhausted';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NONE, self::ACTIVE, self::EXHAUSTED];
    }
}
