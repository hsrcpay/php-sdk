<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\ActiveEntitlement;
use Hsrcpay\RequestOptions;

/**
 * Entitlements of one customer (`customers->entitlements`): the resolved view, grants and the credit ledger.
 * `account_id` is optional everywhere.
 *
 * @phpstan-import-type ListActiveEntitlementsParams from \Hsrcpay\Params
 */
final class CustomerEntitlements extends AbstractResource
{
    public readonly EntitlementGrants $grants;
    public readonly CreditLedger $creditLedger;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->grants = new EntitlementGrants($http);
        $this->creditLedger = new CreditLedger($http);
    }

    /**
     * Effective entitlements from active subscriptions, product features and grants. Usage is not included.
     *
     * @param ListActiveEntitlementsParams $params
     *
     * @return list<ActiveEntitlement>
     */
    public function active(string $customerId, array $params = [], ?RequestOptions $options = null): array
    {
        $path = '/v1/customers/'.$this->id($customerId, 'customerId').'/active-entitlements';
        $query = $this->toQuery($this->params($params, 'ListActiveEntitlements', 'customers.entitlements.active params'));

        return $this->listOf($this->request('GET', $path, $query, $options), ActiveEntitlement::class);
    }
}
