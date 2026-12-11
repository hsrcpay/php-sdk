<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\EntitlementGrant;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Grants of one customer, reached as `customers->entitlements->grants`. The customer id identifies the account, but
 * `account_id` may still be passed explicitly.
 *
 * @phpstan-import-type ListEntitlementGrantsParams from \Hsrcpay\Params
 * @phpstan-import-type CreateEntitlementGrantParams from \Hsrcpay\Params
 * @phpstan-import-type RevokeEntitlementGrantParams from \Hsrcpay\Params
 */
final class EntitlementGrants extends AbstractResource
{
    /**
     * Newest first. Revoked grants stay listed with `expires_at` set.
     *
     * @param ListEntitlementGrantsParams $params
     *
     * @return Page<EntitlementGrant>
     */
    public function list(string $customerId, array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListEntitlementGrants', 'customers.entitlements.grants.list params'));

        return $this->paginate($this->path($customerId), $query, EntitlementGrant::class, $options);
    }

    /**
     * `mode: "replace"` overrides the subscription entitlements of the feature. Credit grants also write a GRANT
     * ledger entry.
     *
     * @param CreateEntitlementGrantParams $params
     */
    public function create(string $customerId, array $params, ?RequestOptions $options = null): EntitlementGrant
    {
        [$query, $body] = $this->split($this->params($params, 'CreateEntitlementGrant', 'customers.entitlements.grants.create params'));

        return $this->object($this->request('POST', $this->path($customerId), $query, $options, true, $body), EntitlementGrant::class);
    }

    /**
     * Ends the grant now. Revoking a revoked grant is a no-op.
     *
     * @param RevokeEntitlementGrantParams $params
     */
    public function revoke(string $customerId, string $grantId, array $params = [], ?RequestOptions $options = null): EntitlementGrant
    {
        $path = $this->path($customerId).'/'.$this->id($grantId, 'grantId');
        $query = $this->toQuery($this->params($params, 'RevokeEntitlementGrant', 'customers.entitlements.grants.revoke params'));

        return $this->object($this->request('DELETE', $path, $query, $options), EntitlementGrant::class);
    }

    private function path(string $customerId): string
    {
        return '/v1/customers/'.$this->id($customerId, 'customerId').'/entitlement-grants';
    }
}
