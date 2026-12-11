<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Billing emails sent to the merchant's customers.
 *
 * @property-read bool $enabled Master switch for every billing email.
 * @property-read bool $invoice_sent Email when an invoice is sent for payment.
 * @property-read bool $payment_failed Email when a payment fails.
 * @property-read bool $receipt Email receipt after a payment.
 * @property-read bool $trial_ending Email before a trial ends.
 * @property-read bool $upcoming_renewal Email before a renewal.
 * @property-read bool $subscription_canceled Email when a subscription is canceled.
 */
final class CustomerEmailSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'enabled' => 'bool',
        'invoice_sent' => 'bool',
        'payment_failed' => 'bool',
        'receipt' => 'bool',
        'trial_ending' => 'bool',
        'upcoming_renewal' => 'bool',
        'subscription_canceled' => 'bool',
    ];

    protected const REQUIRED = ['enabled', 'invoice_sent', 'payment_failed', 'receipt', 'trial_ending', 'upcoming_renewal', 'subscription_canceled'];
}
