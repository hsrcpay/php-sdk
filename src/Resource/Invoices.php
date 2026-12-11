<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Invoice;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Invoices and their lifecycle: draft, open, paid, uncollectible, void.
 *
 * @phpstan-import-type CreateInvoiceParams from \Hsrcpay\Params
 * @phpstan-import-type ListInvoicesParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateInvoiceParams from \Hsrcpay\Params
 */
final class Invoices extends AbstractResource
{
    /** Line items of a draft invoice. */
    public readonly InvoiceLines $lines;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->lines = new InvoiceLines($http);
    }

    /**
     * Creates a draft invoice. `account_id` is sent as a query parameter; omit it with an API key. A
     * platform-generated line type in `lines` is refused with 400 and `errorCode` `system_line_type_not_allowed`.
     *
     * @param CreateInvoiceParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Invoice
    {
        [$query, $body] = $this->split($this->params($params, 'CreateInvoice', 'invoices.create params'));

        return $this->object($this->request('POST', '/v1/invoices', $query, $options, true, $body), Invoice::class);
    }

    /**
     * @param ListInvoicesParams $params
     *
     * @return Page<Invoice>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListInvoices', 'invoices.list params'));

        return $this->paginate('/v1/invoices', $query, Invoice::class, $options);
    }

    /** The invoice id identifies the account; there is no `account_id` parameter. */
    public function retrieve(string $invoiceId, ?RequestOptions $options = null): Invoice
    {
        return $this->object($this->request('GET', $this->path($invoiceId), [], $options), Invoice::class);
    }

    /**
     * Updates a draft invoice (description, collection behavior, metadata).
     *
     * @param UpdateInvoiceParams $params
     */
    public function update(string $invoiceId, array $params, ?RequestOptions $options = null): Invoice
    {
        $invoice = $this->params($params, 'UpdateInvoice', 'invoices.update params');
        $body = ['invoice' => [] === $invoice ? new \stdClass() : $invoice];

        return $this->object($this->request('PATCH', $this->path($invoiceId), [], $options, true, $body), Invoice::class);
    }

    /**
     * Deletes a draft invoice: the API voids it and keeps it in the history, and gives back a customer credit
     * applied to it. Any other status answers 400.
     */
    public function delete(string $invoiceId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', $this->path($invoiceId), [], $options));
    }

    /** Moves a draft to `open`. */
    public function finalize(string $invoiceId, ?RequestOptions $options = null): Invoice
    {
        return $this->object($this->request('POST', $this->path($invoiceId).'/finalize', [], $options), Invoice::class);
    }

    /** Marks an `open` or `uncollectible` invoice as `paid`, for a payment collected outside the platform. */
    public function markPaid(string $invoiceId, ?RequestOptions $options = null): Invoice
    {
        return $this->object($this->request('POST', $this->path($invoiceId).'/mark-paid', [], $options), Invoice::class);
    }

    /** Writes off an `open` invoice as `uncollectible`. It can still be paid or voided afterwards. */
    public function markUncollectible(string $invoiceId, ?RequestOptions $options = null): Invoice
    {
        return $this->object($this->request('POST', $this->path($invoiceId).'/mark-uncollectible', [], $options), Invoice::class);
    }

    /** Voids a `draft`, `open` or `uncollectible` invoice. */
    public function void(string $invoiceId, ?RequestOptions $options = null): Invoice
    {
        return $this->object($this->request('POST', $this->path($invoiceId).'/void', [], $options), Invoice::class);
    }

    private function path(string $invoiceId): string
    {
        return '/v1/invoices/'.$this->id($invoiceId, 'invoiceId');
    }
}
