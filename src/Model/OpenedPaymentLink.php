<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `open`.
 *
 * @property-read CheckoutSession $checkout_session The new checkout session.
 * @property-read string $redirect_url Hosted checkout URL to send the payer to.
 */
final class OpenedPaymentLink extends HsrcpayObject
{
    protected const SCHEMA = [
        'checkout_session' => 'CheckoutSession',
        'redirect_url' => 'string',
    ];

    protected const REQUIRED = ['checkout_session', 'redirect_url'];
}
