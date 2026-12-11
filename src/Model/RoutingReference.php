<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A routing rule that lists a config.
 *
 * @property-read string $policy_id Policy id.
 * @property-read int $policy_version Policy version.
 * @property-read string $rule_id Rule id.
 * @property-read int $priority Priority of the rule in the policy.
 * @property-read int $position 1-based position of the config in the rule's config list.
 * @property-read string $strategy How the rule picks among its configs: `ordered`, `cheapest` or `weighted`.
 */
final class RoutingReference extends HsrcpayObject
{
    protected const SCHEMA = [
        'policy_id' => 'string',
        'policy_version' => 'int',
        'rule_id' => 'string',
        'priority' => 'int',
        'position' => 'int',
        'strategy' => 'string',
    ];

    protected const REQUIRED = ['policy_id', 'policy_version', 'rule_id', 'priority', 'position', 'strategy'];
}
