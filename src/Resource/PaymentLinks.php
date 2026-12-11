<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\OpenedPaymentLink;
use Hsrcpay\Model\PaymentLink;
use Hsrcpay\Model\PaymentLinkStats;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Reusable payment links.
 *
 * @phpstan-import-type CreatePaymentLinkParams from \Hsrcpay\Params
 * @phpstan-import-type ListPaymentLinksParams from \Hsrcpay\Params
 * @phpstan-import-type UpdatePaymentLinkParams from \Hsrcpay\Params
 * @phpstan-import-type OpenPaymentLinkParams from \Hsrcpay\Params
 */
final class PaymentLinks extends AbstractResource
{
    /**
     * `account_id` is a query parameter; omit it with an API key.
     *
     * @param CreatePaymentLinkParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): PaymentLink
    {
        [$query, $body] = $this->split($this->params($params, 'CreatePaymentLink', 'paymentLinks.create params'));

        return $this->object($this->request('POST', '/v1/payment-links', $query, $options, true, $body), PaymentLink::class);
    }

    public function retrieve(string $paymentLinkId, ?RequestOptions $options = null): PaymentLink
    {
        return $this->object($this->request('GET', $this->path($paymentLinkId), [], $options), PaymentLink::class);
    }

    /**
     * @param ListPaymentLinksParams $params
     *
     * @return Page<PaymentLink>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPaymentLinks', 'paymentLinks.list params'));

        return $this->paginate('/v1/payment-links', $query, PaymentLink::class, $options);
    }

    /**
     * @param UpdatePaymentLinkParams $params
     */
    public function update(string $paymentLinkId, array $params, ?RequestOptions $options = null): PaymentLink
    {
        $body = $this->params($params, 'UpdatePaymentLink', 'paymentLinks.update params');

        return $this->object($this->request('PATCH', $this->path($paymentLinkId), [], $options, true, $body), PaymentLink::class);
    }

    /** Stops new checkouts. The link stays readable. */
    public function archive(string $paymentLinkId, ?RequestOptions $options = null): PaymentLink
    {
        return $this->object($this->request('POST', $this->path($paymentLinkId).'/archive', [], $options), PaymentLink::class);
    }

    /**
     * Creates a checkout session from an active link. The link must be `ACTIVE`, not expired, and `FIXED` or
     * `CUSTOMER_INPUT`.
     *
     * @param OpenPaymentLinkParams $params
     */
    public function open(string $paymentLinkId, array $params = [], ?RequestOptions $options = null): OpenedPaymentLink
    {
        $body = $this->params($params, 'OpenPaymentLink', 'paymentLinks.open params');

        return $this->object($this->request('POST', $this->path($paymentLinkId).'/open', [], $options, true, $body), OpenedPaymentLink::class);
    }

    public function stats(string $paymentLinkId, ?RequestOptions $options = null): PaymentLinkStats
    {
        return $this->object($this->request('GET', $this->path($paymentLinkId).'/stats', [], $options), PaymentLinkStats::class);
    }

    private function path(string $paymentLinkId): string
    {
        return '/v1/payment-links/'.$this->id($paymentLinkId, 'paymentLinkId');
    }
}
