<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Model\MeterEventIngestResult;
use Hsrcpay\RequestOptions;

/**
 * Ingests usage events (`POST /v1/billing/meter-events`). A batch answers per event: `accepted`, `duplicate` or
 * `invalid`. A single event that is invalid fails with an `ApiException` instead (400 `{ code, message }`).
 *
 * @phpstan-import-type MeterEventParams from \Hsrcpay\Params
 */
final class MeterEvents extends AbstractResource
{
    /** The API accepts at most this many events per batch. */
    public const MAX_BATCH_SIZE = 500;

    /**
     * Pass one event (`event_name`, `timestamp`, `payload`, `identifier`) or a batch (`events`), plus an optional
     * `account_id`, which is sent as a query parameter.
     *
     * @param MeterEventParams|array{events: list<MeterEventParams>, account_id?: string}|(MeterEventParams&array{account_id?: string}) $params
     *
     * @return list<MeterEventIngestResult>
     */
    public function ingest(array $params, ?RequestOptions $options = null): array
    {
        $label = 'meterEvents.ingest params';
        [$query, $body] = $this->split($this->params($params, '', $label));
        if (\array_key_exists('events', $body)) {
            $events = $body['events'];
            if (!\is_array($events) || !array_is_list($events) || [] === $events || \count($events) > self::MAX_BATCH_SIZE) {
                throw new ValidationException($label, ['events: must be a list of 1 to '.self::MAX_BATCH_SIZE.' events']);
            }
            if (\count($body) > 1) {
                throw new ValidationException($label, ['(root): pass either `events` or the fields of one event']);
            }
            foreach ($events as $index => $event) {
                if (!\is_array($event)) {
                    throw new ValidationException($label, ["events.{$index}: expected an object"]);
                }
                $this->params($event, 'MeterEvent', $label." events.{$index}");
            }
        } else {
            $this->params($body, 'MeterEvent', $label);
        }

        return $this->listOf($this->request('POST', '/v1/billing/meter-events', $query, $options, true, $body), MeterEventIngestResult::class);
    }
}
