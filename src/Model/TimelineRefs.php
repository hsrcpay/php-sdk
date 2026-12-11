<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Records a timeline entry is about.
 *
 * @property-read string|null $charge_id Charge id.
 * @property-read int|null $attempt_no Attempt number.
 * @property-read string|null $routing_plan_id Routing plan id.
 * @property-read string|null $ingest_event_id Id of the ingested provider event.
 * @property-read string|null $provider_identifier Provider, for example `stripe`.
 */
final class TimelineRefs extends HsrcpayObject
{
    protected const SCHEMA = [
        'charge_id' => '?string',
        'attempt_no' => '?int',
        'routing_plan_id' => '?string',
        'ingest_event_id' => '?string',
        'provider_identifier' => '?string',
    ];
}
