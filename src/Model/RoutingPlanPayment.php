<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The payment embedded in a routing plan (core fields only).
 *
 * @property-read string $id Payment id.
 * @property-read string|null $account_id Owning account.
 * @property-read string|null $customer_id Customer of the payment.
 * @property-read int $amount Amount in minor units.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $status Status of the payment. See `\Hsrcpay\Enum\PaymentStatus`.
 * @property-read array<string, mixed> $metadata Metadata of the payment.
 * @property-read string $created_at When the payment was created, ISO 8601.
 * @property-read string $updated_at When the payment last changed, ISO 8601.
 * @property-read string|null $checkout_session_id Checkout session that created the payment.
 * @property-read int|null $installments Number of installments.
 * @property-read string|null $routing_origin What decided the provider order of the last confirm. See
 * `\Hsrcpay\Enum\RoutingOrigin`.
 */
final class RoutingPlanPayment extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => '?string',
        'customer_id' => '?string',
        'amount' => 'int',
        'currency' => 'string',
        'status' => 'string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
        'checkout_session_id' => '?string',
        'installments' => '?int',
        'routing_origin' => '?string',
    ];

    protected const REQUIRED = ['id', 'amount', 'currency', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
