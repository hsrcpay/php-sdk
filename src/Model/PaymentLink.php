<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A reusable link to the hosted checkout. Amounts are in minor units.
 *
 * @property-read string $id Payment link id.
 * @property-read string $account_id Owning account.
 * @property-read string $name Name.
 * @property-read string $status Lifecycle of the link. See `\Hsrcpay\Enum\PaymentLinkStatus`.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $amount_mode Where the amount comes from. See `\Hsrcpay\Enum\AmountMode`.
 * @property-read int|null $fixed_amount Amount of a `FIXED` link.
 * @property-read int|null $customer_input_min Lowest amount the payer may enter.
 * @property-read int|null $customer_input_max Highest amount the payer may enter.
 * @property-read int|null $customer_input_preset Amount suggested to the payer.
 * @property-read string $collect_address Which addresses are asked for. See `\Hsrcpay\Enum\CollectAddress`.
 * @property-read bool $collect_phone Whether the payer's phone is asked for.
 * @property-read string $after_completion_type What the payer sees after paying. See
 * `\Hsrcpay\Enum\AfterCompletionType`.
 * @property-read string|null $after_completion_url Redirect target for `REDIRECT`.
 * @property-read string|null $after_completion_message Message for `MESSAGE`.
 * @property-read string|null $expires_at Until when the link can be opened, ISO 8601.
 * @property-read array<string, mixed> $metadata Free-form metadata.
 * @property-read string $created_at When the link was created, ISO 8601.
 * @property-read string $updated_at When the link last changed, ISO 8601.
 * @property-read list<PaymentLinkLineItem>|null $line_items Line items, where the API loads them.
 * @property-read list<PaymentLinkCustomField>|null $custom_fields Custom fields, where the API loads them.
 */
final class PaymentLink extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'name' => 'string',
        'status' => 'string',
        'currency' => 'string',
        'amount_mode' => 'string',
        'fixed_amount' => '?int',
        'customer_input_min' => '?int',
        'customer_input_max' => '?int',
        'customer_input_preset' => '?int',
        'collect_address' => 'string',
        'collect_phone' => 'bool',
        'after_completion_type' => 'string',
        'after_completion_url' => '?string',
        'after_completion_message' => '?string',
        'expires_at' => '?string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
        'line_items' => '?list<PaymentLinkLineItem>',
        'custom_fields' => '?list<PaymentLinkCustomField>',
    ];

    protected const REQUIRED = ['id', 'account_id', 'name', 'status', 'currency', 'amount_mode', 'collect_address', 'collect_phone', 'after_completion_type', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
