<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\DisabledPolicy;
use Hsrcpay\Model\Policy;
use Hsrcpay\Model\SavedPolicy;
use Hsrcpay\Model\Simulation;
use Hsrcpay\RequestOptions;

/**
 * The account routing policy: ordered rules that pick and order provider configs for a payment. Without an active
 * policy the account runs on autopilot (cost order). Needs a secret key. `account_id` goes in the query and defaults
 * to the account of the API key.
 *
 * @phpstan-import-type RetrievePolicyParams from \Hsrcpay\Params
 * @phpstan-import-type SavePolicyParams from \Hsrcpay\Params
 * @phpstan-import-type DisablePolicyParams from \Hsrcpay\Params
 * @phpstan-import-type SimulateRoutingParams from \Hsrcpay\Params
 */
final class RoutingPolicy extends AbstractResource
{
    private const PATH = '/v1/routing-policy';

    /** Version history of the policy. */
    public readonly RoutingPolicyVersions $versions;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->versions = new RoutingPolicyVersions($http);
    }

    /**
     * The active policy, or `null` when the account runs on autopilot.
     *
     * @param RetrievePolicyParams $params
     */
    public function retrieve(array $params = [], ?RequestOptions $options = null): ?Policy
    {
        $query = $this->toQuery($this->params($params, 'RetrievePolicy', 'routingPolicy.retrieve params'));

        return $this->nullableObject($this->request('GET', self::PATH, $query, $options), Policy::class);
    }

    /**
     * Writes the full rule list as a new version and activates it; the previous version is archived. Rule errors
     * answer 422 with `details.errors`; warnings are saved and returned.
     *
     * Every call writes a new version, so this `PUT` is sent once by default, unlike other `PUT` calls. Pass
     * `maxRetries` in the options to retry anyway.
     *
     * @param SavePolicyParams $params
     */
    public function save(array $params, ?RequestOptions $options = null): SavedPolicy
    {
        [$query, $body] = $this->split($this->params($params, 'SavePolicy', 'routingPolicy.save params'));

        return $this->object($this->request('PUT', self::PATH, $query, $options, true, $body, defaultMaxRetries: 0), SavedPolicy::class);
    }

    /**
     * Archives the active policy: payments go back to autopilot.
     *
     * @param DisablePolicyParams $params
     */
    public function disable(array $params = [], ?RequestOptions $options = null): DisabledPolicy
    {
        $query = $this->toQuery($this->params($params, 'DisablePolicy', 'routingPolicy.disable params'));

        return $this->object($this->request('DELETE', self::PATH, $query, $options), DisabledPolicy::class);
    }

    /**
     * Runs the real resolver on a sample payment with the candidate `rules`, or the active policy when `rules` is
     * left out. Writes nothing.
     *
     * @param SimulateRoutingParams $params
     */
    public function simulate(array $params, ?RequestOptions $options = null): Simulation
    {
        [$query, $body] = $this->split($this->params($params, 'SimulateRouting', 'routingPolicy.simulate params'));

        return $this->object($this->request('POST', self::PATH.'/simulate', $query, $options, true, $body), Simulation::class);
    }
}
