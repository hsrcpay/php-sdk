<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `routing_policy().simulate(..)`.
 *
 * @property-read string $policy_source Which policy ran. See `\Hsrcpay\Enum\PolicySource`.
 * @property-read string $routing_origin What decided the order. See `\Hsrcpay\Enum\SimulatedOrigin`.
 * @property-read list<ExecutionStep> $steps The execution steps in run order.
 * @property-read list<RejectedConfig> $rejected Configs left out, with the reason.
 * @property-read list<PolicyIssue> $warnings Warnings of the candidate rules.
 */
final class Simulation extends HsrcpayObject
{
    protected const SCHEMA = [
        'policy_source' => 'string',
        'routing_origin' => 'string',
        'steps' => 'list<ExecutionStep>',
        'rejected' => 'list<RejectedConfig>',
        'warnings' => 'list<PolicyIssue>',
    ];

    protected const REQUIRED = ['policy_source', 'routing_origin'];

    protected const DEFAULTS = [
        'steps' => [],
        'rejected' => [],
        'warnings' => [],
    ];
}
