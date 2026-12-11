<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Package pricing: the quantity is divided before billing.
 *
 * @property-read int $divide_by Units per package.
 * @property-read string $round How a fractional number of packages is rounded. See
 * `\Hsrcpay\Enum\TransformQuantityRound`.
 */
final class TransformQuantity extends HsrcpayObject
{
    protected const SCHEMA = [
        'divide_by' => 'int',
        'round' => 'string',
    ];

    protected const REQUIRED = ['divide_by', 'round'];
}
