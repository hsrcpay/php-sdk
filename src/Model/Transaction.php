<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A payment and everything its charge attempts used.
 *
 * @property-read Payment $payment The payment.
 * @property-read list<mixed> $payment_methods Payment methods used by the attempts.
 * @property-read list<TransactionProviderConfig> $payment_provider_configs Provider configs used by the attempts.
 * @property-read list<TransactionProvider> $payment_providers Providers used by the attempts.
 */
final class Transaction extends HsrcpayObject
{
    protected const SCHEMA = [
        'payment' => 'Payment',
        'payment_methods' => 'list<mixed>',
        'payment_provider_configs' => 'list<TransactionProviderConfig>',
        'payment_providers' => 'list<TransactionProvider>',
    ];

    protected const REQUIRED = ['payment'];

    protected const DEFAULTS = [
        'payment_methods' => [],
        'payment_provider_configs' => [],
        'payment_providers' => [],
    ];
}
