<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\Meter;
use Hsrcpay\Model\MeterEventSummary;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Meters turn raw events into usage per customer. Meters are deactivated, never deleted.
 *
 * @phpstan-import-type CreateMeterParams from \Hsrcpay\Params
 * @phpstan-import-type ListMetersParams from \Hsrcpay\Params
 * @phpstan-import-type MeterScopeParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateMeterParams from \Hsrcpay\Params
 * @phpstan-import-type ListMeterEventSummariesParams from \Hsrcpay\Params
 */
final class Meters extends AbstractResource
{
    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CreateMeterParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Meter
    {
        [$query, $body] = $this->split($this->params($params, 'CreateMeter', 'meters.create params'));

        return $this->object($this->request('POST', '/v1/billing/meters', $query, $options, true, $body), Meter::class);
    }

    /**
     * @param ListMetersParams $params
     *
     * @return Page<Meter>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListMeters', 'meters.list params'));

        return $this->paginate('/v1/billing/meters', $query, Meter::class, $options);
    }

    /**
     * @param MeterScopeParams $params
     */
    public function retrieve(string $meterId, array $params = [], ?RequestOptions $options = null): Meter
    {
        $query = $this->toQuery($this->params($params, 'MeterScope', 'meters.retrieve params'));

        return $this->object($this->request('GET', $this->path($meterId), $query, $options), Meter::class);
    }

    /**
     * @param UpdateMeterParams $params
     */
    public function update(string $meterId, array $params, ?RequestOptions $options = null): Meter
    {
        [$query, $body] = $this->split($this->params($params, 'UpdateMeter', 'meters.update params'));

        return $this->object($this->request('PATCH', $this->path($meterId), $query, $options, true, $body), Meter::class);
    }

    /**
     * Stops the meter from accepting new events. Its rows stay.
     *
     * @param MeterScopeParams $params
     */
    public function deactivate(string $meterId, array $params = [], ?RequestOptions $options = null): Meter
    {
        $query = $this->toQuery($this->params($params, 'MeterScope', 'meters.deactivate params'));

        return $this->object($this->request('POST', $this->path($meterId).'/deactivate', $query, $options), Meter::class);
    }

    /**
     * Lets the meter accept events again.
     *
     * @param MeterScopeParams $params
     */
    public function reactivate(string $meterId, array $params = [], ?RequestOptions $options = null): Meter
    {
        $query = $this->toQuery($this->params($params, 'MeterScope', 'meters.reactivate params'));

        return $this->object($this->request('POST', $this->path($meterId).'/reactivate', $query, $options), Meter::class);
    }

    /**
     * Usage of one customer on the meter per UTC hour or UTC day, from processed buckets. Windows without data are
     * omitted. A range that yields more than 1000 windows is refused by the API.
     *
     * @param ListMeterEventSummariesParams $params
     *
     * @return list<MeterEventSummary>
     */
    public function eventSummaries(string $meterId, array $params, ?RequestOptions $options = null): array
    {
        $query = $this->toQuery($this->params($params, 'ListMeterEventSummaries', 'meters.eventSummaries params'));

        return $this->listOf($this->request('GET', $this->path($meterId).'/event-summaries', $query, $options), MeterEventSummary::class);
    }

    private function path(string $meterId): string
    {
        return '/v1/billing/meters/'.$this->id($meterId, 'meterId');
    }
}
