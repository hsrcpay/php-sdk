<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The rules of the active routing policy that use a config.
 *
 * @property-read string $config_id The config.
 * @property-read RoutingPolicyVersion|null $policy The active routing policy. null when the account has none.
 * @property-read bool $referenced Whether any rule of the active policy lists the config.
 * @property-read list<RoutingReference> $references The rules that list the config.
 */
final class ConfigRouting extends HsrcpayObject
{
    protected const SCHEMA = [
        'config_id' => 'string',
        'policy' => '?RoutingPolicyVersion',
        'referenced' => 'bool',
        'references' => 'list<RoutingReference>',
    ];

    protected const REQUIRED = ['config_id'];

    protected const DEFAULTS = [
        'referenced' => false,
        'references' => [],
    ];
}
