<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Renewal reminders.
 *
 * @property-read int $reminder_days_before Days before a renewal to notify the customer; 0 disables. Only for
 * periods of three months or more.
 */
final class RenewalSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'reminder_days_before' => 'int',
    ];

    protected const REQUIRED = ['reminder_days_before'];
}
