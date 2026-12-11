<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What a subscription change does.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SubscriptionChangeType
{
    /** Replaces an item with another price. */
    public const REPLACE_ITEM = 'replace_item';
    /** Adds an item. */
    public const ADD_ITEM = 'add_item';
    /** Removes an item. */
    public const REMOVE_ITEM = 'remove_item';
    /** Changes the quantity of an item. */
    public const QUANTITY_CHANGE = 'quantity_change';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::REPLACE_ITEM, self::ADD_ITEM, self::REMOVE_ITEM, self::QUANTITY_CHANGE];
    }
}
