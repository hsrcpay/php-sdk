<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The account and the resource an event is about.
 *
 * @property-read string $accountId Account the event belongs to.
 * @property-read string $subjectId Id of the resource, for example a payment id.
 * @property-read string $subjectType Type of the resource, for example `payment`.
 */
final class WebhookEventMetadata extends HsrcpayObject
{
    protected const SCHEMA = [
        'accountId' => 'string',
        'subjectId' => 'string',
        'subjectType' => 'string',
    ];

    protected const REQUIRED = ['accountId', 'subjectId', 'subjectType'];
}
