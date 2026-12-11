<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The current payment of a session, on hosted checkout reads.
 *
 * @property-read string $id Payment id.
 * @property-read string $status Status of the payment, such as `SUCCEEDED`. See `\Hsrcpay\Enum\PaymentStatus`.
 * @property-read mixed $next_action What the payer has to do next (3D Secure, a redirect, a QR code, a transfer),
 * if anything.
 */
final class CheckoutSessionPayment extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'status' => 'string',
        'next_action' => 'mixed',
    ];

    protected const REQUIRED = ['id', 'status'];
}
