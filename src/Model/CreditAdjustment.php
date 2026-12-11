<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * The result of a credit ledger adjustment.
 *
 * @property-read list<CreditAdjustmentEntry> $entries The entries written: one for a positive amount, one per lot
 * drawn on for a negative amount.
 * @property-read string $balance Balance of the feature after the adjustment, as a decimal string.
 * @property-read bool $replayed Whether `idempotency_key` was already used and the first result is returned.
 */
final class CreditAdjustment extends HsrcpayObject
{
    protected const SCHEMA = [
        'entries' => 'list<CreditAdjustmentEntry>',
        'balance' => 'string',
        'replayed' => 'bool',
    ];

    protected const REQUIRED = ['balance'];

    protected const DEFAULTS = [
        'entries' => [],
        'replayed' => false,
    ];
}
