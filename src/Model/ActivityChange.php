<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One field change of an action.
 *
 * @property-read string $path Path of the field, for example `metadata.order_id`.
 * @property-read mixed $before Value before.
 * @property-read mixed $after Value after.
 */
final class ActivityChange extends HsrcpayObject
{
    protected const SCHEMA = [
        'path' => 'string',
        'before' => 'mixed',
        'after' => 'mixed',
    ];

    protected const REQUIRED = ['path'];
}
