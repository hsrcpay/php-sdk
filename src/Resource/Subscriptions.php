<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Subscription;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Recurring billing of a customer.
 *
 * @phpstan-import-type CreateSubscriptionParams from \Hsrcpay\Params
 * @phpstan-import-type ListSubscriptionsParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateSubscriptionParams from \Hsrcpay\Params
 * @phpstan-import-type CancelSubscriptionParams from \Hsrcpay\Params
 */
final class Subscriptions extends AbstractResource
{
    /** Plan, quantity and item changes. */
    public readonly SubscriptionChanges $changes;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->changes = new SubscriptionChanges($http);
    }

    /**
     * `account_id` is sent as a query parameter; omit it with an API key.
     *
     * @param CreateSubscriptionParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Subscription
    {
        [$query, $body] = $this->split($this->params($params, 'CreateSubscription', 'subscriptions.create params'));

        return $this->object($this->request('POST', '/v1/subscriptions', $query, $options, true, $body), Subscription::class);
    }

    /**
     * @param ListSubscriptionsParams $params
     *
     * @return Page<Subscription>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListSubscriptions', 'subscriptions.list params'));

        return $this->paginate('/v1/subscriptions', $query, Subscription::class, $options);
    }

    /** The subscription id identifies the account; there is no `account_id` parameter. */
    public function retrieve(string $subscriptionId, ?RequestOptions $options = null): Subscription
    {
        return $this->object($this->request('GET', $this->path($subscriptionId), [], $options), Subscription::class);
    }

    /**
     * Updates the payment method, metadata, collection behavior or days until due.
     *
     * @param UpdateSubscriptionParams $params
     */
    public function update(string $subscriptionId, array $params, ?RequestOptions $options = null): Subscription
    {
        $subscription = $this->params($params, 'UpdateSubscription', 'subscriptions.update params');
        $body = ['subscription' => [] === $subscription ? new \stdClass() : $subscription];

        return $this->object($this->request('PATCH', $this->path($subscriptionId), [], $options, true, $body), Subscription::class);
    }

    /**
     * Cancels immediately (default) or at the end of the current period. Automatic collection stops; open invoices
     * stay open and payable until they are paid or voided with `invoices->void()`. An immediate cancel also bills a
     * closing invoice for the final partial period and, with `prorate`, credits the unused part of the paid period
     * when no invoice was open. `prorate` with `cancel_at_period_end` is rejected.
     *
     * @param CancelSubscriptionParams $params
     */
    public function cancel(string $subscriptionId, array $params = [], ?RequestOptions $options = null): Subscription
    {
        $cancel = $this->params($params, 'CancelSubscription', 'subscriptions.cancel params');
        $body = ['cancel' => [] === $cancel ? new \stdClass() : $cancel];

        return $this->object($this->request('POST', $this->path($subscriptionId).'/cancel', [], $options, true, $body), Subscription::class);
    }

    /** Clears `cancel_at_period_end` on a subscription scheduled to cancel. */
    public function resume(string $subscriptionId, ?RequestOptions $options = null): Subscription
    {
        return $this->object($this->request('POST', $this->path($subscriptionId).'/resume', [], $options), Subscription::class);
    }

    private function path(string $subscriptionId): string
    {
        return '/v1/subscriptions/'.$this->id($subscriptionId, 'subscriptionId');
    }
}
