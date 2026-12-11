<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Payment statistics of a payment link.
 *
 * @property-read string $payment_link_id The payment link.
 * @property-read int $total_payments Number of payments.
 * @property-read int $successful_payments Number of successful payments.
 * @property-read int $failed_payments Number of failed payments.
 * @property-read int $pending_payments Number of pending payments.
 * @property-read float $success_rate Share of successful payments.
 * @property-read list<PaymentLinkRevenue> $revenue_by_currency Revenue per currency.
 * @property-read list<PaymentLinkRecentPayment> $recent_payments The most recent payments.
 */
final class PaymentLinkStats extends HsrcpayObject
{
    protected const SCHEMA = [
        'payment_link_id' => 'string',
        'total_payments' => 'int',
        'successful_payments' => 'int',
        'failed_payments' => 'int',
        'pending_payments' => 'int',
        'success_rate' => 'float',
        'revenue_by_currency' => 'list<PaymentLinkRevenue>',
        'recent_payments' => 'list<PaymentLinkRecentPayment>',
    ];

    protected const REQUIRED = ['payment_link_id', 'total_payments', 'successful_payments', 'failed_payments', 'pending_payments', 'success_rate'];

    protected const DEFAULTS = [
        'revenue_by_currency' => [],
        'recent_payments' => [],
    ];
}
