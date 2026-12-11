<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One ledger entry written by an adjustment.
 *
 * @property-read string $id Entry id.
 * @property-read string $amount Signed decimal string.
 * @property-read string|null $source_id Lot the entry draws on.
 * @property-read string $idempotency_key Key of the entry.
 * @property-read string $created_at When the entry was written, ISO 8601.
 */
final class CreditAdjustmentEntry extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'amount' => 'string',
        'source_id' => '?string',
        'idempotency_key' => 'string',
        'created_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'amount', 'idempotency_key', 'created_at'];
}
