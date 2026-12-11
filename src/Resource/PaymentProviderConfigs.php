<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\ConfigRouting;
use Hsrcpay\Model\PaymentProviderConfig;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * The account's connections to payment providers. Fee rules are `feeRules`.
 * Writes are live mode only: sandbox keys (`sk_test_`) can read configs, but create, update and delete answer 403.
 *
 * @phpstan-import-type ListPaymentProviderConfigsParams from \Hsrcpay\Params
 * @phpstan-import-type CreatePaymentProviderConfigParams from \Hsrcpay\Params
 * @phpstan-import-type UpdatePaymentProviderConfigParams from \Hsrcpay\Params
 * @phpstan-import-type GetConfigRoutingParams from \Hsrcpay\Params
 */
final class PaymentProviderConfigs extends AbstractResource
{
    public readonly PaymentProviderConfigFeeRules $feeRules;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->feeRules = new PaymentProviderConfigFeeRules($http);
    }

    /**
     * `account_id` is a query parameter; omit it with an API key.
     *
     * @param ListPaymentProviderConfigsParams $params
     *
     * @return Page<PaymentProviderConfig>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPaymentProviderConfigs', 'paymentProviderConfigs.list params'));

        return $this->paginate('/v1/payment-provider-configs', $query, PaymentProviderConfig::class, $options);
    }

    /**
     * The account id is required here, even with an API key, and goes in the query.
     *
     * @param CreatePaymentProviderConfigParams $params
     */
    public function create(string $accountId, array $params, ?RequestOptions $options = null): PaymentProviderConfig
    {
        if ('' === trim($accountId)) {
            throw new ValidationException('paymentProviderConfigs.create params', ['account_id: required']);
        }
        $body = $this->params($params, 'CreatePaymentProviderConfig', 'paymentProviderConfigs.create params');

        return $this->object(
            $this->request('POST', '/v1/payment-provider-configs', ['account_id' => $accountId], $options, true, $body),
            PaymentProviderConfig::class,
        );
    }

    /** With its `fee_rules`. The config id identifies the account; there is no `account_id` parameter. */
    public function retrieve(string $configId, ?RequestOptions $options = null): PaymentProviderConfig
    {
        $path = '/v1/payment-provider-configs/'.$this->id($configId, 'configId');

        return $this->object($this->request('GET', $path, [], $options), PaymentProviderConfig::class);
    }

    /**
     * PUT, but every field is optional: fields left out keep their value.
     *
     * @param UpdatePaymentProviderConfigParams $params
     */
    public function update(string $configId, array $params, ?RequestOptions $options = null): PaymentProviderConfig
    {
        $path = '/v1/payment-provider-configs/'.$this->id($configId, 'configId');
        $body = $this->params($params, 'UpdatePaymentProviderConfig', 'paymentProviderConfigs.update params');

        return $this->object($this->request('PUT', $path, [], $options, true, $body), PaymentProviderConfig::class);
    }

    /** Soft delete; charges keep pointing to the config. Returns `true` on success. */
    public function delete(string $configId, ?RequestOptions $options = null): bool
    {
        return $this->sendBool($this->request('DELETE', '/v1/payment-provider-configs/'.$this->id($configId, 'configId'), [], $options));
    }

    /**
     * The rules of the active routing policy that list the config.
     *
     * @param GetConfigRoutingParams $params
     */
    public function routing(string $configId, array $params = [], ?RequestOptions $options = null): ConfigRouting
    {
        $path = '/v1/payment-provider-configs/'.$this->id($configId, 'configId').'/routing';
        $query = $this->toQuery($this->params($params, 'GetConfigRouting', 'paymentProviderConfigs.routing params'));

        return $this->object($this->request('GET', $path, $query, $options), ConfigRouting::class);
    }
}
