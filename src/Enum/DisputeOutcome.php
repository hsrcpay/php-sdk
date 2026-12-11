<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * The decision played on a test dispute.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DisputeOutcome
{
    /** Decided in your favor. */
    public const WON = 'won';
    /** Decided against you. */
    public const LOST = 'lost';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::WON, self::LOST];
    }
}
