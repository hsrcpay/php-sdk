<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One rule of a saved policy.
 *
 * @property-read string $id Rule id.
 * @property-read int $priority 1 based position in the list; lower runs first.
 * @property-read RuleConditions $when Conditions; empty matches every payment.
 * @property-read RuleTarget $then The configs and how to order them.
 */
final class PolicyRule extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'priority' => 'int',
        'when' => 'RuleConditions',
        'then' => 'RuleTarget',
    ];

    protected const REQUIRED = ['id', 'priority', 'then'];

    protected const DEFAULTS = [
        'when' => [],
    ];
}
