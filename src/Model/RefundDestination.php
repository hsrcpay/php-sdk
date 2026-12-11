<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Where a crypto refund was sent.
 *
 * @property-read string $address Receiving address.
 * @property-read string $network Network of the address, for example `solana`.
 * @property-read string|null $asset Asset code, for example `usdc`.
 * @property-read string|null $memo Memo or tag some networks need.
 */
final class RefundDestination extends HsrcpayObject
{
    protected const SCHEMA = [
        'address' => 'string',
        'network' => 'string',
        'asset' => '?string',
        'memo' => '?string',
    ];

    protected const REQUIRED = ['address', 'network'];
}
