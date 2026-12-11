<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A connection of the account to a payment provider.
 *
 * @property-read string $id Config id.
 * @property-read string $account_id Account the config belongs to.
 * @property-read string $name Display name.
 * @property-read string $provider_identifier Identifier of the provider in the catalog.
 * @property-read string $status Whether the config takes payments. See `\Hsrcpay\Enum\PaymentProviderConfigStatus`.
 * @property-read string|null $webhook_url URL to paste into the provider's dashboard so it can send notifications.
 * null when the provider sends none.
 * @property-read array<string, mixed> $credentials The credentials, masked: a secret field comes back as `{
 * "secret": true, "set": bool, "hint": .. }`, the other fields as stored.
 * @property-read array<string, mixed> $options Non-secret provider settings.
 * @property-read list<mixed> $allowed_capabilities The methods the merchant contract allows, a subset of the
 * provider capabilities. Amounts in it are decimal strings.
 * @property-read string $definition_hash_at_write Hash of the provider definition the config was last written
 * against.
 * @property-read list<DefinitionIssue> $definition_issues What the current provider definition no longer accepts in
 * this config. Empty when the config is valid.
 * @property-read array<string, mixed> $metadata Your key-value data.
 * @property-read bool $deleted Whether the config is deleted.
 * @property-read string $created_at When the config was created, ISO 8601.
 * @property-read string $updated_at When the config last changed, ISO 8601.
 * @property-read list<FeeRule>|null $fee_rules The fee rules, without labels. Present on `retrieve`.
 */
final class PaymentProviderConfig extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'name' => 'string',
        'provider_identifier' => 'string',
        'status' => 'string',
        'webhook_url' => '?string',
        'credentials' => 'map',
        'options' => 'map',
        'allowed_capabilities' => 'list<mixed>',
        'definition_hash_at_write' => 'string',
        'definition_issues' => 'list<DefinitionIssue>',
        'metadata' => 'map',
        'deleted' => 'bool',
        'created_at' => 'string',
        'updated_at' => 'string',
        'fee_rules' => '?list<FeeRule>',
    ];

    protected const REQUIRED = ['id', 'account_id', 'name', 'provider_identifier', 'status', 'definition_hash_at_write', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'credentials' => [],
        'options' => [],
        'allowed_capabilities' => [],
        'definition_issues' => [],
        'metadata' => [],
        'deleted' => false,
    ];
}
