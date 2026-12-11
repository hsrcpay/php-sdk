<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Billing cadence of a recurring price.
 *
 * @property-read string $interval Billing period unit. See `\Hsrcpay\Enum\PriceInterval`.
 * @property-read int $interval_count Number of intervals between two bills.
 * @property-read string $usage_type Licensed or metered. See `\Hsrcpay\Enum\UsageType`.
 * @property-read int|null $trial_period_days Free trial length in days.
 */
final class PriceRecurring extends HsrcpayObject
{
    protected const SCHEMA = [
        'interval' => 'string',
        'interval_count' => 'int',
        'usage_type' => 'string',
        'trial_period_days' => '?int',
    ];

    protected const REQUIRED = ['interval', 'interval_count', 'usage_type'];
}
