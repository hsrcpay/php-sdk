<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Feature;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Account features, the units that entitlements, product features and grants refer to. Archived features produce
 * no entitlements.
 *
 * @phpstan-import-type CreateFeatureParams from \Hsrcpay\Params
 * @phpstan-import-type ListFeaturesParams from \Hsrcpay\Params
 * @phpstan-import-type FeatureScopeParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateFeatureParams from \Hsrcpay\Params
 */
final class Features extends AbstractResource
{
    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CreateFeatureParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Feature
    {
        [$query, $body] = $this->split($this->params($params, 'CreateFeature', 'features.create params'));

        return $this->object($this->request('POST', '/v1/features', $query, $options, true, $body), Feature::class);
    }

    /**
     * Archived features are listed only with `status: "archived"`.
     *
     * @param ListFeaturesParams $params
     *
     * @return Page<Feature>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListFeatures', 'features.list params'));

        return $this->paginate('/v1/features', $query, Feature::class, $options);
    }

    /**
     * @param FeatureScopeParams $params
     */
    public function retrieve(string $featureId, array $params = [], ?RequestOptions $options = null): Feature
    {
        $query = $this->toQuery($this->params($params, 'FeatureScope', 'features.retrieve params'));

        return $this->object($this->request('GET', $this->path($featureId), $query, $options), Feature::class);
    }

    /**
     * @param UpdateFeatureParams $params
     */
    public function update(string $featureId, array $params, ?RequestOptions $options = null): Feature
    {
        [$query, $body] = $this->split($this->params($params, 'UpdateFeature', 'features.update params'));

        return $this->object($this->request('PATCH', $this->path($featureId), $query, $options, true, $body), Feature::class);
    }

    /**
     * Retires the feature. Features are never deleted; archiving an archived feature succeeds.
     *
     * @param FeatureScopeParams $params
     */
    public function archive(string $featureId, array $params = [], ?RequestOptions $options = null): Feature
    {
        $query = $this->toQuery($this->params($params, 'FeatureScope', 'features.archive params'));

        return $this->object($this->request('POST', $this->path($featureId).'/archive', $query, $options), Feature::class);
    }

    private function path(string $featureId): string
    {
        return '/v1/features/'.$this->id($featureId, 'featureId');
    }
}
