<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A plan, quantity or item change of a subscription.
 *
 * @property-read string $id Change id.
 * @property-read string $subscription_id The changed subscription.
 * @property-read string $change_type What the change does. See `\Hsrcpay\Enum\SubscriptionChangeType`.
 * @property-read string|null $old_item_id The item replaced, removed or re-quantified.
 * @property-read string|null $old_price_id Price before the change.
 * @property-read string|null $new_price_id Price after the change.
 * @property-read int|null $old_quantity Quantity before the change.
 * @property-read int|null $new_quantity Quantity after the change.
 * @property-read string $effective_at When the change takes or took effect, ISO 8601.
 * @property-read string|null $expires_at When a change waiting for its proration invoice ends unpaid, ISO 8601.
 * @property-read string $proration_behavior How the change is prorated. See `\Hsrcpay\Enum\ProrationBehavior`.
 * @property-read int $proration_amount Prorated amount in minor units; negative for a credit.
 * @property-read string $payment_behavior What the change does before its proration invoice is paid. See
 * `\Hsrcpay\Enum\SubscriptionChangePaymentBehavior`.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string|null $invoice_id The proration invoice of the change.
 * @property-read string $status Status of the change. See `\Hsrcpay\Enum\SubscriptionChangeStatus`.
 * @property-read string|null $canceled_at When the change was canceled, ISO 8601.
 * @property-read string|null $canceled_reason Why the change was canceled.
 * @property-read string|null $superseded_by_id The change that replaced this one.
 * @property-read string $created_at When the change was created, ISO 8601.
 * @property-read string $updated_at When the change last changed, ISO 8601.
 */
final class SubscriptionChange extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'subscription_id' => 'string',
        'change_type' => 'string',
        'old_item_id' => '?string',
        'old_price_id' => '?string',
        'new_price_id' => '?string',
        'old_quantity' => '?int',
        'new_quantity' => '?int',
        'effective_at' => 'string',
        'expires_at' => '?string',
        'proration_behavior' => 'string',
        'proration_amount' => 'int',
        'payment_behavior' => 'string',
        'currency' => 'string',
        'invoice_id' => '?string',
        'status' => 'string',
        'canceled_at' => '?string',
        'canceled_reason' => '?string',
        'superseded_by_id' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'subscription_id', 'change_type', 'effective_at', 'proration_behavior', 'payment_behavior', 'currency', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'proration_amount' => 0,
    ];
}
