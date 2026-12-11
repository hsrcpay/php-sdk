<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Http\HttpClient;
use Hsrcpay\Model\Webhook;
use Hsrcpay\Model\WebhookSecret;
use Hsrcpay\RequestOptions;

/**
 * Webhook endpoints of an account. To check an incoming delivery use `\Hsrcpay\Webhook\WebhookSignature`.
 *
 * @phpstan-import-type ListWebhooksParams from \Hsrcpay\Params
 * @phpstan-import-type CreateWebhookParams from \Hsrcpay\Params
 */
final class Webhooks extends AbstractResource
{
    /** Keys `update()` accepts. */
    private const UPDATE_KEYS = ['endpoint', 'enabled_events', 'secret'];

    public readonly WebhookDeliveries $deliveries;

    public function __construct(HttpClient $http)
    {
        parent::__construct($http);
        $this->deliveries = new WebhookDeliveries($http);
    }

    /**
     * `account_id` is a query parameter; omit it with an API key.
     *
     * @param ListWebhooksParams $params
     *
     * @return list<Webhook>
     */
    public function list(array $params = [], ?RequestOptions $options = null): array
    {
        $query = $this->toQuery($this->params($params, 'ListWebhooks', 'webhooks.list params'));

        return $this->listOf($this->request('GET', '/v1/webhooks', $query, $options), Webhook::class);
    }

    /**
     * The server generates the signing secret. The reply shows it masked: read it with `secret()`.
     *
     * @param CreateWebhookParams $params
     */
    public function create(array $params, ?RequestOptions $options = null): Webhook
    {
        [$query, $body] = $this->split($this->params($params, 'CreateWebhook', 'webhooks.create params'));

        return $this->object($this->request('POST', '/v1/webhooks', $query, $options, true, $body), Webhook::class);
    }

    public function retrieve(string $webhookId, ?RequestOptions $options = null): Webhook
    {
        return $this->object($this->request('GET', $this->path($webhookId), [], $options), Webhook::class);
    }

    /**
     * Changing `endpoint` or `secret` takes effect for the next delivery.
     *
     * @param array{endpoint?: string, enabled_events?: list<string>, secret?: string} $params
     */
    public function update(string $webhookId, array $params, ?RequestOptions $options = null): Webhook
    {
        $body = $this->params($params, '', 'webhooks.update params');
        $unknown = array_diff(array_keys($body), self::UPDATE_KEYS);
        if ([] !== $unknown) {
            throw new \Hsrcpay\Exception\ValidationException('webhooks.update params', array_values(array_map(static fn (string $key): string => "{$key}: unknown parameter", $unknown)));
        }

        return $this->object($this->request('PUT', $this->path($webhookId), [], $options, true, $body), Webhook::class);
    }

    /** Soft delete. Pending deliveries may be cancelled. */
    public function delete(string $webhookId, ?RequestOptions $options = null): void
    {
        $this->sendVoid($this->request('DELETE', $this->path($webhookId), [], $options));
    }

    /** Returns the raw signing secret. Store it; do not log it. */
    public function secret(string $webhookId, ?RequestOptions $options = null): WebhookSecret
    {
        return $this->object($this->request('GET', $this->path($webhookId).'/secret', [], $options), WebhookSecret::class);
    }

    private function path(string $webhookId): string
    {
        return '/v1/webhooks/'.$this->id($webhookId, 'webhookId');
    }
}
