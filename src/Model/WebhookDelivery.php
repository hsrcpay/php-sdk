<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One event sent to one webhook, with its retries.
 *
 * @property-read string $id Delivery id.
 * @property-read string $webhook_id Webhook the event was sent to.
 * @property-read string|null $event_id The event id, the same as `id` in the delivered body.
 * @property-read string $event_type Event type, for example `payment.succeeded`.
 * @property-read string $status State of the delivery. See `\Hsrcpay\Enum\WebhookDeliveryStatus`.
 * @property-read int $attempts Number of attempts made so far.
 * @property-read string|null $next_retry_at When the next attempt is due, ISO 8601. null when no retry is
 * scheduled.
 * @property-read string $created_at When the delivery was created, ISO 8601.
 * @property-read string $updated_at When the delivery last changed, ISO 8601.
 * @property-read list<WebhookDeliveryAttempt>|null $delivery_attempts The attempts, newest first. Present on
 * `retrieve`.
 * @property-read Webhook|null $webhook The webhook of the delivery. Present on `retrieve`.
 */
final class WebhookDelivery extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'webhook_id' => 'string',
        'event_id' => '?string',
        'event_type' => 'string',
        'status' => 'string',
        'attempts' => 'int',
        'next_retry_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
        'delivery_attempts' => '?list<WebhookDeliveryAttempt>',
        'webhook' => '?Webhook',
    ];

    protected const REQUIRED = ['id', 'webhook_id', 'event_type', 'status', 'attempts', 'created_at', 'updated_at'];
}
