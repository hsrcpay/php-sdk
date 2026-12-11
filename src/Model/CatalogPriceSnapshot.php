<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The price of a line item, as shown on hosted checkout.
 *
 * @property-read string $id Price id.
 * @property-read string $type One-time or recurring. See `\Hsrcpay\Enum\PriceType`.
 * @property-read string|null $interval Billing period unit; null for one-time prices. See
 * `\Hsrcpay\Enum\BillingInterval`.
 * @property-read int $interval_count Number of intervals between two bills.
 * @property-read string $usage_type Licensed or metered. See `\Hsrcpay\Enum\UsageType`.
 * @property-read int|null $trial_period_days Free trial length in days.
 */
final class CatalogPriceSnapshot extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'type' => 'string',
        'interval' => '?string',
        'interval_count' => 'int',
        'usage_type' => 'string',
        'trial_period_days' => '?int',
    ];

    protected const REQUIRED = ['id', 'type', 'interval_count', 'usage_type'];
}
