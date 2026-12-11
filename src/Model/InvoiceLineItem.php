<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One line of an invoice.
 *
 * @property-read string $id Line id.
 * @property-read string $invoice_id The invoice of the line.
 * @property-read string $type Type of the line. See `\Hsrcpay\Enum\InvoiceLineType`.
 * @property-read string $description Description of the line.
 * @property-read int|null $quantity Whole units; null on a metered line with fractional usage (read
 * `quantity_decimal`).
 * @property-read string|null $quantity_decimal Exact quantity of a metered line as a decimal string (up to 9
 * decimals); null on licensed lines.
 * @property-read int|null $unit_amount Price of one unit in minor units.
 * @property-read int $amount Amount of the line in minor units; negative on credits and discounts.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read string|null $subscription_id The subscription the line bills.
 * @property-read string|null $subscription_item_id The subscription item the line bills.
 * @property-read string|null $price_id The billed price.
 * @property-read string|null $period_start Start of the billed period, ISO 8601.
 * @property-read string|null $period_end End of the billed period, ISO 8601.
 * @property-read string|null $meter_id Usage and overage lines: the meter the quantity was read from.
 * @property-read float|null $usage_quantity Usage and overage lines: the billed quantity scaled by 10^9 (1.5 units
 * is `1500000000`). Read `quantity_decimal` for the exact value.
 * @property-read string|null $usage_period_start Usage and overage lines: start of the usage window, ISO 8601.
 * @property-read string|null $usage_period_end Usage and overage lines: end of the usage window, ISO 8601.
 * @property-read array<string, mixed> $metadata Metadata of the line.
 * @property-read string $created_at When the line was created, ISO 8601.
 * @property-read string $updated_at When the line last changed, ISO 8601.
 */
final class InvoiceLineItem extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'invoice_id' => 'string',
        'type' => 'string',
        'description' => 'string',
        'quantity' => '?int',
        'quantity_decimal' => '?string',
        'unit_amount' => '?int',
        'amount' => 'int',
        'currency' => 'string',
        'subscription_id' => '?string',
        'subscription_item_id' => '?string',
        'price_id' => '?string',
        'period_start' => '?string',
        'period_end' => '?string',
        'meter_id' => '?string',
        'usage_quantity' => '?float',
        'usage_period_start' => '?string',
        'usage_period_end' => '?string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'invoice_id', 'type', 'description', 'amount', 'currency', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
