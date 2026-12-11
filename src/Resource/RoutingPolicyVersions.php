<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Policy;
use Hsrcpay\Model\PolicyVersion;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Version history of the routing policy, newest first.
 *
 * @phpstan-import-type ListPolicyVersionsParams from \Hsrcpay\Params
 * @phpstan-import-type RetrievePolicyParams from \Hsrcpay\Params
 */
final class RoutingPolicyVersions extends AbstractResource
{
    /**
     * @param ListPolicyVersionsParams $params
     *
     * @return Page<PolicyVersion>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPolicyVersions', 'routingPolicy.versions.list params'));

        return $this->paginate('/v1/routing-policy/versions', $query, PolicyVersion::class, $options);
    }

    /**
     * One version with its rules, active or archived.
     *
     * @param RetrievePolicyParams $params
     */
    public function retrieve(string $versionId, array $params = [], ?RequestOptions $options = null): Policy
    {
        $path = '/v1/routing-policy/versions/'.$this->id($versionId, 'versionId');
        $query = $this->toQuery($this->params($params, 'RetrievePolicy', 'routingPolicy.versions.retrieve params'));

        return $this->object($this->request('GET', $path, $query, $options), Policy::class);
    }
}
