<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A 3D Secure challenge of an attempt.
 *
 * @property-read string $id Record id.
 * @property-read string $payment_id Payment id.
 * @property-read string $charge_id Charge id.
 * @property-read string $status Status of the challenge. See `\Hsrcpay\Enum\ThreeDsChallengeStatus`.
 * @property-read string|null $error_code Error code.
 * @property-read string|null $error_message Error message.
 * @property-read string|null $hsrcpay_comment Note added by HSRCPay.
 * @property-read string|null $provider_reference The provider's reference.
 * @property-read string $created_at When the record was created, ISO 8601.
 * @property-read string $updated_at When the record last changed, ISO 8601.
 */
final class ThreeDsChallenge extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_id' => 'string',
        'charge_id' => 'string',
        'status' => 'string',
        'error_code' => '?string',
        'error_message' => '?string',
        'hsrcpay_comment' => '?string',
        'provider_reference' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'payment_id', 'charge_id', 'status', 'created_at', 'updated_at'];
}
