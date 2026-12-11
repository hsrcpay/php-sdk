<?php

declare(strict_types=1);

/*
 * A webhook endpoint. Point a webhook at this script and set HSRCPAY_WEBHOOK_SECRET to its signing secret
 * (`$hsrcpay->webhooks->secret($webhookId)`).
 */

use Hsrcpay\Exception\HsrcpayException;
use Hsrcpay\Webhook\WebhookSignature;

require __DIR__.'/../vendor/autoload.php';

$secret = (string) getenv('HSRCPAY_WEBHOOK_SECRET');

// Verify the raw body exactly as received: a decoded and re-encoded body no longer matches the signature.
$payload = (string) file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_HSRCPAY_SIGNATURE'] ?? null;

try {
    $event = WebhookSignature::constructEvent($payload, is_string($signature) ? $signature : null, $secret);
} catch (HsrcpayException $error) {
    http_response_code(400);
    echo 'Invalid webhook';

    return;
}

// The event id is stable across delivery retries: store it and skip ids you have already handled.
switch ($event->event) {
    case 'payment.succeeded':
        // Mark the order paid. `$event->data->object` is the payment as the API sent it.
        break;
    default:
        // Acknowledge events you do not handle, or they are retried.
        break;
}

http_response_code(200);
