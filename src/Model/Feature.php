<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A unit that entitlements refer to.
 *
 * @property-read string $id Feature id.
 * @property-read string $account_id Owning account.
 * @property-read string $lookup_key Key unique per account: lowercase letters, digits, `_`, `.` or `-`.
 * @property-read string $name Display name.
 * @property-read string|null $description Description.
 * @property-read string $type Kind of feature. See `\Hsrcpay\Enum\FeatureType`.
 * @property-read string $aggregation How several sources merge. See `\Hsrcpay\Enum\FeatureAggregation`.
 * @property-read string|null $config_kind Value shape of a `config` feature. See `\Hsrcpay\Enum\FeatureConfigKind`.
 * @property-read list<mixed>|null $allowed_values Values a `config` feature may take (texts, numbers or booleans).
 * @property-read string|null $unit_label Unit name of `capacity` and `credit` features.
 * @property-read string|null $meter_id Meter of `metered` and `credit` features.
 * @property-read string $status Lifecycle of the feature. See `\Hsrcpay\Enum\FeatureStatus`.
 * @property-read array<string, mixed> $metadata Free-form metadata.
 * @property-read string $created_at When the feature was created, ISO 8601.
 * @property-read string $updated_at When the feature last changed, ISO 8601.
 */
final class Feature extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'lookup_key' => 'string',
        'name' => 'string',
        'description' => '?string',
        'type' => 'string',
        'aggregation' => 'string',
        'config_kind' => '?string',
        'allowed_values' => '?list<mixed>',
        'unit_label' => '?string',
        'meter_id' => '?string',
        'status' => 'string',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'lookup_key', 'name', 'type', 'aggregation', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'metadata' => [],
    ];
}
