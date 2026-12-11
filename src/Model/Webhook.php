<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A webhook endpoint of an account.
 *
 * @property-read string $id Webhook id.
 * @property-read string $account_id Account the webhook belongs to.
 * @property-read string $endpoint HTTPS URL that receives the signed deliveries.
 * @property-read list<string> $enabled_events Event types delivered to the endpoint.
 * @property-read string $secret The signing secret, masked: only its first and last few characters are shown. Read
 * the raw value with `webhooks().secret(..)`.
 * @property-read string $created_at When the webhook was created, ISO 8601.
 * @property-read string $updated_at When the webhook last changed, ISO 8601.
 */
final class Webhook extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'endpoint' => 'string',
        'enabled_events' => 'list<string>',
        'secret' => 'string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'endpoint', 'secret', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'enabled_events' => [],
    ];
}
