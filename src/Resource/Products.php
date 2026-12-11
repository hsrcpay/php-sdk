<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Enum\ProductStatus;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Product;
use Hsrcpay\Model\ProductUsage;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Catalog products, with their prices and features as sub-resources.
 *
 * @phpstan-import-type CreateProductParams from \Hsrcpay\Params
 * @phpstan-import-type ListProductsParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateProductParams from \Hsrcpay\Params
 */
final class Products extends AbstractResource
{
    public readonly ProductPrices $prices;
    /** Feature values attached to the product and per-price overrides. */
    public readonly ProductFeatures $features;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->prices = new ProductPrices($http);
        $this->features = new ProductFeatures($http);
    }

    /**
     * `account_id` is part of the request body; omit it with an API key.
     *
     * @param CreateProductParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Product
    {
        $body = $this->params($params, 'CreateProduct', 'products.create params');

        return $this->object($this->request('POST', '/v1/products', [], $options, true, $body), Product::class);
    }

    /** The product id identifies the account; there is no `account_id` parameter. */
    public function retrieve(string $productId, ?RequestOptions $options = null): Product
    {
        return $this->object($this->request('GET', '/v1/products/'.$this->id($productId, 'productId'), [], $options), Product::class);
    }

    /** How many records reference the product and whether it can still be deleted. */
    public function usage(string $productId, ?RequestOptions $options = null): ProductUsage
    {
        $path = '/v1/products/'.$this->id($productId, 'productId').'/usage';

        return $this->object($this->request('GET', $path, [], $options), ProductUsage::class);
    }

    /**
     * @param ListProductsParams $params
     *
     * @return Page<Product>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListProducts', 'products.list params'));

        return $this->paginate('/v1/products', $query, Product::class, $options);
    }

    /**
     * @param UpdateProductParams $params
     */
    public function update(string $productId, array $params, ?RequestOptions $options = null): Product
    {
        $path = '/v1/products/'.$this->id($productId, 'productId');
        $body = $this->params($params, 'UpdateProduct', 'products.update params');

        return $this->object($this->request('PUT', $path, [], $options, true, $body), Product::class);
    }

    /**
     * `active`, `inactive` or `archived` (see `ProductStatus`). Archiving is terminal.
     */
    public function updateStatus(string $productId, string $status, ?RequestOptions $options = null): Product
    {
        if (!\in_array($status, ProductStatus::values(), true)) {
            throw new ValidationException('products.updateStatus status', ['status: must be one of '.implode(', ', ProductStatus::values())]);
        }
        $path = '/v1/products/'.$this->id($productId, 'productId').'/status';

        return $this->object($this->request('POST', $path, [], $options, true, ['status' => $status]), Product::class);
    }

    /**
     * Only for products with no prices that nothing references. Archive everything else. Returns `true` on success.
     */
    public function delete(string $productId, ?RequestOptions $options = null): bool
    {
        $body = $this->http->send($this->request('DELETE', '/v1/products/'.$this->id($productId, 'productId'), [], $options));
        $data = \is_array($body) ? ($body['data'] ?? null) : null;

        return \is_array($data) && true === ($data['success'] ?? null);
    }
}
