<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A payment. Amounts are in minor units.
 *
 * @property-read string $id Payment id.
 * @property-read string|null $account_id Owning account.
 * @property-read string|null $customer_id Customer of the payment.
 * @property-read string|null $product_id Catalog product this payment sells.
 * @property-read string|null $price_id Catalog price this payment sells.
 * @property-read int $amount Amount in minor units.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $status Status of the payment. See `\Hsrcpay\Enum\PaymentStatus`.
 * @property-read array<string, mixed> $metadata Metadata of the payment.
 * @property-read string $created_at When the payment was created, ISO 8601.
 * @property-read string $updated_at When the payment last changed, ISO 8601.
 * @property-read string|null $checkout_session_id Checkout session that created the payment.
 * @property-read int|null $installments Number of installments.
 * @property-read PaymentPreferences $preferences What the payment asks for: capture, card authentication, pinned
 * configs.
 * @property-read mixed $next_action What the customer does next while the payment is `REQUIRES_ACTION`; null
 * otherwise.
 * @property-read string|null $routing_origin What decided the provider order of the last confirm. See
 * `\Hsrcpay\Enum\RoutingOrigin`.
 * @property-read list<Charge>|null $charges Charges of the payment; present with `include_charges`.
 * @property-read ChargeAttempt|null $latest_attempt Outcome of the active charge; present with `include_charges`.
 * @property-read mixed $customer The linked customer; present with `include_customer`.
 * @property-read list<RoutingPlan>|null $routing_plans Routing plans of the payment; present with
 * `include_routing_plans`.
 * @property-read list<mixed>|null $events Timeline events of the payment; present with `include_events`.
 */
final class Payment extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => '?string',
        'customer_id' => '?string',
        'product_id' => '?string',
        'price_id' => '?string',
        'amount' => 'int',
        'currency' => 'string',
        'status' => 'string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
        'checkout_session_id' => '?string',
        'installments' => '?int',
        'preferences' => 'PaymentPreferences',
        'next_action' => 'mixed',
        'routing_origin' => '?string',
        'charges' => '?list<Charge>',
        'latest_attempt' => '?ChargeAttempt',
        'customer' => 'mixed',
        'routing_plans' => '?list<RoutingPlan>',
        'events' => '?list<mixed>',
    ];

    protected const REQUIRED = ['id', 'amount', 'currency', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
        'preferences' => [],
    ];
}
