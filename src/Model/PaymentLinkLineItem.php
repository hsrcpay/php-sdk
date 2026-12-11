<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One line of a payment link. Amounts are in minor units.
 *
 * @property-read string $id Line item id.
 * @property-read string $payment_link_id The payment link.
 * @property-read string|null $product_id Catalog product.
 * @property-read string|null $price_id Catalog price.
 * @property-read string $name Name shown to the payer.
 * @property-read string|null $description Description.
 * @property-read int $unit_amount Amount per unit.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $quantity Quantity.
 * @property-read int $display_order Position in the list.
 * @property-read string $created_at When the line was created, ISO 8601.
 */
final class PaymentLinkLineItem extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_link_id' => 'string',
        'product_id' => '?string',
        'price_id' => '?string',
        'name' => 'string',
        'description' => '?string',
        'unit_amount' => 'int',
        'currency' => 'string',
        'quantity' => 'int',
        'display_order' => 'int',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'payment_link_id', 'name', 'unit_amount', 'currency', 'quantity', 'created_at'];

    protected const DEFAULTS = [
        'display_order' => 0,
    ];
}
