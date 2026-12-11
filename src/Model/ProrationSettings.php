<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Proration of plan changes.
 *
 * @property-read string $default_behavior Used by a plan change that does not give `proration_behavior`. See
 * `\Hsrcpay\Enum\ProrationBehavior`.
 */
final class ProrationSettings extends HsrcpayObject
{
    protected const SCHEMA = [
        'default_behavior' => 'string',
    ];

    protected const REQUIRED = ['default_behavior'];
}
