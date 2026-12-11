<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Trial behavior.
 *
 * @property-read string $end_without_payment_method What happens when a trial ends without a saved payment method.
 * See `\Hsrcpay\Enum\TrialEndAction`.
 * @property-read int $reminder_days_before Days before the trial end to notify the customer; 0 disables the
 * reminder.
 */
final class TrialSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'end_without_payment_method' => 'string',
        'reminder_days_before' => 'int',
    ];

    protected const REQUIRED = ['end_without_payment_method', 'reminder_days_before'];
}
