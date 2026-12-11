<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * An account the installation was granted, with what it may do there.
 *
 * @property-read string $account_id The account id; pass it as `account_id` on calls made with the access token.
 * @property-read array<string, mixed> $permissions Granted actions by resource, for example `payment => [create, read]`.
 */
final class InstallationAccount extends HsrcpayObject
{
    protected const SCHEMA = [
        'account_id' => 'string',
        'permissions' => 'map',
    ];

    protected const REQUIRED = ['account_id', 'permissions'];
}
