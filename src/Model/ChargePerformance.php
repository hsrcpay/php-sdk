<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Timing of the provider call of a charge.
 *
 * @property-read float|null $duration Duration of the provider call.
 */
final class ChargePerformance extends HsrcpayObject
{
    protected const SCHEMA = [
        'duration' => '?float',
    ];
}
