<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One entry of the version history.
 *
 * @property-read string $id Policy version id.
 * @property-read int $version Version number.
 * @property-read string $status Status of the version. See `\Hsrcpay\Enum\PolicyStatus`.
 * @property-read string|null $created_by Who saved the version.
 * @property-read string $created_at When the version was saved, ISO 8601.
 * @property-read int $rule_count Number of rules.
 */
final class PolicyVersion extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'version' => 'int',
        'status' => 'string',
        'created_by' => '?string',
        'created_at' => 'string',
        'rule_count' => 'int',
    ];

    protected const REQUIRED = ['id', 'version', 'status', 'created_at', 'rule_count'];
}
