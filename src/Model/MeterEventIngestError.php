<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Why an ingested event is invalid.
 *
 * @property-read string $code Machine-readable code, for example `invalid_event`.
 * @property-read string $message What is wrong.
 */
final class MeterEventIngestError extends HsrcpayObject
{
    protected const SCHEMA = [
        'code' => 'string',
        'message' => 'string',
    ];

    protected const REQUIRED = ['code', 'message'];
}
