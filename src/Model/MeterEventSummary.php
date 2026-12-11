<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Usage of one customer in one window.
 *
 * @property-read string $window_start Start of the window, ISO 8601.
 * @property-read string $window_end End of the window, ISO 8601.
 * @property-read string $value Usage in the meter's aggregation, as a decimal string.
 */
final class MeterEventSummary extends HsrcpayObject
{
    protected const SCHEMA = [
        'window_start' => 'string',
        'window_end' => 'string',
        'value' => 'string',
    ];

    protected const REQUIRED = ['window_start', 'window_end', 'value'];
}
