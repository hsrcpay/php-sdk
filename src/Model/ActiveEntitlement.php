<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The effective value of one feature for a customer.
 *
 * @property-read Feature $feature The feature, as the features API returns it.
 * @property-read mixed $effective The effective entitlement value.
 * @property-read list<EntitlementSource> $sources The sources the value was resolved from.
 */
final class ActiveEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'feature' => 'Feature',
        'effective' => 'mixed',
        'sources' => 'list<EntitlementSource>',
    ];

    protected const REQUIRED = ['feature', 'effective'];

    protected const DEFAULTS = [
        'sources' => [],
    ];
}
