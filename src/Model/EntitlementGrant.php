<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A feature value given to one customer outside their subscription.
 *
 * @property-read string $id Grant id.
 * @property-read string $account_id Account the grant belongs to.
 * @property-read string $customer_id Customer the grant belongs to.
 * @property-read string $feature_id Feature granted.
 * @property-read mixed $value The granted value.
 * @property-read string $mode How the grant combines with subscription entitlements. See `\Hsrcpay\Enum\GrantMode`.
 * @property-read string|null $reason Why the grant was made.
 * @property-read string $starts_at When the grant starts, ISO 8601.
 * @property-read string|null $expires_at When the grant ends, ISO 8601. null means open-ended; a revoked grant has
 * it set.
 * @property-read string|null $created_by Who made the grant.
 * @property-read string $created_at When the grant was created, ISO 8601.
 * @property-read string $updated_at When the grant last changed, ISO 8601.
 */
final class EntitlementGrant extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'customer_id' => 'string',
        'feature_id' => 'string',
        'value' => 'mixed',
        'mode' => 'string',
        'reason' => '?string',
        'starts_at' => 'string',
        'expires_at' => '?string',
        'created_by' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'customer_id', 'feature_id', 'value', 'mode', 'starts_at', 'created_at', 'updated_at'];
}
