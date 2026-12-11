<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One entry of the append-only credit ledger.
 *
 * @property-read string $id Entry id.
 * @property-read string $account_id Account the entry belongs to.
 * @property-read string $customer_id Customer the entry belongs to.
 * @property-read string $feature_id Credit feature of the entry.
 * @property-read string $type Type of the entry. See `\Hsrcpay\Enum\CreditLedgerEntryType`.
 * @property-read string $amount Signed decimal string: positive for grants, rollovers and positive adjustments,
 * negative for consumption and expiry.
 * @property-read string|null $period_start Start of the period a per-period grant belongs to, ISO 8601.
 * @property-read string|null $expires_at When the lot this entry opens stops being spendable, ISO 8601. null means
 * no expiry.
 * @property-read string $source_type Where the entry came from, for example `grant`, `entitlement_check` or
 * `manual`.
 * @property-read string|null $source_id Lot id for consumption and expiry entries, source id for grants.
 * @property-read string $idempotency_key Key that keeps the entry from being written twice.
 * @property-read string $created_at When the entry was written, ISO 8601.
 */
final class CreditLedgerEntry extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'customer_id' => 'string',
        'feature_id' => 'string',
        'type' => 'string',
        'amount' => 'string',
        'period_start' => '?string',
        'expires_at' => '?string',
        'source_type' => 'string',
        'source_id' => '?string',
        'idempotency_key' => 'string',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'customer_id', 'feature_id', 'type', 'amount', 'source_type', 'idempotency_key', 'created_at'];
}
