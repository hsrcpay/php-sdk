<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A version of the routing policy with its rules.
 *
 * @property-read string $id Policy version id.
 * @property-read string $account_id Owning account.
 * @property-read int $version Version number.
 * @property-read string $status Status of the version. See `\Hsrcpay\Enum\PolicyStatus`.
 * @property-read mixed $layout Flow editor state, returned as it was sent.
 * @property-read string|null $created_by Who saved the version.
 * @property-read string $created_at When the version was saved, ISO 8601.
 * @property-read list<PolicyRule> $rules Rules in priority order.
 */
final class Policy extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'version' => 'int',
        'status' => 'string',
        'layout' => 'mixed',
        'created_by' => '?string',
        'created_at' => 'string',
        'rules' => 'list<PolicyRule>',
    ];

    protected const REQUIRED = ['id', 'account_id', 'version', 'status', 'created_at'];

    protected const DEFAULTS = [
        'rules' => [],
    ];
}
