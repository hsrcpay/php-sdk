<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a meter.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MeterStatus
{
    /** Accepts events. */
    public const ACTIVE = 'active';
    /** Does not accept new events. */
    public const INACTIVE = 'inactive';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::INACTIVE];
    }
}
