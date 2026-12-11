<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Crypto quote of a charge and the amount received on chain.
 *
 * @property-read string $asset Asset code, for example `usdc`.
 * @property-read string $network Network, for example `solana`.
 * @property-read string $asset_amount Quoted asset amount, as a decimal string.
 * @property-read string $rate Presentment currency units per asset unit, as a decimal string.
 * @property-read string $expires_at When the quote expires, ISO 8601.
 * @property-read string|null $provider_quote_id The provider's quote id.
 * @property-read string|null $received_amount Asset amount seen on chain, as a decimal string; null until funds are
 * seen.
 */
final class CryptoQuote extends HsrcpayObject
{
    protected const SCHEMA = [
        'asset' => 'string',
        'network' => 'string',
        'asset_amount' => 'string',
        'rate' => 'string',
        'expires_at' => 'string',
        'provider_quote_id' => '?string',
        'received_amount' => '?string',
    ];

    protected const REQUIRED = ['asset', 'network', 'asset_amount', 'rate', 'expires_at'];
}
