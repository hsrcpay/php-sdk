<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What decided the provider order of a routing plan.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class RoutingOrigin
{
    /** No policy or no matching rule: cost order, then config id. */
    public const AUTOPILOT = 'AUTOPILOT';
    /** A routing policy rule. */
    public const POLICY = 'POLICY';
    /** `preferences.configIds` pinned the configs. */
    public const PINNED = 'PINNED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTOPILOT, self::POLICY, self::PINNED];
    }
}
