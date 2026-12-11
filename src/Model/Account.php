<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A merchant account.
 *
 * @property-read string $id Account id.
 * @property-read string|null $workspace_id Workspace the account belongs to.
 * @property-read string $name Display name.
 * @property-read string $country Country of the account. See `\Hsrcpay\Enum\AccountCountry`.
 * @property-read string $currency Default currency. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $timezone IANA time zone, for example `Europe/Istanbul`.
 * @property-read string|null $prod_account_id Sandbox accounts: the live account this one belongs to.
 * @property-read bool $deleted Whether the account is deleted.
 * @property-read array<string, mixed> $metadata Your key-value data.
 * @property-read string $created_at When the account was created, ISO 8601.
 * @property-read string $updated_at When the account last changed, ISO 8601.
 */
final class Account extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'workspace_id' => '?string',
        'name' => 'string',
        'country' => 'string',
        'currency' => 'string',
        'timezone' => 'string',
        'prod_account_id' => '?string',
        'deleted' => 'bool',
        'metadata' => 'map',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'name', 'country', 'currency', 'timezone', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'deleted' => false,
        'metadata' => [],
    ];
}
