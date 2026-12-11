<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * When a payment is captured.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CaptureMethod
{
    /** Captured on success (the default). */
    public const AUTOMATIC = 'automatic';
    /** Only authorized; capture it later with `payments().capture(..)`. */
    public const MANUAL = 'manual';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTOMATIC, self::MANUAL];
    }
}
