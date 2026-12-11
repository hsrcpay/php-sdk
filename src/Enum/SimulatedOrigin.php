<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What decided the order in a simulation.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SimulatedOrigin
{
    /** No policy or no matching rule: cost order. */
    public const AUTOPILOT = 'autopilot';
    /** A policy rule. */
    public const POLICY = 'policy';
    /** Pinned configs. */
    public const PINNED = 'pinned';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTOPILOT, self::POLICY, self::PINNED];
    }
}
