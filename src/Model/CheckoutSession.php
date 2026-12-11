<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A hosted checkout session. Amounts are in minor units.
 *
 * @property-read string $id Session id.
 * @property-read string $account_id Owning account.
 * @property-read string|null $payment_link_id The payment link the session was opened from.
 * @property-read string|null $business_logo_url Logo shown on the hosted page.
 * @property-read string|null $business_name Business name shown on the hosted page.
 * @property-read string $status Lifecycle of the session. See `\Hsrcpay\Enum\CheckoutSessionStatus`.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $token Public token of the hosted checkout; the payer's page uses it with a publishable
 * key.
 * @property-read string $amount_mode Where the amount comes from. See `\Hsrcpay\Enum\AmountMode`.
 * @property-read int|null $fixed_amount Amount of a `FIXED` session.
 * @property-read int|null $customer_input_min Lowest amount the payer may enter.
 * @property-read int|null $customer_input_max Highest amount the payer may enter.
 * @property-read int|null $customer_input_preset Amount suggested to the payer.
 * @property-read int|null $customer_entered_amount Amount the payer entered.
 * @property-read int|null $final_amount Amount to be paid.
 * @property-read string $collect_address Which addresses are asked for. See `\Hsrcpay\Enum\CollectAddress`.
 * @property-read bool $collect_name Whether the payer's name is asked for.
 * @property-read bool $collect_phone Whether the payer's phone is asked for.
 * @property-read string $after_completion_type What the payer sees after paying. See
 * `\Hsrcpay\Enum\AfterCompletionType`.
 * @property-read string|null $after_completion_url Redirect target for `REDIRECT`.
 * @property-read string|null $after_completion_message Message for `MESSAGE`.
 * @property-read list<CustomFieldSnapshot>|null $custom_fields_schema Custom fields the hosted page asks for.
 * @property-read array<string, mixed>|null $custom_fields_values Values the payer entered, by field key (texts,
 * numbers or booleans).
 * @property-read string|null $payer_name Payer name.
 * @property-read string|null $payer_email Payer email.
 * @property-read string|null $payer_phone Payer phone.
 * @property-read string|null $payer_ip_address Payer IP address.
 * @property-read string|null $payer_user_agent Payer browser user agent.
 * @property-read string|null $payer_locale Payer locale.
 * @property-read array<string, mixed>|null $billing_address Billing address the payer gave.
 * @property-read array<string, mixed>|null $shipping_address Shipping address the payer gave.
 * @property-read string|null $customer_id The customer of the session.
 * @property-read string|null $payment_id The payment created by `prepare`.
 * @property-read string|null $expires_at When the session expires, ISO 8601.
 * @property-read string|null $completed_at When the session completed, ISO 8601.
 * @property-read string|null $cancelled_at When the session was cancelled, ISO 8601.
 * @property-read string $created_at When the session was created, ISO 8601.
 * @property-read string $updated_at When the session last changed, ISO 8601.
 * @property-read array<string, mixed> $metadata Free-form metadata.
 * @property-read list<CheckoutSessionLineItem>|null $line_items Line items, where the API loads them.
 * @property-read bool|null $sandbox_mode Whether the session lives in the sandbox.
 * @property-read list<string>|null $payment_method_types Hosted checkout reads only: method kinds the account can
 * take for this session, in the order card, wallet, bank_debit, bank_transfer, crypto. Absent when the lookup
 * failed.
 * @property-read list<AvailableMethod>|null $payment_methods Hosted checkout reads only: the payment methods
 * available, each once.
 * @property-read CheckoutSessionPayment|null $payment Hosted checkout reads only: the current payment of the
 * session; null before `prepare`.
 * @property-read string|null $checkout_url `create` only: the hosted checkout page to send the payer to. Null when the
 * account has no active publishable key.
 */
final class CheckoutSession extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'payment_link_id' => '?string',
        'business_logo_url' => '?string',
        'business_name' => '?string',
        'status' => 'string',
        'currency' => 'string',
        'token' => 'string',
        'amount_mode' => 'string',
        'fixed_amount' => '?int',
        'customer_input_min' => '?int',
        'customer_input_max' => '?int',
        'customer_input_preset' => '?int',
        'customer_entered_amount' => '?int',
        'final_amount' => '?int',
        'collect_address' => 'string',
        'collect_name' => 'bool',
        'collect_phone' => 'bool',
        'after_completion_type' => 'string',
        'after_completion_url' => '?string',
        'after_completion_message' => '?string',
        'custom_fields_schema' => '?list<CustomFieldSnapshot>',
        'custom_fields_values' => '?map',
        'payer_name' => '?string',
        'payer_email' => '?string',
        'payer_phone' => '?string',
        'payer_ip_address' => '?string',
        'payer_user_agent' => '?string',
        'payer_locale' => '?string',
        'billing_address' => '?map',
        'shipping_address' => '?map',
        'customer_id' => '?string',
        'payment_id' => '?string',
        'expires_at' => '?string',
        'completed_at' => '?string',
        'cancelled_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
        'metadata' => 'map',
        'line_items' => '?list<CheckoutSessionLineItem>',
        'sandbox_mode' => '?bool',
        'payment_method_types' => '?list<string>',
        'payment_methods' => '?list<AvailableMethod>',
        'payment' => '?CheckoutSessionPayment',
        'checkout_url' => '?string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'status', 'currency', 'token', 'amount_mode', 'collect_address', 'collect_name', 'collect_phone', 'after_completion_type', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
