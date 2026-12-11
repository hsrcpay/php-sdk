<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The payload of an event.
 *
 * @property-read mixed $object The resource as it was when the event happened. Its `object` field names the type
 * (`payment`, `charge`, `checkout_session`, `refund`, `payment_method`). Amounts in it are decimal strings of minor
 * units.
 */
final class WebhookEventData extends HsrcpayObject
{
    protected const SCHEMA = [
        'object' => 'mixed',
    ];

    protected const REQUIRED = ['object'];
}
