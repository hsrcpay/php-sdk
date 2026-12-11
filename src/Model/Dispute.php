<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * A chargeback opened by a cardholder.
 *
 * @property-read string $id Dispute id.
 * @property-read string $account_id Account the dispute belongs to.
 * @property-read string $payment_id Disputed payment.
 * @property-read string $charge_id Disputed charge.
 * @property-read int $amount Disputed amount in minor units.
 * @property-read string $currency Currency of the amount. See `\Hsrcpay\Enum\Currency`.
 * @property-read string $reason Why the cardholder disputes the charge. See `\Hsrcpay\Enum\DisputeReason`.
 * @property-read string $status Where the dispute stands. See `\Hsrcpay\Enum\DisputeStatus`.
 * @property-read DisputeEvidence $evidence The evidence saved so far.
 * @property-read string $evidence_due_by You must respond before this time, ISO 8601.
 * @property-read string|null $provider_reference Reference of the dispute at the provider.
 * @property-read array<string, mixed> $metadata Your key-value data. Values are strings.
 * @property-read string|null $submitted_at When the evidence was sent, ISO 8601.
 * @property-read string|null $closed_at When the dispute was decided, ISO 8601.
 * @property-read string $created_at When the dispute was opened, ISO 8601.
 * @property-read string $updated_at When the dispute last changed, ISO 8601.
 */
final class Dispute extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'account_id' => 'string',
        'payment_id' => 'string',
        'charge_id' => 'string',
        'amount' => 'int',
        'currency' => 'string',
        'reason' => 'string',
        'status' => 'string',
        'evidence' => 'DisputeEvidence',
        'evidence_due_by' => 'string',
        'provider_reference' => '?string',
        'metadata' => 'map',
        'submitted_at' => '?string',
        'closed_at' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'account_id', 'payment_id', 'charge_id', 'amount', 'currency', 'reason', 'status', 'evidence_due_by', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'evidence' => [],
        'metadata' => [],
    ];
}
