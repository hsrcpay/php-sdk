<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Charge;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Charges: the provider attempts behind a payment.
 *
 * @phpstan-import-type RetrieveChargeParams from \Hsrcpay\Params
 * @phpstan-import-type ListChargesParams from \Hsrcpay\Params
 */
final class Charges extends AbstractResource
{
    /**
     * @param RetrieveChargeParams $params
     */
    public function retrieve(string $chargeId, array $params = [], ?RequestOptions $options = null): Charge
    {
        $query = $this->toQuery($this->params($params, 'RetrieveCharge', 'charges.retrieve params'));

        return $this->object($this->request('GET', '/v1/charges/'.$this->id($chargeId, 'chargeId'), $query, $options), Charge::class);
    }

    /**
     * @param ListChargesParams $params
     *
     * @return Page<Charge>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListCharges', 'charges.list params'));

        return $this->paginate('/v1/charges', $query, Charge::class, $options);
    }
}
