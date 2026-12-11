<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\InvoiceLineItem;
use Hsrcpay\RequestOptions;

/**
 * Line items of a draft invoice. A refused line change answers a bare `{ code }` (read `ApiException::$errorCode`):
 * 409 `invoice_not_draft` when the invoice is no longer a draft, 409 `system_line_not_removable` when removing a
 * platform-generated line, 400 `system_line_type_not_allowed` when adding a platform-generated line type.
 *
 * @phpstan-import-type NewInvoiceLineParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateInvoiceLineParams from \Hsrcpay\Params
 */
final class InvoiceLines extends AbstractResource
{
    /**
     * Adds a `custom`, `discount` or `tax` line.
     *
     * @param NewInvoiceLineParams $params
     */
    public function add(string $invoiceId, array $params, ?RequestOptions $options = null): InvoiceLineItem
    {
        $body = $this->params($params, 'NewInvoiceLine', 'invoices.lines.add params');

        return $this->object($this->request('POST', $this->base($invoiceId), [], $options, true, $body), InvoiceLineItem::class);
    }

    /**
     * Changes a draft line. Send every field the line should keep: the API resets the fields left out.
     *
     * @param UpdateInvoiceLineParams $params
     */
    public function update(string $invoiceId, string $lineId, array $params, ?RequestOptions $options = null): InvoiceLineItem
    {
        $line = $this->params($params, 'UpdateInvoiceLine', 'invoices.lines.update params');
        $body = ['line' => [] === $line ? new \stdClass() : $line];

        return $this->object($this->request('PATCH', $this->path($invoiceId, $lineId), [], $options, true, $body), InvoiceLineItem::class);
    }

    /** Removes a draft line. A platform-generated line answers 409 `system_line_not_removable`. */
    public function remove(string $invoiceId, string $lineId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', $this->path($invoiceId, $lineId), [], $options));
    }

    private function base(string $invoiceId): string
    {
        return '/v1/invoices/'.$this->id($invoiceId, 'invoiceId').'/lines';
    }

    private function path(string $invoiceId, string $lineId): string
    {
        return $this->base($invoiceId).'/'.$this->id($lineId, 'lineId');
    }
}
