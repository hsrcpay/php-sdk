<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why a check was denied.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class EntitlementCheckCode
{
    /** The customer has no entitlement to the feature. */
    public const NOT_ENTITLED = 'not_entitled';
    /** The capacity or metered limit is reached. */
    public const LIMIT_REACHED = 'limit_reached';
    /** The rate limit is reached. */
    public const RATE_LIMITED = 'rate_limited';
    /** The credit balance is too low. */
    public const INSUFFICIENT_CREDITS = 'insufficient_credits';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NOT_ENTITLED, self::LIMIT_REACHED, self::RATE_LIMITED, self::INSUFFICIENT_CREDITS];
    }
}
