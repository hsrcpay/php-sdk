<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a rule does: the configs and how to order them.
 *
 * @property-read list<string> $configIds Provider config ids.
 * @property-read string $strategy How to order them. See `\Hsrcpay\Enum\RoutingStrategy`.
 * @property-read array<string, float>|null $weights `weighted` only: weight per config id. A missing weight is 1;
 * weight 0 places the config after the weighted ones.
 */
final class RuleTarget extends HsrcpayObject
{
    protected const SCHEMA = [
        'configIds' => 'list<string>',
        'strategy' => 'string',
        'weights' => '?map',
    ];

    protected const DEFAULTS = [
        'configIds' => [],
        'strategy' => '',
    ];
}
