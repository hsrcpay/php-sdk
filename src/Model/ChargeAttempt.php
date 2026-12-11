<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Outcome summary of one provider attempt.
 *
 * @property-read string $charge_id The charge of the attempt.
 * @property-read int|null $attempt_no Monotonic attempt number within the payment.
 * @property-read string $attempt_reason Why the attempt was made. See `\Hsrcpay\Enum\ChargeAttemptReason`.
 * @property-read string $customer_action What the customer did on this attempt. See `\Hsrcpay\Enum\CustomerAction`.
 * @property-read string|null $three_ds_status 3D Secure status reported by the provider.
 * @property-read string|null $decline_class Class of the decline; null when the attempt did not fail. See
 * `\Hsrcpay\Enum\DeclineClass`.
 * @property-read string|null $decline_code Platform decline code.
 * @property-read string|null $provider_decline_code Raw provider decline code.
 * @property-read bool $retryable Whether another confirm can make sense (soft declines and provider errors).
 */
final class ChargeAttempt extends HsrcpayObject
{
    protected const SCHEMA = [
        'charge_id' => 'string',
        'attempt_no' => '?int',
        'attempt_reason' => 'string',
        'customer_action' => 'string',
        'three_ds_status' => '?string',
        'decline_class' => '?string',
        'decline_code' => '?string',
        'provider_decline_code' => '?string',
        'retryable' => 'bool',
    ];

    protected const REQUIRED = ['charge_id', 'attempt_reason', 'customer_action', 'retryable'];
}
