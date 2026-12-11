<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Money returned to the payer for a charge.
 *
 * @property-read string $id Refund id.
 * @property-read string $charge_id The charge that was refunded.
 * @property-read string $status Status of the refund.
 * @property-read string $reason Why the payment was refunded. See `\Hsrcpay\Enum\RefundReason`.
 * @property-read string|null $reason_other Free text given with the reason `OTHER`.
 * @property-read mixed $metadata Metadata given when the refund was made.
 * @property-read int $amount Refunded amount in minor units.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read RefundDestination|null $destination Crypto refunds: where the funds were sent.
 * @property-read string|null $asset_amount Crypto refunds: the amount in the asset's own units, as a decimal
 * string.
 * @property-read string|null $rate Crypto refunds: presentment units per asset unit, as a decimal string.
 * @property-read string|null $provider_quote_id Crypto refunds: the provider quote the refund was priced with.
 * @property-read bool $overpay_return Whether this refund returns the surplus of an overpaid crypto payment.
 * @property-read string $created_at When the refund was created, ISO 8601.
 * @property-read string $updated_at When the refund last changed, ISO 8601.
 */
final class Refund extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'charge_id' => 'string',
        'status' => 'string',
        'reason' => 'string',
        'reason_other' => '?string',
        'metadata' => 'mixed',
        'amount' => 'int',
        'currency' => 'string',
        'destination' => '?RefundDestination',
        'asset_amount' => '?string',
        'rate' => '?string',
        'provider_quote_id' => '?string',
        'overpay_return' => 'bool',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'charge_id', 'status', 'reason', 'amount', 'currency', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'overpay_return' => false,
    ];
}
