<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Retry state of a subscription after a failed payment.
 *
 * @property-read string $id Dunning state id.
 * @property-read string $subscription_id The subscription in dunning.
 * @property-read string $status Status of the dunning cycle. See `\Hsrcpay\Enum\DunningStatus`.
 * @property-read int $attempt_count Retries made so far.
 * @property-read int $max_attempts Retries allowed in this cycle.
 * @property-read string|null $next_retry_at When the next retry runs, ISO 8601.
 * @property-read string|null $last_attempt_at When the last retry ran, ISO 8601.
 * @property-read string|null $last_failure_code Failure code of the last attempt.
 * @property-read string|null $last_decline_type Kind of the last decline. See `\Hsrcpay\Enum\PaymentDeclineType`.
 * @property-read string|null $invoice_id The unpaid invoice being retried.
 * @property-read string|null $last_payment_id The payment of the last attempt.
 * @property-read string $created_at When the dunning state was created, ISO 8601.
 * @property-read string $updated_at When the dunning state last changed, ISO 8601.
 */
final class SubscriptionDunningState extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'subscription_id' => 'string',
        'status' => 'string',
        'attempt_count' => 'int',
        'max_attempts' => 'int',
        'next_retry_at' => '?string',
        'last_attempt_at' => '?string',
        'last_failure_code' => '?string',
        'last_decline_type' => '?string',
        'invoice_id' => '?string',
        'last_payment_id' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'subscription_id', 'status', 'created_at', 'updated_at'];

    protected const DEFAULTS = [
        'attempt_count' => 0,
        'max_attempts' => 0,
    ];
}
