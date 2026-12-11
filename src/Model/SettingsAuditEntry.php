<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One change of a setting.
 *
 * @property-read string $id Entry id.
 * @property-read string $account_id Account of the setting.
 * @property-read string $actor_type Who made the change. See `\Hsrcpay\Enum\SettingsAuditActorType`.
 * @property-read string $actor_id Id of the user, key or system process.
 * @property-read string $action What the change did. See `\Hsrcpay\Enum\SettingsAuditAction`.
 * @property-read string $resource_type Always `account_setting`.
 * @property-read string $resource_id The setting key.
 * @property-read string $scope_type Scope of the change, for example `account`.
 * @property-read string $scope_id Id of the scope.
 * @property-read mixed $before Value before the change.
 * @property-read mixed $after Value after the change.
 * @property-read string|null $request_id Request that made the change.
 * @property-read string $created_at When the change was made, ISO 8601.
 */
final class SettingsAuditEntry extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'actor_type' => 'string',
        'actor_id' => 'string',
        'action' => 'string',
        'resource_type' => 'string',
        'resource_id' => 'string',
        'scope_type' => 'string',
        'scope_id' => 'string',
        'before' => 'mixed',
        'after' => 'mixed',
        'request_id' => '?string',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'actor_type', 'actor_id', 'action', 'resource_type', 'resource_id', 'scope_type', 'scope_id', 'created_at'];
}
