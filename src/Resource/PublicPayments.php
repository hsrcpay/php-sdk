<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\AvailableMethods;
use Hsrcpay\Model\ConfirmedPayment;
use Hsrcpay\Model\Payment;
use Hsrcpay\Model\Timeline;
use Hsrcpay\RequestOptions;

/**
 * Payment calls open to a publishable key: read and confirm only. Creating, capturing, cancelling and refunding
 * need a secret key. The payment id comes from `checkoutSessions->prepare()`.
 *
 * @phpstan-import-type ConfirmPaymentParams from \Hsrcpay\Params
 * @phpstan-import-type ListTimelineParams from \Hsrcpay\Params
 */
final class PublicPayments extends AbstractResource
{
    public function retrieve(string $paymentId, ?RequestOptions $options = null): Payment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId');

        return $this->object($this->request('GET', $path, [], $options), Payment::class);
    }

    /**
     * Attaches the payer's payment method. Pass `idempotencyKey` in the options to make retries safe.
     *
     * @param ConfirmPaymentParams $params
     */
    public function confirm(string $paymentId, array $params, ?RequestOptions $options = null): ConfirmedPayment
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/confirm';
        $body = $this->confirmParams($params, 'payments.confirm params');

        return $this->object($this->request('POST', $path, [], $options, true, $body, honorsIdempotencyKey: true), ConfirmedPayment::class);
    }

    /** The methods the payer can choose from, once per method key. */
    public function methods(string $paymentId, ?RequestOptions $options = null): AvailableMethods
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/methods';

        return $this->object($this->request('GET', $path, [], $options), AvailableMethods::class);
    }

    /**
     * The merchant can switch the timeline off for API keys (`timeline.api_enabled`); the API then answers 403.
     *
     * @param ListTimelineParams $params
     */
    public function timeline(string $paymentId, array $params = [], ?RequestOptions $options = null): Timeline
    {
        $path = '/v1/payments/'.$this->id($paymentId, 'paymentId').'/timeline';
        $query = $this->toQuery($this->params($params, 'ListTimeline', 'payments.timeline params'));

        return $this->object($this->request('GET', $path, $query, $options), Timeline::class);
    }
}
