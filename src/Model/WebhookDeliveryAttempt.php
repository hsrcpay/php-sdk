<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * One attempt to deliver an event.
 *
 * @property-read string $id Attempt id.
 * @property-read string $delivery_id Delivery the attempt belongs to.
 * @property-read string $status Result of the attempt. See `\Hsrcpay\Enum\WebhookDeliveryAttemptStatus`.
 * @property-read int|null $response_code HTTP status the endpoint answered with. null when it could not be reached.
 * @property-read mixed $response_body Body the endpoint answered with.
 * @property-read int|null $response_body_length Length of the response body in bytes.
 * @property-read string|null $fail_reason Why the attempt failed.
 * @property-read string $created_at When the attempt started, ISO 8601.
 * @property-read string $updated_at When the attempt last changed, ISO 8601.
 */
final class WebhookDeliveryAttempt extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'delivery_id' => 'string',
        'status' => 'string',
        'response_code' => '?int',
        'response_body' => 'mixed',
        'response_body_length' => '?int',
        'fail_reason' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'delivery_id', 'status', 'created_at', 'updated_at'];
}
