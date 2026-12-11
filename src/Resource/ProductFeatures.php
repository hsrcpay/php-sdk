<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\ProductFeature;
use Hsrcpay\RequestOptions;

/**
 * Features of one product (`/v1/products/{id}/features`). The product id identifies the account, so `account_id`
 * is optional and only needed to name another account explicitly.
 *
 * @phpstan-import-type ListProductFeaturesParams from \Hsrcpay\Params
 * @phpstan-import-type SetProductFeatureParams from \Hsrcpay\Params
 * @phpstan-import-type RemoveProductFeatureParams from \Hsrcpay\Params
 */
final class ProductFeatures extends AbstractResource
{
    /**
     * Product-level values and per-price overrides, in one list.
     *
     * @param ListProductFeaturesParams $params
     *
     * @return list<ProductFeature>
     */
    public function list(string $productId, array $params = [], ?RequestOptions $options = null): array
    {
        $path = '/v1/products/'.$this->id($productId, 'productId').'/features';
        $query = $this->toQuery($this->params($params, 'ListProductFeatures', 'products.features.list params'));

        return $this->listOf($this->request('GET', $path, $query, $options), ProductFeature::class);
    }

    /**
     * Attaches the feature to the product, or updates its value. Pass `price_id` to set an override for one price.
     *
     * @param SetProductFeatureParams $params
     */
    public function set(string $productId, string $featureId, array $params, ?RequestOptions $options = null): ProductFeature
    {
        [$query, $body] = $this->split($this->params($params, 'SetProductFeature', 'products.features.set params'));

        return $this->object($this->request('PUT', $this->path($productId, $featureId), $query, $options, true, $body), ProductFeature::class);
    }

    /**
     * Detaches the feature from the product, or from one price when `price_id` is given.
     *
     * @param RemoveProductFeatureParams $params
     */
    public function remove(string $productId, string $featureId, array $params = [], ?RequestOptions $options = null): void
    {
        $query = $this->toQuery($this->params($params, 'RemoveProductFeature', 'products.features.remove params'));
        $this->sendVoid($this->request('DELETE', $this->path($productId, $featureId), $query, $options));
    }

    private function path(string $productId, string $featureId): string
    {
        return '/v1/products/'.$this->id($productId, 'productId').'/features/'.$this->id($featureId, 'featureId');
    }
}
