<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A customer billed for one or more recurring prices.
 *
 * @property-read string $id Subscription id.
 * @property-read string $account_id Account the subscription belongs to.
 * @property-read string $customer_id The billed customer.
 * @property-read string|null $payment_method_id Payment method charged for renewals.
 * @property-read string $currency Currency of every item. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $status Status of the subscription. See `\Hsrcpay\Enum\SubscriptionStatus`.
 * @property-read string $start_date When the subscription started, ISO 8601.
 * @property-read string|null $end_date When the subscription ended, ISO 8601.
 * @property-read string|null $trial_start_at Start of the trial, ISO 8601.
 * @property-read string|null $trial_end_at End of the trial, ISO 8601.
 * @property-read string|null $billing_cycle_anchor Renewals are aligned to this instant, ISO 8601.
 * @property-read string|null $collection_behavior How invoices are collected; null uses the account's billing
 * settings. See `\Hsrcpay\Enum\CollectionBehavior`.
 * @property-read int|null $days_until_due Days until an emailed invoice is due; null uses the account's billing
 * settings.
 * @property-read string|null $trial_will_end_notified_at When the customer was told that the trial ends, ISO 8601.
 * @property-read string|null $renewal_reminder_sent_for The renewal the last reminder was sent for, ISO 8601.
 * @property-read bool $cancel_at_period_end Whether the subscription ends at the end of the current period.
 * @property-read string|null $canceled_at When the subscription was canceled, ISO 8601.
 * @property-read string|null $canceled_reason Why the subscription was canceled.
 * @property-read array<string, mixed> $metadata Metadata of the subscription.
 * @property-read string $created_at When the subscription was created, ISO 8601.
 * @property-read string $updated_at When the subscription last changed, ISO 8601.
 * @property-read list<SubscriptionItem> $items Items of the subscription, including replaced and canceled ones.
 * @property-read SubscriptionDunningState|null $dunning_state Retry state after a failed payment.
 */
final class Subscription extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'customer_id' => 'string',
        'payment_method_id' => '?string',
        'currency' => 'string',
        'status' => 'string',
        'start_date' => 'string',
        'end_date' => '?string',
        'trial_start_at' => '?string',
        'trial_end_at' => '?string',
        'billing_cycle_anchor' => '?string',
        'collection_behavior' => '?string',
        'days_until_due' => '?int',
        'trial_will_end_notified_at' => '?string',
        'renewal_reminder_sent_for' => '?string',
        'cancel_at_period_end' => 'bool',
        'canceled_at' => '?string',
        'canceled_reason' => '?string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
        'items' => 'list<SubscriptionItem>',
        'dunning_state' => '?SubscriptionDunningState',
    ];

    protected const REQUIRED = ['id', 'account_id', 'customer_id', 'currency', 'status', 'start_date', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'cancel_at_period_end' => false,
        'metadata' => [],
        'items' => [],
    ];
}
