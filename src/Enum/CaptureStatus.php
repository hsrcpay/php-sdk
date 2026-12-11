<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a provider capture record.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CaptureStatus
{
    /** Completed. */
    public const COMPLETED = 'COMPLETED';
    /** Failed. */
    public const FAILED = 'FAILED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::COMPLETED, self::FAILED];
    }
}
