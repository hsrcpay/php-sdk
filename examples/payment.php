<?php

declare(strict_types=1);

/*
 * Creates a payment, confirms it with a saved payment method and refunds it.
 *
 *     HSRCPAY_API_KEY=sk_test_... php examples/payment.php pm_...
 */

use Hsrcpay\Enum\RefundReason;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ErrorClassifier;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\RequestOptions;

require __DIR__.'/../vendor/autoload.php';

$apiKey = getenv('HSRCPAY_API_KEY');
$paymentMethodId = $argv[1] ?? null;
if (!is_string($apiKey) || '' === $apiKey || null === $paymentMethodId) {
    fwrite(\STDERR, "Usage: HSRCPAY_API_KEY=sk_test_... php examples/payment.php <payment method id>\n");
    exit(1);
}

$hsrcpay = new HsrcpayClient($apiKey);

try {
    // Amounts are integers in minor units: 2500 is 25.00 TRY.
    $payment = $hsrcpay->payments->create([
        'amount' => 2500,
        'currency' => 'TRY',
        'metadata' => ['order_id' => '1042'],
    ]);

    // The idempotency key makes a retry of the confirm safe, so the SDK retries it on 429/502/503/504.
    $confirmed = $hsrcpay->payments->confirm(
        $payment->id,
        ['payment_method' => ['id' => $paymentMethodId]],
        new RequestOptions(idempotencyKey: 'order-1042-confirm'),
    );
    echo "Payment {$confirmed->payment->id} is {$confirmed->payment->status}\n";

    $refunded = $hsrcpay->payments->refund($confirmed->payment->id, ['reason' => RefundReason::CUSTOMER_REQUEST]);
    echo "Refund requested, status {$refunded->status}\n";
} catch (ApiException $error) {
    $kind = ErrorClassifier::classify($error)->kind->value;
    fwrite(\STDERR, "API error {$error->status} ({$kind}): {$error->getMessage()}, request id {$error->requestId}\n");
    exit(1);
}
