<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Which policy a simulation ran.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PolicySource
{
    /** The `rules` of the request. */
    public const CANDIDATE = 'candidate';
    /** The active policy. */
    public const ACTIVE = 'active';
    /** No policy (autopilot). */
    public const NONE = 'none';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CANDIDATE, self::ACTIVE, self::NONE];
    }
}
