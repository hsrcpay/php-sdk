<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The raw signing secret of a webhook. Its `Debug` output hides the secret.
 *
 * @property-read string $webhook_id Webhook id.
 * @property-read string $secret The raw signing secret. Pass it to `construct_event` and `verify_signature`.
 */
final class WebhookSecret extends HsrcpayObject
{
    protected const SCHEMA = [
        'webhook_id' => 'string',
        'secret' => 'string',
    ];

    protected const REQUIRED = ['webhook_id', 'secret'];
}
