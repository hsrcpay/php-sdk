<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One recurring price of a subscription.
 *
 * @property-read string $id Item id.
 * @property-read string $subscription_id The subscription of the item.
 * @property-read string $price_id The billed price.
 * @property-read string $status Status of the item. See `\Hsrcpay\Enum\SubscriptionItemStatus`.
 * @property-read int $quantity Quantity of the price.
 * @property-read string $period_start Start of the current period, ISO 8601.
 * @property-read string $period_end End of the current period, ISO 8601.
 * @property-read string|null $replaced_by_item_id The item that replaced this one.
 * @property-read string|null $replaced_at When the item was replaced, ISO 8601.
 * @property-read string|null $canceled_at When the item was canceled, ISO 8601.
 * @property-read string|null $canceled_reason Why the item was canceled.
 * @property-read array<string, mixed> $metadata Metadata of the item.
 * @property-read string $created_at When the item was created, ISO 8601.
 * @property-read string $updated_at When the item last changed, ISO 8601.
 */
final class SubscriptionItem extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'subscription_id' => 'string',
        'price_id' => 'string',
        'status' => 'string',
        'quantity' => 'int',
        'period_start' => 'string',
        'period_end' => 'string',
        'replaced_by_item_id' => '?string',
        'replaced_at' => '?string',
        'canceled_at' => '?string',
        'canceled_reason' => '?string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'subscription_id', 'price_id', 'status', 'quantity', 'period_start', 'period_end', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
