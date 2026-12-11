<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\SubscriptionChange;
use Hsrcpay\Model\SubscriptionChangePreview;
use Hsrcpay\RequestOptions;

/**
 * Plan, quantity and item changes of one subscription. No `account_id`: the subscription id identifies the account.
 *
 * @phpstan-import-type ChangeSubscriptionParams from \Hsrcpay\Params
 * @phpstan-import-type CancelSubscriptionChangeParams from \Hsrcpay\Params
 */
final class SubscriptionChanges extends AbstractResource
{
    /**
     * Applied, scheduled and canceled changes. The reply is a plain list, not a page.
     *
     * @return list<SubscriptionChange>
     */
    public function list(string $subscriptionId, ?RequestOptions $options = null): array
    {
        return $this->listOf($this->request('GET', $this->path($subscriptionId), [], $options), SubscriptionChange::class);
    }

    /**
     * Upgrades, downgrades, changes a quantity, or adds or removes an item. An immediate change is prorated right
     * away. When it owes an amount it is invoiced first: with `payment_behavior: "pending_if_incomplete"` (the
     * default) it stays `pending_payment` until that invoice is paid and ends `expired` or `payment_failed` when it
     * is not; with `allow_incomplete` it applies at once. A `period_end` change applies before the next renewal.
     *
     * @param ChangeSubscriptionParams $params
     */
    public function schedule(string $subscriptionId, array $params, ?RequestOptions $options = null): SubscriptionChange
    {
        $body = $this->params($params, 'ChangeSubscription', 'subscriptions.changes.schedule params');

        return $this->object($this->request('POST', $this->path($subscriptionId), [], $options, true, $body), SubscriptionChange::class);
    }

    /**
     * Shows what a change would charge or credit now, without applying it.
     *
     * @param ChangeSubscriptionParams $params
     */
    public function preview(string $subscriptionId, array $params, ?RequestOptions $options = null): SubscriptionChangePreview
    {
        $body = $this->params($params, 'ChangeSubscription', 'subscriptions.changes.preview params');

        return $this->object($this->request('POST', $this->path($subscriptionId).'/preview', [], $options, true, $body), SubscriptionChangePreview::class);
    }

    /**
     * Cancels a pending change: one scheduled for the end of the period, or an immediate one waiting in
     * `pending_payment` for its proration invoice. That invoice is voided, or credited back when it was paid
     * meanwhile. When the invoice is already paid the change is applied instead and the call answers 409. A change
     * that is already `canceled` is returned as is; other statuses answer 409.
     *
     * @param CancelSubscriptionChangeParams $params
     */
    public function cancel(string $subscriptionId, string $changeId, array $params = [], ?RequestOptions $options = null): SubscriptionChange
    {
        $path = $this->path($subscriptionId).'/'.$this->id($changeId, 'changeId').'/cancel';
        $body = $this->params($params, 'CancelSubscriptionChange', 'subscriptions.changes.cancel params');

        return $this->object($this->request('POST', $path, [], $options, true, $body), SubscriptionChange::class);
    }

    private function path(string $subscriptionId): string
    {
        return '/v1/subscriptions/'.$this->id($subscriptionId, 'subscriptionId').'/changes';
    }
}
