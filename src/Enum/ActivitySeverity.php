<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Severity of an activity event.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ActivitySeverity
{
    /** Routine. */
    public const INFO = 'INFO';
    /** Worth a look. */
    public const NOTICE = 'NOTICE';
    /** Possibly a problem. */
    public const WARNING = 'WARNING';
    /** Needs attention. */
    public const CRITICAL = 'CRITICAL';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::INFO, self::NOTICE, self::WARNING, self::CRITICAL];
    }
}
