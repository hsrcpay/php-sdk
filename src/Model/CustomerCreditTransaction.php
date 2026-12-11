<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One movement of a customer's credit balance.
 *
 * @property-read string $id Transaction id.
 * @property-read string $customer_id Customer the transaction belongs to.
 * @property-read string $credit_balance_id Balance the transaction moved.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read int|string $amount Amount in minor units: positive for `ISSUE`, negative for `APPLY`, either sign for
 * `ADJUST`. The API sends it as an integer string.
 * @property-read string $type What the transaction did. See `\Hsrcpay\Enum\CustomerCreditTransactionType`.
 * @property-read string|null $reason Why the credit was issued or adjusted. See
 * `\Hsrcpay\Enum\CustomerCreditReason`.
 * @property-read string|null $subscription_change_id Subscription change the credit came from.
 * @property-read string|null $invoice_id Invoice the credit was applied to.
 * @property-read string|null $invoice_line_item_id Invoice line that carries the applied credit.
 * @property-read array<string, mixed> $metadata Your key-value data.
 * @property-read string $created_at When the transaction was made, ISO 8601.
 */
final class CustomerCreditTransaction extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'customer_id' => 'string',
        'credit_balance_id' => 'string',
        'currency' => 'string',
        'amount' => 'intstr',
        'type' => 'string',
        'reason' => '?string',
        'subscription_change_id' => '?string',
        'invoice_id' => '?string',
        'invoice_line_item_id' => '?string',
        'metadata' => 'map',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'customer_id', 'credit_balance_id', 'currency', 'amount', 'type', 'created_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
