<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A price of a product. Amounts are in minor units.
 *
 * @property-read string $id Price id.
 * @property-read string $product_id The product this price belongs to.
 * @property-read string $lookup_key Key unique per account, for looking the price up.
 * @property-read string $name Internal nickname.
 * @property-read string|null $description Description.
 * @property-read string $status Lifecycle of the price. See `\Hsrcpay\Enum\PriceStatus`.
 * @property-read bool $active Whether `status` is `active`.
 * @property-read string $type One-time or recurring. See `\Hsrcpay\Enum\PriceType`.
 * @property-read string|null $interval Billing period unit; null for one-time prices. See
 * `\Hsrcpay\Enum\PriceInterval`.
 * @property-read int $interval_count Number of intervals between two bills.
 * @property-read PriceRecurring|null $recurring Billing cadence; null for one-time prices.
 * @property-read int $amount Unit amount in minor units. 0 for tiered and customer-chosen prices.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $tax_behavior Whether the amount includes tax. See `\Hsrcpay\Enum\TaxBehavior`.
 * @property-read string $billing_scheme Per unit or tiered. See `\Hsrcpay\Enum\BillingScheme`.
 * @property-read string $usage_type Licensed or metered. See `\Hsrcpay\Enum\UsageType`.
 * @property-read string|null $meter_id Meter of a metered price.
 * @property-read string|null $tiers_mode How the tiers apply; null unless tiered. See `\Hsrcpay\Enum\TiersMode`.
 * @property-read list<PriceTier>|null $tiers Tier table; null unless tiered.
 * @property-read CustomUnitAmount|null $custom_unit_amount Bounds of a payer-chosen amount; null unless the payer
 * chooses.
 * @property-read TransformQuantity|null $transform_quantity Package pricing: how the quantity is divided before
 * billing.
 * @property-read int|null $trial_period_days Free trial length in days.
 * @property-read array<string, mixed> $metadata Catalog metadata.
 * @property-read string|null $archived_at When the price was archived, ISO 8601.
 * @property-read string $created_at When the price was created, ISO 8601.
 * @property-read string $updated_at When the price last changed, ISO 8601.
 */
final class Price extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'product_id' => 'string',
        'lookup_key' => 'string',
        'name' => 'string',
        'description' => '?string',
        'status' => 'string',
        'active' => 'bool',
        'type' => 'string',
        'interval' => '?string',
        'interval_count' => 'int',
        'recurring' => '?PriceRecurring',
        'amount' => 'int',
        'currency' => 'string',
        'tax_behavior' => 'string',
        'billing_scheme' => 'string',
        'usage_type' => 'string',
        'meter_id' => '?string',
        'tiers_mode' => '?string',
        'tiers' => '?list<PriceTier>',
        'custom_unit_amount' => '?CustomUnitAmount',
        'transform_quantity' => '?TransformQuantity',
        'trial_period_days' => '?int',
        'metadata' => 'map',
        'archived_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'product_id', 'lookup_key', 'name', 'status', 'active', 'type', 'interval_count', 'amount', 'currency', 'tax_behavior', 'billing_scheme', 'usage_type', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
