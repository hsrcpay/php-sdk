<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\EntitlementCheck;
use Hsrcpay\RequestOptions;

/**
 * Answers whether a customer may use a feature now.
 *
 * @phpstan-import-type CheckEntitlementParams from \Hsrcpay\Params
 */
final class Entitlements extends AbstractResource
{
    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CheckEntitlementParams $params
     */
    public function check(array $params, ?RequestOptions $options = null): EntitlementCheck
    {
        [$query, $body] = $this->split($this->params($params, 'CheckEntitlement', 'entitlements.check params'));

        return $this->object($this->request('POST', '/v1/entitlements/check', $query, $options, true, $body), EntitlementCheck::class);
    }
}
