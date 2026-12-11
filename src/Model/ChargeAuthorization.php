<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A provider authorization of an attempt.
 *
 * @property-read string $id Record id.
 * @property-read string $payment_id Payment id.
 * @property-read string $charge_id Charge id.
 * @property-read string $status Status of the authorization. See `\Hsrcpay\Enum\AuthorizationStatus`.
 * @property-read int|null $amount Authorized amount in minor units.
 * @property-read string|null $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string|null $error Error reported by the provider.
 * @property-read string $created_at When the record was created, ISO 8601.
 * @property-read string $updated_at When the record last changed, ISO 8601.
 */
final class ChargeAuthorization extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_id' => 'string',
        'charge_id' => 'string',
        'status' => 'string',
        'amount' => '?int',
        'currency' => '?string',
        'error' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'payment_id', 'charge_id', 'status', 'created_at', 'updated_at'];
}
