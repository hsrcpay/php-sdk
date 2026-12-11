<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a grant combines with subscription entitlements.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class GrantMode
{
    /** Combines with subscription entitlements. */
    public const ADD = 'add';
    /** Overrides every other source. */
    public const REPLACE = 'replace';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ADD, self::REPLACE];
    }
}
