<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Fields of a crypto method.
 *
 * @property-read string $asset Asset, for example `usdc`.
 * @property-read string $network Network, for example `solana`.
 * @property-read string|null $payer_address Address the customer pays from, when known.
 * @property-read string|null $refund_address Where an overpay return or a refund goes.
 */
final class CryptoDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'asset' => 'string',
        'network' => 'string',
        'payer_address' => '?string',
        'refund_address' => '?string',
    ];

    protected const REQUIRED = ['asset', 'network'];
}
