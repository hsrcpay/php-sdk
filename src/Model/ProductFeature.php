<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A feature attached to a product, or to one price of it.
 *
 * @property-read string $id Row id.
 * @property-read string $account_id Owning account.
 * @property-read string $product_id The product.
 * @property-read string|null $price_id null: the value applies to every price of the product. A price row wins for
 * that price.
 * @property-read string $feature_id The feature.
 * @property-read mixed $value The value granted.
 * @property-read string $created_at When the row was created, ISO 8601.
 * @property-read string $updated_at When the row last changed, ISO 8601.
 */
final class ProductFeature extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'product_id' => 'string',
        'price_id' => '?string',
        'feature_id' => 'string',
        'value' => 'mixed',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'product_id', 'feature_id', 'value', 'created_at', 'updated_at'];
}
