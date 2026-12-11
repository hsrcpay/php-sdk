<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One source of an active entitlement.
 *
 * @property-read string $type Kind of source. See `\Hsrcpay\Enum\EntitlementSourceType`.
 * @property-read string $id Id of the subscription item or grant.
 * @property-read mixed $value The value this source gives.
 */
final class EntitlementSource extends HsrcpayObject
{
    protected const SCHEMA = [
        'type' => 'string',
        'id' => 'string',
        'value' => 'mixed',
    ];

    protected const REQUIRED = ['type', 'id', 'value'];
}
