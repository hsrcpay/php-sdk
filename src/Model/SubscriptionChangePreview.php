<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a change would charge or credit right now.
 *
 * @property-read string $subscription_id The subscription that would change.
 * @property-read string $change_type What the change does. See `\Hsrcpay\Enum\SubscriptionChangeType`.
 * @property-read string $effective_at When the change would take effect, ISO 8601.
 * @property-read string $proration_behavior How the change would be prorated. See
 * `\Hsrcpay\Enum\ProrationBehavior`.
 * @property-read string $currency Currency of the amounts. See `\Hsrcpay\Enum\Currency`.
 * @property-read int $amount_due_now Minor units charged right away on a new invoice.
 * @property-read int $credit_amount Minor units added to the customer's credit balance and used on the next
 * invoices.
 */
final class SubscriptionChangePreview extends HsrcpayObject
{
    protected const SCHEMA = [
        'subscription_id' => 'string',
        'change_type' => 'string',
        'effective_at' => 'string',
        'proration_behavior' => 'string',
        'currency' => 'string',
        'amount_due_now' => 'int',
        'credit_amount' => 'int',
    ];

    protected const REQUIRED = ['subscription_id', 'change_type', 'effective_at', 'proration_behavior', 'currency', 'amount_due_now', 'credit_amount'];
}
