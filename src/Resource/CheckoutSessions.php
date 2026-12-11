<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\CheckoutSession;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Checkout sessions managed with a secret key.
 *
 * @phpstan-import-type CreateCheckoutSessionParams from \Hsrcpay\Params
 * @phpstan-import-type ListCheckoutSessionsParams from \Hsrcpay\Params
 * @phpstan-import-type UpdateCheckoutSessionParams from \Hsrcpay\Params
 * @phpstan-import-type SearchCheckoutSessionsParams from \Hsrcpay\Params
 */
final class CheckoutSessions extends AbstractResource
{
    /**
     * `account_id` is a query parameter; omit it with an API key. The result carries the `token` of the payer URL.
     *
     * @param CreateCheckoutSessionParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): CheckoutSession
    {
        [$query, $body] = $this->split($this->params($params, 'CreateCheckoutSession', 'checkoutSessions.create params'));

        return $this->object($this->request('POST', '/v1/checkout-sessions', $query, $options, true, $body), CheckoutSession::class);
    }

    public function retrieve(string $sessionId, ?RequestOptions $options = null): CheckoutSession
    {
        $path = '/v1/checkout-sessions/'.$this->id($sessionId, 'sessionId');

        return $this->object($this->request('GET', $path, [], $options), CheckoutSession::class);
    }

    /**
     * @param ListCheckoutSessionsParams $params
     *
     * @return Page<CheckoutSession>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListCheckoutSessions', 'checkoutSessions.list params'));

        return $this->paginate('/v1/checkout-sessions', $query, CheckoutSession::class, $options);
    }

    /**
     * Patches status and metadata before the payment is confirmed.
     *
     * @param UpdateCheckoutSessionParams $params
     */
    public function update(string $sessionId, array $params, ?RequestOptions $options = null): CheckoutSession
    {
        $path = '/v1/checkout-sessions/'.$this->id($sessionId, 'sessionId');
        $body = $this->params($params, 'UpdateCheckoutSession', 'checkoutSessions.update params');

        return $this->object($this->request('PUT', $path, [], $options, true, $body), CheckoutSession::class);
    }

    /** Immediately expires a pending session. */
    public function expire(string $sessionId, ?RequestOptions $options = null): CheckoutSession
    {
        $path = '/v1/checkout-sessions/'.$this->id($sessionId, 'sessionId').'/expire';

        return $this->object($this->request('POST', $path, [], $options), CheckoutSession::class);
    }

    /**
     * `q` and `account_id` are both required: the search is scoped to one account and returns a plain list.
     *
     * @param SearchCheckoutSessionsParams $params
     *
     * @return list<CheckoutSession>
     */
    public function search(array $params, ?RequestOptions $options = null): array
    {
        $query = $this->toQuery($this->params($params, 'SearchCheckoutSessions', 'checkoutSessions.search params'));

        return $this->listOf($this->request('GET', '/v1/checkout-sessions/search', $query, $options), CheckoutSession::class);
    }
}
