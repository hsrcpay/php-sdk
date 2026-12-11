<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One bullet point shown on checkout.
 *
 * @property-read string $name Text of the bullet point.
 */
final class MarketingFeature extends HsrcpayObject
{
    protected const SCHEMA = [
        'name' => 'string',
    ];

    protected const REQUIRED = ['name'];
}
