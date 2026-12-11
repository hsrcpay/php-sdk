<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Allowed range of a percentage in basis points.
 *
 * @property-read int $min Smallest value.
 * @property-read int $max Largest value.
 */
final class PercentBpsRange extends HsrcpayObject
{
    protected const SCHEMA = [
        'min' => 'int',
        'max' => 'int',
    ];

    protected const REQUIRED = ['min', 'max'];
}
