<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Retries after a failed payment.
 *
 * @property-read list<int> $retry_schedule_days Days to wait before each retry; the length is the retry count.
 * @property-read string $end_action What happens when every retry failed. See `\Hsrcpay\Enum\DunningEndAction`.
 * @property-read bool $retry_hard_declines Whether hard declines (lost, stolen, closed card) are retried with the
 * same card.
 * @property-read bool $continue_renewals_while_past_due Whether renewal invoices are still created while a
 * subscription is past due.
 */
final class DunningSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'retry_schedule_days' => 'list<int>',
        'end_action' => 'string',
        'retry_hard_declines' => 'bool',
        'continue_renewals_while_past_due' => 'bool',
    ];

    protected const REQUIRED = ['end_action'];

    protected const DEFAULTS = [
        'retry_schedule_days' => [],
        'retry_hard_declines' => false,
        'continue_renewals_while_past_due' => false,
    ];
}
