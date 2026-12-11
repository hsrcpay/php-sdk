<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Whether unused credits carry over to the next period.
 *
 * @property-read bool $enabled Whether credits carry over.
 * @property-read string|null $max Most credits carried over, as a decimal string.
 */
final class CreditRollover extends HsrcpayObject
{
    protected const SCHEMA = [
        'enabled' => 'bool',
        'max' => '?string',
    ];

    protected const REQUIRED = ['enabled'];
}
