<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The body of a webhook delivery.
 *
 * @property-read string $id Event id. Stable across retries: use it to ignore duplicates.
 * @property-read string $event Event type, for example `payment.succeeded`.
 * @property-read WebhookEventMetadata $metadata The account and the resource the event is about.
 * @property-read string $createdAt When the event happened, ISO 8601.
 * @property-read bool $sandboxMode Whether the event comes from the sandbox.
 * @property-read WebhookEventData $data The resource the event is about.
 */
final class WebhookEvent extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'event' => 'string',
        'metadata' => 'WebhookEventMetadata',
        'createdAt' => 'string',
        'sandboxMode' => 'bool',
        'data' => 'WebhookEventData',
    ];

    protected const REQUIRED = ['id', 'event', 'metadata', 'createdAt', 'data'];

    protected const DEFAULTS = [
        'sandboxMode' => false,
    ];
}
