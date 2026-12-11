<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The resource of an activity event.
 *
 * @property-read string $type Resource type, for example `payment`.
 * @property-read string|null $id Resource id.
 * @property-read string|null $label Readable label of the resource.
 */
final class ActivityResource extends HsrcpayObject
{
    protected const SCHEMA = [
        'type' => 'string',
        'id' => '?string',
        'label' => '?string',
    ];

    protected const REQUIRED = ['type'];
}
