<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The answer of an entitlement check.
 *
 * @property-read bool $allowed Whether the customer may use the feature now.
 * @property-read string|null $code Why the check was denied. Absent when allowed. See
 * `\Hsrcpay\Enum\EntitlementCheckCode`.
 * @property-read mixed $effective The effective entitlement value.
 * @property-read mixed $usage The usage the check was decided on.
 * @property-read string|null $warning A warning on a passing check. See `\Hsrcpay\Enum\EntitlementWarning`.
 */
final class EntitlementCheck extends HsrcpayObject
{
    protected const SCHEMA = [
        'allowed' => 'bool',
        'code' => '?string',
        'effective' => 'mixed',
        'usage' => 'mixed',
        'warning' => '?string',
    ];

    protected const REQUIRED = ['allowed'];
}
