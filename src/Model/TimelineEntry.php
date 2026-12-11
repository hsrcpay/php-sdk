<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One event in the timeline of a payment.
 *
 * @property-read string $id Entry id, usable as the `starting_after` cursor.
 * @property-read string $type Stable event type, for example `fallback.non_secure_started`.
 * @property-read string|null $reason_code Stable reason code.
 * @property-read string $severity Severity of the entry. See `\Hsrcpay\Enum\TimelineSeverity`.
 * @property-read string $actor Who caused the entry. See `\Hsrcpay\Enum\TimelineActor`.
 * @property-read array<string, mixed> $params Values for the message.
 * @property-read string $occurred_at When it happened, ISO 8601.
 * @property-read TimelineRefs $refs Records the entry is about.
 * @property-read TimelineText $default_text Ready-to-show English text.
 */
final class TimelineEntry extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'type' => 'string',
        'reason_code' => '?string',
        'severity' => 'string',
        'actor' => 'string',
        'params' => 'map',
        'occurred_at' => 'string',
        'refs' => 'TimelineRefs',
        'default_text' => 'TimelineText',
    ];

    protected const REQUIRED = ['id', 'type', 'severity', 'actor', 'occurred_at', 'refs', 'default_text'];

    protected const DEFAULTS = [
        'params' => [],
    ];
}
