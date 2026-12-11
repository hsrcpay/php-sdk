<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\PaymentsSummary;
use Hsrcpay\Model\ReportExport;
use Hsrcpay\RequestOptions;

/**
 * Reports over the payments of an account.
 *
 * @phpstan-import-type GetPaymentsSummaryParams from \Hsrcpay\Params
 * @phpstan-import-type ExportReportParams from \Hsrcpay\Params
 */
final class Reports extends AbstractResource
{
    /**
     * Volume, refunds and disputes per currency, with a zero-filled daily series. Reads at most 366 days.
     *
     * @param GetPaymentsSummaryParams $params
     */
    public function paymentsSummary(array $params = [], ?RequestOptions $options = null): PaymentsSummary
    {
        $query = $this->toQuery($this->params($params, 'GetPaymentsSummary', 'reports.paymentsSummary params'));

        return $this->object($this->request('GET', '/v1/reports/payments-summary', $query, $options), PaymentsSummary::class);
    }

    /**
     * One dataset as CSV text. Refused when the range has more than 20000 rows. `account_id` is a query parameter.
     *
     * @param ExportReportParams $params
     */
    public function export(array $params, ?RequestOptions $options = null): ReportExport
    {
        [$query, $body] = $this->split($this->params($params, 'ExportReport', 'reports.export params'));

        return $this->object($this->request('POST', '/v1/reports/export', $query, $options, true, $body), ReportExport::class);
    }
}
