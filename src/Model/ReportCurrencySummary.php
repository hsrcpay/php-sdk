<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Money in one currency over the range. All amounts are minor units.
 *
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $gross_volume Collected volume.
 * @property-read int $payment_count Number of collected payments.
 * @property-read int $refunded_amount Amount of completed refunds.
 * @property-read int $refund_count Number of completed refunds.
 * @property-read int $disputed_amount Amount under dispute.
 * @property-read int $dispute_count Number of disputes.
 * @property-read int $dispute_lost_amount Amount of lost disputes.
 * @property-read int $net_volume `gross_volume` minus `refunded_amount` minus `dispute_lost_amount`.
 * @property-read list<ReportDailyPoint> $series One point per UTC day of the range, zero-filled.
 */
final class ReportCurrencySummary extends HsrcpayObject
{
    protected const SCHEMA = [
        'currency' => 'string',
        'gross_volume' => 'int',
        'payment_count' => 'int',
        'refunded_amount' => 'int',
        'refund_count' => 'int',
        'disputed_amount' => 'int',
        'dispute_count' => 'int',
        'dispute_lost_amount' => 'int',
        'net_volume' => 'int',
        'series' => 'list<ReportDailyPoint>',
    ];

    protected const REQUIRED = ['currency', 'gross_volume', 'payment_count', 'refunded_amount', 'refund_count', 'disputed_amount', 'dispute_count', 'dispute_lost_amount', 'net_volume'];

    protected const DEFAULTS = [
        'series' => [],
    ];
}
