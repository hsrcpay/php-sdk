<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A version of a routing policy.
 *
 * @property-read string $id Policy id.
 * @property-read int $version Policy version.
 */
final class RoutingPolicyVersion extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'version' => 'int',
    ];

    protected const REQUIRED = ['id', 'version'];
}
