<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * The API answered with a non-2xx status.
 */
class ApiException extends HsrcpayException
{
    /**
     * @param int         $status     HTTP status
     * @param int|null    $apiCode    platform error code from `error.code`, usually the HTTP status echoed by the server
     * @param string|null $errorCode  machine-readable reason, when the API sent one: `error.details.code` of the
     *                                envelope (`idempotency_key_in_use`, `payment_outcome_pending`, ...) or the `code`
     *                                of a bare `{ code }` body (`immutable_field`, ...)
     * @param mixed       $details    `error.details` of the envelope
     * @param mixed       $body       the decoded response body
     * @param string|null $requestId  the `x-request-id` response header; include it when you contact support
     * @param int|float|null $retryAfter the `Retry-After` header in seconds, sent with `429` and with `503` during planned maintenance
     */
    public function __construct(
        string $message,
        public readonly int $status,
        public readonly ?int $apiCode = null,
        public readonly ?string $errorCode = null,
        public readonly mixed $details = null,
        public readonly mixed $body = null,
        public readonly ?string $requestId = null,
        public readonly int|float|null $retryAfter = null,
    ) {
        parent::__construct($message, $status);
    }
}
