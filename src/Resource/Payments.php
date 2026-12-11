<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\AvailableMethods;
use Hsrcpay\Model\ConfirmedPayment;
use Hsrcpay\Model\Payment;
use Hsrcpay\Model\Timeline;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Payments: create, read, confirm, capture, cancel, refund.
 *
 * @phpstan-import-type CreatePaymentParams from \Hsrcpay\Params
 * @phpstan-import-type RetrievePaymentParams from \Hsrcpay\Params
 * @phpstan-import-type ListPaymentsParams from \Hsrcpay\Params
 * @phpstan-import-type ConfirmPaymentParams from \Hsrcpay\Params
 * @phpstan-import-type RefundPaymentParams from \Hsrcpay\Params
 * @phpstan-import-type ListTimelineParams from \Hsrcpay\Params
 */
final class Payments extends AbstractResource
{
    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CreatePaymentParams $params
     */
    public function create(array $params = [], ?RequestOptions $options = null): Payment
    {
        [$query, $body] = $this->split($this->params($params, 'CreatePayment', 'payments.create params'));

        return $this->object($this->request('POST', '/v1/payments', $query, $options, true, $body), Payment::class);
    }

    /**
     * @param RetrievePaymentParams $params `include_*` flags embed related records
     */
    public function retrieve(string $paymentId, array $params = [], ?RequestOptions $options = null): Payment
    {
        $query = $this->toQuery($this->params($params, 'RetrievePayment', 'payments.retrieve params'));
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId');

        return $this->object($this->request('GET', $path, $query, $options), Payment::class);
    }

    /**
     * @param ListPaymentsParams $params
     *
     * @return Page<Payment>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPayments', 'payments.list params'));

        return $this->paginate('/v1/payments', $query, Payment::class, $options);
    }

    /**
     * Attaches a payment method and runs the confirmation. Pass `idempotencyKey` in the options to make retries
     * safe: only then is this call retried automatically.
     *
     * @param ConfirmPaymentParams $params
     */
    public function confirm(string $paymentId, array $params, ?RequestOptions $options = null): ConfirmedPayment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/confirm';
        $body = $this->confirmParams($params, 'payments.confirm params');

        return $this->object($this->request('POST', $path, [], $options, true, $body, honorsIdempotencyKey: true), ConfirmedPayment::class);
    }

    /** Captures an authorized payment in full. */
    public function capture(string $paymentId, ?RequestOptions $options = null): Payment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/capture';

        return $this->object($this->request('POST', $path, [], $options), Payment::class);
    }

    /** Voids an authorized payment before capture. */
    public function cancel(string $paymentId, ?RequestOptions $options = null): Payment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/cancel';

        return $this->object($this->request('POST', $path, [], $options), Payment::class);
    }

    /**
     * Refunds a succeeded payment in full. On a crypto payment in `REQUIRES_REVIEW` it returns everything received
     * and cancels the payment; crypto refunds take a `destination`.
     *
     * @param RefundPaymentParams $params
     */
    public function refund(string $paymentId, array $params = [], ?RequestOptions $options = null): Payment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/refund';
        $body = $this->params($params, 'RefundPayment', 'payments.refund params');

        return $this->object($this->request('POST', $path, [], $options, true, $body), Payment::class);
    }

    /**
     * Accepts the received funds of a crypto payment in `REQUIRES_REVIEW` (underpaid or overpaid outside the quote
     * tolerance); the payment succeeds. Return an overpaid part with `refund(['overpay_return' => true, ...])`.
     */
    public function accept(string $paymentId, ?RequestOptions $options = null): Payment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/accept';

        return $this->object($this->request('POST', $path, [], $options), Payment::class);
    }

    /** The methods this payment can be paid with, once per method key. */
    public function methods(string $paymentId, ?RequestOptions $options = null): AvailableMethods
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/methods';

        return $this->object($this->request('GET', $path, [], $options), AvailableMethods::class);
    }

    /**
     * @param ListTimelineParams $params
     */
    public function timeline(string $paymentId, array $params = [], ?RequestOptions $options = null): Timeline
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/timeline';
        $query = $this->toQuery($this->params($params, 'ListTimeline', 'payments.timeline params'));

        return $this->object($this->request('GET', $path, $query, $options), Timeline::class);
    }
}
