<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * How invoices are collected unless a subscription or invoice overrides it.
 *
 * @property-read string $default_behavior Default collection behavior. See `\Hsrcpay\Enum\CollectionBehavior`.
 * @property-read int $days_until_due Due date of emailed invoices, in days after finalization.
 */
final class CollectionSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'default_behavior' => 'string',
        'days_until_due' => 'int',
    ];

    protected const REQUIRED = ['default_behavior', 'days_until_due'];
}
