<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * An item of the catalog.
 *
 * @property-read string $id Product id.
 * @property-read string $account_id Owning account.
 * @property-read string $lookup_key Key unique per account, for looking the product up.
 * @property-read string $name Name shown to payers.
 * @property-read string|null $description Description.
 * @property-read string $status Lifecycle of the product. See `\Hsrcpay\Enum\ProductStatus`.
 * @property-read bool $active Whether `status` is `active`.
 * @property-read string $type Service or good. See `\Hsrcpay\Enum\ProductType`.
 * @property-read string|null $category Free-form category.
 * @property-read list<string> $images Image URLs.
 * @property-read list<MarketingFeature> $marketing_features Bullet points shown on checkout.
 * @property-read PackageDimensions|null $package_dimensions Package size and weight; goods only.
 * @property-read bool|null $shippable Whether the good is shipped; goods only.
 * @property-read string|null $statement_descriptor Text shown on card statements.
 * @property-read string|null $tax_code Tax code.
 * @property-read string|null $unit_label Unit name, such as `seat` or `GB`.
 * @property-read int $entitlement_priority When config entitlements of several products merge, the highest value
 * wins.
 * @property-read string|null $url Public product page.
 * @property-read string|null $default_price_id Id of the default price.
 * @property-read Price|null $default_price The default price, expanded.
 * @property-read array<string, mixed> $metadata Catalog metadata.
 * @property-read list<Price> $prices Prices of the product.
 * @property-read string|null $archived_at When the product was archived, ISO 8601.
 * @property-read string $created_at When the product was created, ISO 8601.
 * @property-read string $updated_at When the product last changed, ISO 8601.
 */
final class Product extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'lookup_key' => 'string',
        'name' => 'string',
        'description' => '?string',
        'status' => 'string',
        'active' => 'bool',
        'type' => 'string',
        'category' => '?string',
        'images' => 'list<string>',
        'marketing_features' => 'list<MarketingFeature>',
        'package_dimensions' => '?PackageDimensions',
        'shippable' => '?bool',
        'statement_descriptor' => '?string',
        'tax_code' => '?string',
        'unit_label' => '?string',
        'entitlement_priority' => 'int',
        'url' => '?string',
        'default_price_id' => '?string',
        'default_price' => '?Price',
        'metadata' => 'map',
        'prices' => 'list<Price>',
        'archived_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'lookup_key', 'name', 'status', 'active', 'type', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'images' => [],
        'marketing_features' => [],
        'entitlement_priority' => 0,
        'metadata' => [],
        'prices' => [],
    ];
}
