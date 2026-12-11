<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

final class ErrorClassification
{
    /**
     * @param bool        $retryable whether repeating the same call can succeed without changing it; mutating calls
     *                               still need an idempotency key
     * @param int|null    $status    HTTP status, for API errors
     * @param string|null $errorCode machine-readable refusal code (`immutable_field`, ...) when the API sent one
     */
    public function __construct(
        public readonly ErrorKind $kind,
        public readonly bool $retryable,
        public readonly ?int $status = null,
        public readonly ?string $errorCode = null,
    ) {
    }
}
