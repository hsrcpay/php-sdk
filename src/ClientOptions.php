<?php

declare(strict_types=1);

namespace Hsrcpay;

use Hsrcpay\Http\Sleeper;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Settings shared by every call of a client. Every argument is optional; pass them by name.
 *
 * ```php
 * new HsrcpayClient('sk_test_...', new ClientOptions(maxRetries: 3, timeout: 10.0));
 * ```
 */
final class ClientOptions
{
    public const DEFAULT_BASE_URL = 'https://api.hsrcpay.com';
    public const DEFAULT_TIMEOUT = 30.0;
    public const DEFAULT_MAX_RETRIES = 2;
    public const DEFAULT_RETRY_DELAY = 0.5;

    /**
     * @param string                       $baseUrl           API origin; paths such as `/v1/payments` are appended to it
     * @param float                        $timeout           seconds before a request is abandoned with `TimeoutException`
     * @param int                          $maxRetries        retry budget of a call that is safe to repeat
     * @param float                        $retryDelay        base delay of the exponential retry backoff, in seconds
     * @param bool                         $validateResponses check every reply against the SDK models and throw
     *                                                        `ResponseValidationException` on a mismatch
     * @param ClientInterface|null         $httpClient        any PSR-18 client; defaults to Guzzle. A Guzzle client gets
     *                                                        the per-call timeout, another client keeps its own timeout
     * @param RequestFactoryInterface|null $requestFactory    PSR-17 request factory; defaults to Guzzle's
     * @param StreamFactoryInterface|null  $streamFactory     PSR-17 stream factory; defaults to Guzzle's
     * @param Sleeper|null                 $sleeper           waits between retries; replace it in tests
     * @param (\Closure(): float)|null     $random            returns a float in [0, 1) for the backoff jitter; replace it in tests
     */
    public function __construct(
        public readonly string $baseUrl = self::DEFAULT_BASE_URL,
        public readonly float $timeout = self::DEFAULT_TIMEOUT,
        public readonly int $maxRetries = self::DEFAULT_MAX_RETRIES,
        public readonly float $retryDelay = self::DEFAULT_RETRY_DELAY,
        public readonly bool $validateResponses = false,
        public readonly ?ClientInterface $httpClient = null,
        public readonly ?RequestFactoryInterface $requestFactory = null,
        public readonly ?StreamFactoryInterface $streamFactory = null,
        public readonly ?Sleeper $sleeper = null,
        public readonly ?\Closure $random = null,
    ) {
        if ('' === trim($baseUrl) || false === filter_var($baseUrl, \FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('baseUrl must be an absolute URL');
        }
        if ($timeout <= 0) {
            throw new \InvalidArgumentException('timeout must be a positive number of seconds');
        }
        if ($maxRetries < 0) {
            throw new \InvalidArgumentException('maxRetries must be a non-negative integer');
        }
        if ($retryDelay < 0) {
            throw new \InvalidArgumentException('retryDelay must not be negative');
        }
    }
}
