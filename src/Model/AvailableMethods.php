<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The payment methods a payment can be paid with.
 *
 * @property-read list<AvailableMethod> $methods Each method once, however many provider configs can take it.
 */
final class AvailableMethods extends HsrcpayObject
{
    protected const SCHEMA = [
        'methods' => 'list<AvailableMethod>',
    ];

    protected const REQUIRED = ['methods'];
}
