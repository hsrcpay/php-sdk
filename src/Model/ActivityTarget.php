<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A second resource an action pointed at.
 *
 * @property-read string $type Resource type.
 * @property-read string|null $id Resource id.
 */
final class ActivityTarget extends HsrcpayObject
{
    protected const SCHEMA = [
        'type' => 'string',
        'id' => '?string',
    ];

    protected const REQUIRED = ['type'];
}
