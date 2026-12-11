<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Bounds of an amount the payer chooses, minor units.
 *
 * @property-read int|null $minimum Lowest amount accepted.
 * @property-read int|null $maximum Highest amount accepted.
 * @property-read int|null $preset Amount suggested to the payer.
 */
final class CustomUnitAmount extends HsrcpayObject
{
    protected const SCHEMA = [
        'minimum' => '?int',
        'maximum' => '?int',
        'preset' => '?int',
    ];
}
