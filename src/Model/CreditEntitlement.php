<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Value of a `credit` feature.
 *
 * @property-read string $amount Credits granted, as a decimal string.
 * @property-read string $grant Once or every period. See `\Hsrcpay\Enum\CreditGrant`.
 * @property-read string|null $period Period of a `per_period` grant. See `\Hsrcpay\Enum\EntitlementPeriod`.
 * @property-read CreditRollover|null $rollover Whether unused credits carry over.
 * @property-read int|null $expires_after_days Days after which granted credits expire.
 * @property-read bool|null $per_unit Whether the amount is multiplied by the quantity bought.
 */
final class CreditEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'amount' => 'string',
        'grant' => 'string',
        'period' => '?string',
        'rollover' => '?CreditRollover',
        'expires_after_days' => '?int',
        'per_unit' => '?bool',
    ];

    protected const REQUIRED = ['amount', 'grant'];
}
