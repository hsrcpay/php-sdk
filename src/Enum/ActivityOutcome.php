<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Outcome of an activity event.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ActivityOutcome
{
    /** The action succeeded. */
    public const SUCCESS = 'SUCCESS';
    /** The action failed. */
    public const FAILURE = 'FAILURE';
    /** The action was refused. */
    public const DENIED = 'DENIED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SUCCESS, self::FAILURE, self::DENIED];
    }
}
