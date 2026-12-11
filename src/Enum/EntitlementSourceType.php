<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where an entitlement comes from.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class EntitlementSourceType
{
    /** A subscription item. */
    public const SUBSCRIPTION_ITEM = 'subscription_item';
    /** A grant. */
    public const GRANT = 'grant';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::SUBSCRIPTION_ITEM, self::GRANT];
    }
}
