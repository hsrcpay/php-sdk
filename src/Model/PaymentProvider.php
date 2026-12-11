<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A provider of the catalog.
 *
 * @property-read string $identifier Stable identifier, for example `stripe`. Use it as `provider_identifier` of a
 * config.
 * @property-read string $name Display name.
 * @property-read string $family Provider family; several identifiers can share one.
 * @property-read mixed $countries Where the provider operates.
 * @property-read list<string> $environments Environments the provider runs in. See
 * `\Hsrcpay\Enum\ProviderEnvironment`.
 * @property-read string $definition_hash Hash of the provider definition. Configs record the hash they were written
 * against.
 * @property-read list<ProviderField> $credentials_fields Credential fields a config needs.
 * @property-read list<ProviderField> $options_fields Option fields a config can set.
 * @property-read mixed $credentials_schema JSON Schema of the credentials.
 * @property-read mixed $options_schema JSON Schema of the options.
 * @property-read mixed $ingest How the provider sends notifications back.
 * @property-read list<string> $method_kinds Method kinds the provider supports. See `\Hsrcpay\Enum\MethodKind`.
 * @property-read list<string> $method_keys Method keys the provider supports, for example `card:visa` or
 * `wallet:cash_app_pay`.
 * @property-read list<mixed> $capabilities Everything the provider can do, per method. Amounts in it are decimal
 * strings.
 * @property-read list<mixed> $suggested_allowed_capabilities What a new config should start with: every method,
 * with only the card flows the provider gives to every merchant. Same shape as `capabilities`.
 */
final class PaymentProvider extends HsrcpayObject
{
    protected const SCHEMA = [
        'identifier' => 'string',
        'name' => 'string',
        'family' => 'string',
        'countries' => 'mixed',
        'environments' => 'list<string>',
        'definition_hash' => 'string',
        'credentials_fields' => 'list<ProviderField>',
        'options_fields' => 'list<ProviderField>',
        'credentials_schema' => 'mixed',
        'options_schema' => 'mixed',
        'ingest' => 'mixed',
        'method_kinds' => 'list<string>',
        'method_keys' => 'list<string>',
        'capabilities' => 'list<mixed>',
        'suggested_allowed_capabilities' => 'list<mixed>',
    ];

    protected const REQUIRED = ['identifier', 'name', 'family', 'countries', 'definition_hash'];

    protected const DEFAULTS = [
        'environments' => [],
        'credentials_fields' => [],
        'options_fields' => [],
        'method_kinds' => [],
        'method_keys' => [],
        'capabilities' => [],
        'suggested_allowed_capabilities' => [],
    ];
}
