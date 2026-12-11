<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `payments().confirm(..)`.
 *
 * @property-read Payment $payment The payment after the confirm, with its charges.
 * @property-read ConfirmResult $confirmResult What the confirm did.
 */
final class ConfirmedPayment extends HsrcpayObject
{
    protected const SCHEMA = [
        'payment' => 'Payment',
        'confirmResult' => 'ConfirmResult',
    ];

    protected const REQUIRED = ['payment', 'confirmResult'];
}
