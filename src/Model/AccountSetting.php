<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One setting with its value, default and constraints.
 *
 * @property-read string $key Setting key, for example `currencies.default`.
 * @property-read string $group Group the setting is shown in.
 * @property-read string $type Value type, for example `number`, `boolean` or `enum`.
 * @property-read string $label Human-readable name.
 * @property-read string $description What the setting does.
 * @property-read mixed $value The effective value.
 * @property-read mixed $default The value when not overridden.
 * @property-read bool $is_overridden Whether the account overrides the default.
 * @property-read SettingSchema|null $schema Constraints of the value.
 * @property-read float|null $ceiling Highest value the platform allows this account, for numeric settings.
 * @property-read bool $sensitive Whether the setting is sensitive. A secret key cannot change a sensitive setting.
 * @property-read string|null $updated_at When the override was last changed, ISO 8601. null when not overridden.
 * @property-read string|null $updated_by Who last changed the override.
 * @property-read mixed $hints Extra hints for showing the setting.
 */
final class AccountSetting extends HsrcpayObject
{
    protected const SCHEMA = [
        'key' => 'string',
        'group' => 'string',
        'type' => 'string',
        'label' => 'string',
        'description' => 'string',
        'value' => 'mixed',
        'default' => 'mixed',
        'is_overridden' => 'bool',
        'schema' => '?SettingSchema',
        'ceiling' => '?float',
        'sensitive' => 'bool',
        'updated_at' => '?string',
        'updated_by' => '?string',
        'hints' => 'mixed',
    ];

    protected const REQUIRED = ['key', 'group', 'type', 'label', 'description'];

    protected const DEFAULTS = [
        'is_overridden' => false,
        'sensitive' => false,
    ];
}
