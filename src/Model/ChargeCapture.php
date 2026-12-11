<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A provider capture of an attempt.
 *
 * @property-read string $id Record id.
 * @property-read string $payment_id Payment id.
 * @property-read string $charge_id Charge id.
 * @property-read int $amount Captured amount in minor units.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $status Status of the capture. See `\Hsrcpay\Enum\CaptureStatus`.
 * @property-read string|null $authorization_id The authorization that was captured.
 * @property-read string $created_at When the record was created, ISO 8601.
 * @property-read string $updated_at When the record last changed, ISO 8601.
 */
final class ChargeCapture extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_id' => 'string',
        'charge_id' => 'string',
        'amount' => 'int',
        'currency' => 'string',
        'status' => 'string',
        'authorization_id' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'payment_id', 'charge_id', 'amount', 'currency', 'status', 'created_at', 'updated_at'];
}
