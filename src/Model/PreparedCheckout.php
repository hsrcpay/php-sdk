<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `prepare`.
 *
 * @property-read CheckoutSession $checkout_session The session, now `PROCESSING`.
 * @property-read mixed $payment The payment to confirm with `payments().confirm(..)`. The API sends it as stored,
 * not in the shape of `Payment`(crate::payments::Payment), so it is kept as JSON: read its `id`.
 */
final class PreparedCheckout extends HsrcpayObject
{
    protected const SCHEMA = [
        'checkout_session' => 'CheckoutSession',
        'payment' => 'mixed',
    ];

    protected const REQUIRED = ['checkout_session', 'payment'];
}
