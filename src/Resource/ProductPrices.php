<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Enum\PriceStatus;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Model\Price;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Prices of one product (`/v1/products/{id}/prices`). The product id identifies the account, so none of these
 * methods take an `account_id`. Deleting a price is reserved to the platform and is not exposed.
 *
 * @phpstan-import-type ListProductPricesParams from \Hsrcpay\Params
 * @phpstan-import-type CreatePriceParams from \Hsrcpay\Params
 * @phpstan-import-type UpdatePriceParams from \Hsrcpay\Params
 */
final class ProductPrices extends AbstractResource
{
    /**
     * @param ListProductPricesParams $params
     *
     * @return Page<Price>
     */
    public function list(string $productId, array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListProductPrices', 'products.prices.list params'));

        return $this->paginate($this->base($productId), $query, Price::class, $options);
    }

    /**
     * @param CreatePriceParams $params
     */
    public function create(string $productId, array $params, ?RequestOptions $options = null): Price
    {
        $body = $this->params($params, 'CreatePrice', 'products.prices.create params');

        return $this->object($this->request('POST', $this->base($productId), [], $options, true, $body), Price::class);
    }

    /** Answers 404 when the price belongs to another product. */
    public function retrieve(string $productId, string $priceId, ?RequestOptions $options = null): Price
    {
        return $this->object($this->request('GET', $this->path($productId, $priceId), [], $options), Price::class);
    }

    /**
     * @param UpdatePriceParams $params
     */
    public function update(string $productId, string $priceId, array $params, ?RequestOptions $options = null): Price
    {
        $body = $this->params($params, 'UpdatePrice', 'products.prices.update params');

        return $this->object($this->request('PUT', $this->path($productId, $priceId), [], $options, true, $body), Price::class);
    }

    /**
     * `active` and `inactive` switch back and forth, either goes to `archived` (terminal). The default price must
     * stay active.
     */
    public function updateStatus(string $productId, string $priceId, string $status, ?RequestOptions $options = null): Price
    {
        if (!\in_array($status, PriceStatus::values(), true)) {
            throw new ValidationException('products.prices.updateStatus status', ['status: must be one of '.implode(', ', PriceStatus::values())]);
        }

        return $this->object($this->request('POST', $this->path($productId, $priceId).'/status', [], $options, true, ['status' => $status]), Price::class);
    }

    private function base(string $productId): string
    {
        return '/v1/products/'.$this->id($productId, 'productId').'/prices';
    }

    private function path(string $productId, string $priceId): string
    {
        return $this->base($productId).'/'.$this->id($priceId, 'priceId');
    }
}
