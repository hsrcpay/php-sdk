<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Value of a `rate` feature.
 *
 * @property-read int $limit Requests allowed per window.
 * @property-read string $window Window of the limit. See `\Hsrcpay\Enum\RateWindow`.
 * @property-read int|null $burst Extra requests allowed in a burst.
 */
final class RateEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'limit' => 'int',
        'window' => 'string',
        'burst' => '?int',
    ];

    protected const REQUIRED = ['limit', 'window'];
}
