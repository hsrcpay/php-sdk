<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Price;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Account-wide prices. `account_id` is optional with an API key (it is the key's account).
 *
 * @phpstan-import-type ListPricesParams from \Hsrcpay\Params
 */
final class Prices extends AbstractResource
{
    /**
     * `lookup_keys` takes a list and is sent comma-separated.
     *
     * @param ListPricesParams $params
     *
     * @return Page<Price>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListPrices', 'prices.list params'));

        return $this->paginate('/v1/prices', $query, Price::class, $options);
    }

    public function retrieve(string $priceId, ?RequestOptions $options = null): Price
    {
        return $this->object($this->request('GET', '/v1/prices/'.$this->id($priceId, 'priceId'), [], $options), Price::class);
    }
}
