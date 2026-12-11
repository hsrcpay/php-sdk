<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A recent payment of a payment link.
 *
 * @property-read string $id Payment id.
 * @property-read int|string $amount_minor Amount in minor units (sent by the API as a decimal string).
 * @property-read string $currency Currency code.
 * @property-read string $status Status of the payment.
 * @property-read string|null $checkout_session_id The checkout session of the payment.
 * @property-read string|null $customer_label Who paid, as shown in the dashboard.
 * @property-read string $created_at When the payment was created, ISO 8601.
 */
final class PaymentLinkRecentPayment extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'amount_minor' => 'intstr',
        'currency' => 'string',
        'status' => 'string',
        'checkout_session_id' => '?string',
        'customer_label' => '?string',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'amount_minor', 'currency', 'status', 'created_at'];
}
