<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Volume, refunds and disputes per currency over a range of UTC days.
 *
 * @property-read string $start First day of the range, `YYYY-MM-DD` UTC.
 * @property-read string $end Last day of the range, included, `YYYY-MM-DD` UTC.
 * @property-read list<ReportCurrencySummary> $currencies One summary per currency.
 */
final class PaymentsSummary extends HsrcpayObject
{
    protected const SCHEMA = [
        'start' => 'string',
        'end' => 'string',
        'currencies' => 'list<ReportCurrencySummary>',
    ];

    protected const REQUIRED = ['start', 'end'];

    protected const DEFAULTS = [
        'currencies' => [],
    ];
}
