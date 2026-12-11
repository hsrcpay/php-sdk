<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One provider attempt of a payment.
 *
 * @property-read string $id Charge id.
 * @property-read string|null $payment_id The payment this charge belongs to.
 * @property-read string|null $payment_method_id The payment method that was charged.
 * @property-read string|null $customer_id Customer of the payment.
 * @property-read string|null $account_id Owning account.
 * @property-read string|null $product_id Catalog product sold by the parent payment.
 * @property-read string|null $price_id Catalog price sold by the parent payment.
 * @property-read string $status Status of the charge. See `\Hsrcpay\Enum\ChargeStatus`.
 * @property-read int $amount Amount in minor units.
 * @property-read int $authorized_amount Authorized amount in minor units.
 * @property-read int $captured_amount Captured amount in minor units.
 * @property-read int $refunded_amount Refunded amount in minor units.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $installments Number of installments.
 * @property-read mixed $security Security details reported by the provider.
 * @property-read mixed $transaction Transaction details reported by the provider.
 * @property-read list<mixed> $exchanges Provider exchanges of the charge.
 * @property-read mixed $details Further provider details.
 * @property-read ChargePerformance|null $performance Timing of the provider call.
 * @property-read array<string, mixed> $metadata Metadata of the charge.
 * @property-read string|null $routing_plan_id The routing plan the charge ran in.
 * @property-read string|null $routing_origin What decided the provider order. See `\Hsrcpay\Enum\RoutingOrigin`.
 * @property-read int|null $attempt_no Monotonic attempt number within the payment.
 * @property-read string|null $previous_charge_id The charge this attempt followed.
 * @property-read string|null $attempt_reason Why this attempt was made. See `\Hsrcpay\Enum\ChargeAttemptReason`.
 * @property-read string|null $decline_class Class of the decline; null when the attempt did not fail. See
 * `\Hsrcpay\Enum\DeclineClass`.
 * @property-read string $provider_identifier Provider that ran the attempt, for example `stripe`.
 * @property-read string $payment_provider_config_id Provider config that ran the attempt.
 * @property-read string $method_key Method key with the processing network, for example `card:visa`.
 * @property-read string $operation Provider operation of the attempt. See `\Hsrcpay\Enum\ChargeOperation`.
 * @property-read string $capture_mode How the charge is captured. See `\Hsrcpay\Enum\CaptureMode`.
 * @property-read string $customer_action What the customer did on this attempt. See `\Hsrcpay\Enum\CustomerAction`.
 * @property-read string $definition_hash Hash of the provider definition the attempt was planned with.
 * @property-read mixed $execution Snapshot of the execution step the attempt ran (never credentials).
 * @property-read CryptoQuote|null $quote Crypto charges: the provider quote and the amount received on chain.
 * @property-read string $created_at When the charge was created, ISO 8601.
 * @property-read string $updated_at When the charge last changed, ISO 8601.
 * @property-read string|null $completed_at When the attempt reached an outcome, ISO 8601.
 * @property-read string|null $superseded_at When a newer attempt replaced this one, ISO 8601.
 * @property-read ChargeAttempt|null $attempt Outcome summary of this attempt.
 * @property-read ChargeAttemptDetails|null $attempt_details Provider records of the attempt; present with
 * `include_attempt_details`.
 */
final class Charge extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_id' => '?string',
        'payment_method_id' => '?string',
        'customer_id' => '?string',
        'account_id' => '?string',
        'product_id' => '?string',
        'price_id' => '?string',
        'status' => 'string',
        'amount' => 'int',
        'authorized_amount' => 'int',
        'captured_amount' => 'int',
        'refunded_amount' => 'int',
        'currency' => 'string',
        'installments' => 'int',
        'security' => 'mixed',
        'transaction' => 'mixed',
        'exchanges' => 'list<mixed>',
        'details' => 'mixed',
        'performance' => '?ChargePerformance',
        'metadata' => 'map',
        'routing_plan_id' => '?string',
        'routing_origin' => '?string',
        'attempt_no' => '?int',
        'previous_charge_id' => '?string',
        'attempt_reason' => '?string',
        'decline_class' => '?string',
        'provider_identifier' => 'string',
        'payment_provider_config_id' => 'string',
        'method_key' => 'string',
        'operation' => 'string',
        'capture_mode' => 'string',
        'customer_action' => 'string',
        'definition_hash' => 'string',
        'execution' => 'mixed',
        'quote' => '?CryptoQuote',
        'created_at' => 'string',
        'updated_at' => 'string',
        'completed_at' => '?string',
        'superseded_at' => '?string',
        'attempt' => '?ChargeAttempt',
        'attempt_details' => '?ChargeAttemptDetails',
    ];

    protected const REQUIRED = ['id', 'status', 'amount', 'authorized_amount', 'captured_amount', 'refunded_amount', 'currency', 'installments', 'provider_identifier', 'payment_provider_config_id', 'method_key', 'operation', 'capture_mode', 'customer_action', 'definition_hash', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'exchanges' => [],
        'metadata' => [],
    ];
}
