<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Severity of a timeline entry.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TimelineSeverity
{
    /** Neutral. */
    public const NEUTRAL = 'neutral';
    /** Information. */
    public const INFO = 'info';
    /** Success. */
    public const SUCCESS = 'success';
    /** Warning. */
    public const WARNING = 'warning';
    /** Failure. */
    public const DANGER = 'danger';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NEUTRAL, self::INFO, self::SUCCESS, self::WARNING, self::DANGER];
    }
}
