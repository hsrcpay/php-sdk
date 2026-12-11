<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Model\WebhookDelivery;
use Hsrcpay\Page;
use Hsrcpay\RequestOptions;

/**
 * Delivery attempts of the account's webhooks.
 *
 * @phpstan-import-type ListWebhookDeliveriesParams from \Hsrcpay\Params
 */
final class WebhookDeliveries extends AbstractResource
{
    /**
     * Newest first. Each delivery embeds its attempt history only on `retrieve`.
     *
     * @param ListWebhookDeliveriesParams $params
     *
     * @return Page<WebhookDelivery>
     */
    public function list(array $params = [], ?RequestOptions $options = null): Page
    {
        $query = $this->toQuery($this->params($params, 'ListWebhookDeliveries', 'webhooks.deliveries.list params'));

        return $this->paginate('/v1/webhooks/deliveries', $query, WebhookDelivery::class, $options);
    }

    public function retrieve(string $deliveryId, ?RequestOptions $options = null): WebhookDelivery
    {
        $path = '/v1/webhooks/deliveries/'.$this->id($deliveryId, 'deliveryId');

        return $this->object($this->request('GET', $path, [], $options), WebhookDelivery::class);
    }
}
