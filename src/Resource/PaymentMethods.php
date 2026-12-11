<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\PaymentMethod;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Saved payment methods. The method id identifies the account, so `retrieve`, `delete`, `attach` and `detach`
 * take no `account_id`.
 *
 * @phpstan-import-type ListPaymentMethodsParams from \Hsrcpay\Params
 * @phpstan-import-type AttachPaymentMethodParams from \Hsrcpay\Params
 */
final class PaymentMethods extends AbstractResource
{
    /**
     * Creates a wallet (`kind: "wallet"`) or crypto (`kind: "crypto"`) method. Unlike the other calls, `account_id`
     * goes in the body; omit it with an API key. Card methods are saved by confirming a payment with `save: true`.
     *
     * @param array<string, mixed> $params `kind` plus the fields of that kind
     */
    public function create(array $params, ?RequestOptions $options = null): PaymentMethod
    {
        $body = $this->params($params, '', 'paymentMethods.create params');
        if (!\in_array($body['kind'] ?? null, ['wallet', 'crypto'], true)) {
            throw new \Hsrcpay\Exception\ValidationException('paymentMethods.create params', ['kind: must be "wallet" or "crypto"']);
        }

        return $this->object($this->request('POST', '/v1/payment-methods', [], $options, true, $body), PaymentMethod::class);
    }

    /**
     * `account_id` is a query parameter; omit it with an API key.
     *
     * @param ListPaymentMethodsParams $params
     *
     * @return Page<PaymentMethod>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPaymentMethods', 'paymentMethods.list params'));

        return $this->paginate('/v1/payment-methods', $query, PaymentMethod::class, $options);
    }

    public function retrieve(string $paymentMethodId, ?RequestOptions $options = null): PaymentMethod
    {
        $path = '/v1/payment-methods/'.$this->id($paymentMethodId, 'paymentMethodId');

        return $this->object($this->request('GET', $path, [], $options), PaymentMethod::class);
    }

    /** Detaches the method from its customer and removes it. */
    public function delete(string $paymentMethodId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', '/v1/payment-methods/'.$this->id($paymentMethodId, 'paymentMethodId'), [], $options));
    }

    /**
     * @param AttachPaymentMethodParams $params
     */
    public function attach(string $paymentMethodId, array $params, ?RequestOptions $options = null): PaymentMethod
    {
        $path = '/v1/payment-methods/'.$this->id($paymentMethodId, 'paymentMethodId').'/attach';
        $body = $this->params($params, 'AttachPaymentMethod', 'paymentMethods.attach params');

        return $this->object($this->request('POST', $path, [], $options, true, $body), PaymentMethod::class);
    }

    /** Takes the method off its current customer. */
    public function detach(string $paymentMethodId, ?RequestOptions $options = null): PaymentMethod
    {
        $path = '/v1/payment-methods/'.$this->id($paymentMethodId, 'paymentMethodId').'/detach';

        return $this->object($this->request('POST', $path, [], $options, true, []), PaymentMethod::class);
    }
}
