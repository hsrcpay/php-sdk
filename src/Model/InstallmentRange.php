<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * An installment count range.
 *
 * @property-read int|null $min Smallest count.
 * @property-read int|null $max Largest count.
 */
final class InstallmentRange extends HsrcpayObject
{
    protected const SCHEMA = [
        'min' => '?int',
        'max' => '?int',
    ];
}
