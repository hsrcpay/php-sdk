<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Fields of a wallet method.
 *
 * @property-read string $brand Wallet brand. See `\Hsrcpay\Enum\WalletBrand`.
 * @property-read string|null $masked_handle Masked handle, for example a masked cashtag.
 */
final class WalletDetails extends HsrcpayObject
{
    protected const SCHEMA = [
        'brand' => 'string',
        'masked_handle' => '?string',
    ];

    protected const REQUIRED = ['brand'];
}
