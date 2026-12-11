<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The credit a customer holds in one currency.
 *
 * @property-read string $id Balance id.
 * @property-read string $customer_id Customer the balance belongs to.
 * @property-read string $currency Currency of the balance. See `\Hsrcpay\Enum\Currency`.
 * @property-read int|string $amount Balance in minor units. The API sends it as an integer string.
 * @property-read string $created_at When the balance was created, ISO 8601.
 * @property-read string $updated_at When the balance last changed, ISO 8601.
 */
final class CustomerCreditBalance extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'customer_id' => 'string',
        'currency' => 'string',
        'amount' => 'intstr',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'customer_id', 'currency', 'amount', 'created_at', 'updated_at'];
}
