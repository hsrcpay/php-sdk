<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\FeeRule;
use Hsrcpay\Model\FeeRuleOptions;
use Hsrcpay\RequestOptions;

/**
 * Fee rules of one config. The config id identifies the account, so no `account_id` here.
 * Writes are live mode only: sandbox keys get 403.
 *
 * @phpstan-import-type CreateFeeRuleParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateFeeRuleParams from \Hsrcpay\Params
 */
final class PaymentProviderConfigFeeRules extends AbstractResource
{
    /**
     * Every rule of the config, not paginated: any method first, then by installments, card origin and currency.
     *
     * @return list<FeeRule>
     */
    public function list(string $configId, ?RequestOptions $options = null): array
    {
        return $this->listOf($this->request('GET', $this->path($configId), [], $options), FeeRule::class);
    }

    /**
     * @param CreateFeeRuleParams $params
     */
    public function create(string $configId, array $params, ?RequestOptions $options = null): FeeRule
    {
        $body = $this->params($params, 'CreateFeeRule', 'paymentProviderConfigs.feeRules.create params');

        return $this->object($this->request('POST', $this->path($configId), [], $options, true, $body), FeeRule::class);
    }

    /**
     * PUT, but every field is optional: fields left out keep their value.
     *
     * @param UpdateFeeRuleParams $params
     */
    public function update(string $configId, string $ruleId, array $params, ?RequestOptions $options = null): FeeRule
    {
        $body = $this->params($params, 'UpdateFeeRule', 'paymentProviderConfigs.feeRules.update params');

        return $this->object($this->request('PUT', $this->path($configId, $ruleId), [], $options, true, $body), FeeRule::class);
    }

    /** Returns `true` on success. */
    public function delete(string $configId, string $ruleId, ?RequestOptions $options = null): bool
    {
        return $this->sendBool($this->request('DELETE', $this->path($configId, $ruleId), [], $options));
    }

    /** What a rule of this config can match: the allowed methods, card origins, currencies and the percent range. */
    public function options(string $configId, ?RequestOptions $options = null): FeeRuleOptions
    {
        return $this->object($this->request('GET', $this->path($configId).'/options', [], $options), FeeRuleOptions::class);
    }

    private function path(string $configId, ?string $ruleId = null): string
    {
        $base = '/v1/payment-provider-configs/'.$this->id($configId, 'configId').'/fee-rules';

        return null === $ruleId ? $base : $base.'/'.$this->id($ruleId, 'ruleId');
    }
}
