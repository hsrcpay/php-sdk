<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One line of a checkout session. Amounts are in minor units.
 *
 * @property-read string $id Line item id.
 * @property-read string $checkout_session_id The session.
 * @property-read string $source_type Custom line or catalog price. See `\Hsrcpay\Enum\LineItemSourceType`.
 * @property-read string|null $product_id Catalog product.
 * @property-read string|null $price_id Catalog price.
 * @property-read string $name Name shown to the payer.
 * @property-read string|null $description Description.
 * @property-read int $unit_amount Amount per unit.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $quantity Quantity.
 * @property-read int $subtotal `unit_amount` times `quantity`.
 * @property-read int|null $display_order Position in the list.
 * @property-read string $created_at When the line was created, ISO 8601.
 * @property-read LineItemCatalog|null $catalog Display snapshot of the catalog product and price, on hosted
 * checkout reads; null for custom lines.
 */
final class CheckoutSessionLineItem extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'checkout_session_id' => 'string',
        'source_type' => 'string',
        'product_id' => '?string',
        'price_id' => '?string',
        'name' => 'string',
        'description' => '?string',
        'unit_amount' => 'int',
        'currency' => 'string',
        'quantity' => 'int',
        'subtotal' => 'int',
        'display_order' => '?int',
        'created_at' => 'string',
        'catalog' => '?LineItemCatalog',
    ];

    protected const REQUIRED = ['id', 'checkout_session_id', 'source_type', 'name', 'unit_amount', 'currency', 'quantity', 'subtotal', 'created_at'];
}
