<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Lifecycle of a feature.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class FeatureStatus
{
    /** In use. */
    public const ACTIVE = 'active';
    /** Retired: produces no entitlements. */
    public const ARCHIVED = 'archived';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::ARCHIVED];
    }
}
