<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A payment provider used by a transaction.
 *
 * @property-read string $identifier Provider identifier, for example `stripe`.
 * @property-read string $name Display name.
 */
final class TransactionProvider extends HsrcpayObject
{
    protected const SCHEMA = [
        'identifier' => 'string',
        'name' => 'string',
    ];

    protected const REQUIRED = ['identifier', 'name'];
}
