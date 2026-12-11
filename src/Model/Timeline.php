<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One page of the timeline of a payment.
 *
 * @property-read list<TimelineEntry> $entries Entries, oldest first.
 * @property-read bool $has_more Whether more entries follow; pass the last entry id as `starting_after` to read
 * them.
 */
final class Timeline extends HsrcpayObject
{
    protected const SCHEMA = [
        'entries' => 'list<TimelineEntry>',
        'has_more' => 'bool',
    ];

    protected const REQUIRED = ['entries', 'has_more'];
}
