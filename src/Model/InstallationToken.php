<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Tokens of an installation, returned by `OAuth::exchangeCode` and `OAuth::refresh`. `var_dump` and `print_r` hide
 * both tokens.
 *
 * @property-read string $object Always `installation_token`.
 * @property-read string $access_token Bearer credential for `HsrcpayClient::withAccessToken`.
 * @property-read string $token_type Always `Bearer`.
 * @property-read int $expires_in Seconds until the access token expires.
 * @property-read string $refresh_token Single-use token for `OAuth::refresh`; store it, the next refresh returns a new
 * one and the old one stops working.
 * @property-read string $installation_id The installation id.
 * @property-read list<InstallationAccount> $accounts The accounts the installation can act on.
 */
final class InstallationToken extends HsrcpayObject
{
    protected const SCHEMA = [
        'object' => 'string',
        'access_token' => 'string',
        'token_type' => 'string',
        'expires_in' => 'int',
        'refresh_token' => 'string',
        'installation_id' => 'string',
        'accounts' => 'list<InstallationAccount>',
    ];

    protected const REQUIRED = ['access_token', 'expires_in', 'refresh_token', 'installation_id'];

    protected const DEFAULTS = ['object' => 'installation_token', 'token_type' => 'Bearer', 'accounts' => []];

    /** @return array<string, mixed> */
    public function __debugInfo(): array
    {
        return ['access_token' => '***', 'refresh_token' => '***'] + $this->toArray();
    }
}
