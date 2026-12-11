<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Package size and weight of a good.
 *
 * @property-read float $height Height.
 * @property-read float $length Length.
 * @property-read float $weight Weight.
 * @property-read float $width Width.
 */
final class PackageDimensions extends HsrcpayObject
{
    protected const SCHEMA = [
        'height' => 'float',
        'length' => 'float',
        'weight' => 'float',
        'width' => 'float',
    ];

    protected const REQUIRED = ['height', 'length', 'weight', 'width'];
}
