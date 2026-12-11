<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A provider config as a transaction shows it: identity and state, never credentials.
 *
 * @property-read string $id Provider config id.
 * @property-read string $account_id Owning account.
 * @property-read string $name Name of the config.
 * @property-read string $provider_identifier Provider, for example `stripe`.
 * @property-read string $status Status of the config.
 * @property-read bool $deleted Whether the config was deleted.
 * @property-read string $created_at When the config was created, ISO 8601.
 * @property-read string $updated_at When the config last changed, ISO 8601.
 */
final class TransactionProviderConfig extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'name' => 'string',
        'provider_identifier' => 'string',
        'status' => 'string',
        'deleted' => 'bool',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'name', 'provider_identifier', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'deleted' => false,
    ];
}
