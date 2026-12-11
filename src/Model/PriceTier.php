<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One row of a tier table.
 *
 * @property-read int|null $up_to Upper bound of the tier; null for the last tier.
 * @property-read int|null $unit_amount Amount per unit in this tier, minor units.
 * @property-read int|null $flat_amount Flat amount for the tier, minor units.
 */
final class PriceTier extends HsrcpayObject
{
    protected const SCHEMA = [
        'up_to' => '?int',
        'unit_amount' => '?int',
        'flat_amount' => '?int',
    ];
}
