<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Who caused a timeline entry.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TimelineActor
{
    /** The platform. */
    public const SYSTEM = 'system';
    /** The payment provider. */
    public const PROVIDER = 'provider';
    /** The merchant. */
    public const MERCHANT = 'merchant';
    /** The customer. */
    public const CUSTOMER = 'customer';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SYSTEM, self::PROVIDER, self::MERCHANT, self::CUSTOMER];
    }
}
