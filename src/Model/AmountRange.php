<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * An amount range in minor units. The API sends the bounds as decimal strings; both forms are read.
 *
 * @property-read int|string|null $min Smallest amount.
 * @property-read int|string|null $max Largest amount.
 */
final class AmountRange extends HsrcpayObject
{
    protected const SCHEMA = [
        'min' => '?intstr',
        'max' => '?intstr',
    ];
}
