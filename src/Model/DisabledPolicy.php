<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `routing_policy().disable(..)`.
 *
 * @property-read bool $disabled Whether a policy was archived.
 * @property-read string|null $policy_id The archived version.
 * @property-read int|null $version Number of the archived version.
 */
final class DisabledPolicy extends HsrcpayObject
{
    protected const SCHEMA = [
        'disabled' => 'bool',
        'policy_id' => '?string',
        'version' => '?int',
    ];

    protected const REQUIRED = ['disabled'];
}
