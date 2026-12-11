<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Value of a `capacity` feature.
 *
 * @property-read mixed $limit Number of units, or unlimited.
 * @property-read bool|null $per_unit Whether the limit is multiplied by the quantity bought.
 */
final class CapacityEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'limit' => 'mixed',
        'per_unit' => '?bool',
    ];

    protected const REQUIRED = ['limit'];
}
