<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Revenue of a payment link in one currency.
 *
 * @property-read string $currency Currency code.
 * @property-read int|string $amount_minor Revenue in minor units (sent by the API as a decimal string).
 */
final class PaymentLinkRevenue extends HsrcpayObject
{
    protected const SCHEMA = [
        'currency' => 'string',
        'amount_minor' => 'intstr',
    ];

    protected const REQUIRED = ['currency', 'amount_minor'];
}
