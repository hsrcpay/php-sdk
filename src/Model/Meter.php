<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A meter: turns usage events into usage per customer.
 *
 * @property-read string $id Meter id.
 * @property-read string $account_id Account the meter belongs to.
 * @property-read string $event_name Name of the events the meter counts. Unique per account; fixed.
 * @property-read string $display_name Name shown in the dashboard.
 * @property-read string $aggregation How values are aggregated; fixed. See `\Hsrcpay\Enum\MeterAggregation`.
 * @property-read string $value_key Payload key that holds the value; fixed.
 * @property-read string $customer_key Payload key that holds the customer id; fixed.
 * @property-read string $status Status of the meter. See `\Hsrcpay\Enum\MeterStatus`.
 * @property-read string $created_at When the meter was created, ISO 8601.
 * @property-read string $updated_at When the meter last changed, ISO 8601.
 */
final class Meter extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'event_name' => 'string',
        'display_name' => 'string',
        'aggregation' => 'string',
        'value_key' => 'string',
        'customer_key' => 'string',
        'status' => 'string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'event_name', 'display_name', 'aggregation', 'value_key', 'customer_key', 'status', 'created_at', 'updated_at'];
}
