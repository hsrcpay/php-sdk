<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One cursor page of the activity feed.
 *
 * @property-read list<AccountActivityEvent> $entries The events, newest first.
 * @property-read string|null $next_cursor Pass as `starting_after` to read on. null means there are no more events.
 */
final class AccountActivityPage extends HsrcpayObject
{
    protected const SCHEMA = [
        'entries' => 'list<AccountActivityEvent>',
        'next_cursor' => '?string',
    ];

    protected const DEFAULTS = [
        'entries' => [],
    ];
}
