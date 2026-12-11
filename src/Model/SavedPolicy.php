<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of `routing_policy().save(..)`.
 *
 * @property-read Policy $policy The new active version.
 * @property-read list<PolicyIssue> $warnings Findings that did not block the save.
 */
final class SavedPolicy extends HsrcpayObject
{
    protected const SCHEMA = [
        'policy' => 'Policy',
        'warnings' => 'list<PolicyIssue>',
    ];

    protected const REQUIRED = ['policy'];

    protected const DEFAULTS = [
        'warnings' => [],
    ];
}
