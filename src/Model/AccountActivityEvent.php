<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One event of the activity feed.
 *
 * @property-read string $id Event id.
 * @property-read string $occurred_at When it happened, ISO 8601.
 * @property-read string $action Action name, for example `payment_link.create`.
 * @property-read string $category Category of the event. See `\Hsrcpay\Enum\ActivityCategory`.
 * @property-read string $outcome Outcome of the action. See `\Hsrcpay\Enum\ActivityOutcome`.
 * @property-read string $severity Severity of the event. See `\Hsrcpay\Enum\ActivitySeverity`.
 * @property-read string $description What happened, in plain words.
 * @property-read ActivityActor|null $actor Who did it.
 * @property-read ActivityResource|null $resource The resource acted on.
 * @property-read ActivityTarget|null $target A second resource the action pointed at.
 * @property-read string|null $permission Permission the action needed.
 * @property-read string|null $reason Why the action was refused or taken.
 * @property-read list<ActivityChange>|null $changes Field changes of the action.
 * @property-read string|null $request_id Request that caused the event.
 */
final class AccountActivityEvent extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'occurred_at' => 'string',
        'action' => 'string',
        'category' => 'string',
        'outcome' => 'string',
        'severity' => 'string',
        'description' => 'string',
        'actor' => '?ActivityActor',
        'resource' => '?ActivityResource',
        'target' => '?ActivityTarget',
        'permission' => '?string',
        'reason' => '?string',
        'changes' => '?list<ActivityChange>',
        'request_id' => '?string',
    ];

    protected const REQUIRED = ['id', 'occurred_at', 'action', 'category', 'outcome', 'severity', 'description'];
}
