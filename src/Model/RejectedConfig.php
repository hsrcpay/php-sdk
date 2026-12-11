<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A config left out of a plan.
 *
 * @property-read string $configId Provider config id.
 * @property-read string $reason Why it was left out. See `\Hsrcpay\Enum\RejectReason`.
 */
final class RejectedConfig extends HsrcpayObject
{
    protected const SCHEMA = [
        'configId' => 'string',
        'reason' => 'string',
    ];

    protected const REQUIRED = ['configId', 'reason'];
}
