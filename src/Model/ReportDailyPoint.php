<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One UTC day of a currency.
 *
 * @property-read string $date The day, `YYYY-MM-DD` UTC.
 * @property-read int $gross_volume Collected volume, minor units.
 * @property-read int $refunded_amount Amount of completed refunds, minor units.
 * @property-read int $net_volume Gross minus refunds, minor units.
 * @property-read int $payment_count Number of collected payments.
 */
final class ReportDailyPoint extends HsrcpayObject
{
    protected const SCHEMA = [
        'date' => 'string',
        'gross_volume' => 'int',
        'refunded_amount' => 'int',
        'net_volume' => 'int',
        'payment_count' => 'int',
    ];

    protected const REQUIRED = ['date', 'gross_volume', 'refunded_amount', 'net_volume', 'payment_count'];
}
