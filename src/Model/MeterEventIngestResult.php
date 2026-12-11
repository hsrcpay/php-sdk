<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Result of one event of `meter_events().ingest(..)`.
 *
 * @property-read int $index Position of the event in the request, starting at 0.
 * @property-read string|null $id Id of the stored event; null for an invalid event.
 * @property-read string $status What happened to the event. See `\Hsrcpay\Enum\MeterEventIngestStatus`.
 * @property-read MeterEventIngestError|null $error Why the event is invalid.
 */
final class MeterEventIngestResult extends HsrcpayObject
{
    protected const SCHEMA = [
        'index' => 'int',
        'id' => '?string',
        'status' => 'string',
        'error' => '?MeterEventIngestError',
    ];

    protected const REQUIRED = ['index', 'status'];
}
