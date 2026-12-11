<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a policy version.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PolicyStatus
{
    /** The version in use. */
    public const ACTIVE = 'active';
    /** A replaced or disabled version. */
    public const ARCHIVED = 'archived';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::ARCHIVED];
    }
}
