<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Refund;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Refunds of an account. A refund is created with `payments->refund()`.
 *
 * @phpstan-import-type ListRefundsParams from \Hsrcpay\Params
 */
final class Refunds extends AbstractResource
{
    public function retrieve(string $refundId, ?RequestOptions $options = null): Refund
    {
        return $this->object($this->request('GET', '/v1/refunds/'.$this->id($refundId, 'refundId'), [], $options), Refund::class);
    }

    /**
     * @param ListRefundsParams $params
     *
     * @return Page<Refund>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListRefunds', 'refunds.list params'));

        return $this->paginate('/v1/refunds', $query, Refund::class, $options);
    }
}
