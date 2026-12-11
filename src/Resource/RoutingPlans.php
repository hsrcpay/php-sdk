<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\RoutingPlan;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Routing decisions of payments. `include_charges` and `include_payment` add the charges and the payment to each plan.
 *
 * @phpstan-import-type ListRoutingPlansParams from \Hsrcpay\Params
 * @phpstan-import-type RetrieveRoutingPlanParams from \Hsrcpay\Params
 */
final class RoutingPlans extends AbstractResource
{
    /**
     * @param ListRoutingPlansParams $params
     *
     * @return Page<RoutingPlan>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListRoutingPlans', 'routingPlans.list params'));

        return $this->paginate('/v1/routing-plans', $query, RoutingPlan::class, $options);
    }

    /**
     * @param RetrieveRoutingPlanParams $params
     */
    public function retrieve(string $routingPlanId, array $params = [], ?RequestOptions $options = null): RoutingPlan
    {
        $query = $this->toQuery($this->params($params, 'RetrieveRoutingPlan', 'routingPlans.retrieve params'));
        $path = '/v1/routing-plans/'.$this->id($routingPlanId, 'routingPlanId');

        return $this->object($this->request('GET', $path, $query, $options), RoutingPlan::class);
    }
}
