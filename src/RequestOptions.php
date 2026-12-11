<?php

declare(strict_types=1);

namespace Hsrcpay;

/**
 * Per-call overrides accepted by every method as its last argument.
 *
 * ```php
 * $client->payments->confirm($id, $params, new RequestOptions(idempotencyKey: $orderId));
 * ```
 */
final class RequestOptions
{
    /**
     * @param string|null $idempotencyKey sent as `Idempotency-Key` (1 to 255 characters). The API honors it on
     *                                    `payments->confirm`, and only that call is then retried automatically. Every
     *                                    other endpoint ignores the header, so their POST and PATCH are sent once.
     * @param float|null  $timeout        seconds for this call; defaults to the client setting
     * @param int|null    $maxRetries     retry budget for this call; defaults to the client setting
     */
    public function __construct(
        public readonly ?string $idempotencyKey = null,
        public readonly ?float $timeout = null,
        public readonly ?int $maxRetries = null,
    ) {
        if (null !== $idempotencyKey && ('' === $idempotencyKey || \strlen($idempotencyKey) > 255)) {
            throw new \InvalidArgumentException('idempotencyKey must be 1 to 255 characters');
        }
        if (null !== $timeout && $timeout <= 0) {
            throw new \InvalidArgumentException('timeout must be a positive number of seconds');
        }
        if (null !== $maxRetries && $maxRetries < 0) {
            throw new \InvalidArgumentException('maxRetries must be a non-negative integer');
        }
    }
}
