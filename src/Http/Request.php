<?php

declare(strict_types=1);

namespace Hsrcpay\Http;

use Hsrcpay\RequestOptions;

/**
 * One API call as the resources describe it.
 *
 * @internal
 */
final class Request
{
    /**
     * @param 'GET'|'POST'|'PUT'|'PATCH'|'DELETE'          $method
     * @param array<string, scalar|null>                   $query                null and false are left out
     * @param bool                                         $hasBody              whether `$body` is sent as JSON
     * @param bool                                         $honorsIdempotencyKey set on the endpoints where the API honors `Idempotency-Key`
     * @param int|null                                     $defaultMaxRetries    retry budget when neither the call nor the client sets one
     */
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query = [],
        public readonly mixed $body = null,
        public readonly bool $hasBody = false,
        public readonly RequestOptions $options = new RequestOptions(),
        public readonly bool $honorsIdempotencyKey = false,
        public readonly ?int $defaultMaxRetries = null,
    ) {
    }
}
