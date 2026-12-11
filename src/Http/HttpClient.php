<?php

declare(strict_types=1);

namespace Hsrcpay\Http;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\ClientInterface as GuzzleClientInterface;
use GuzzleHttp\Exception\RequestException as GuzzleRequestException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Psr7\HttpFactory;
use Hsrcpay\ClientOptions;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\TimeoutException;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * Sends API calls: auth headers, JSON, retries with backoff, and the mapping of failures to SDK exceptions.
 *
 * @internal
 */
final class HttpClient
{
    private const RETRYABLE_STATUS = [429, 502, 503, 504];
    /** Repeating these never changes the outcome beyond the first success (RFC 9110). */
    private const SAFE_TO_REPEAT = ['GET', 'PUT', 'DELETE'];
    /** Longest wait between two attempts, in seconds. A longer `Retry-After` is reported instead of slept through. */
    private const MAX_BACKOFF = 8.0;
    /** curl error number of an operation timeout. */
    private const CURLE_OPERATION_TIMEDOUT = 28;

    private readonly ClientInterface $client;
    private readonly RequestFactoryInterface $requestFactory;
    private readonly StreamFactoryInterface $streamFactory;
    private readonly Sleeper $sleeper;
    /** @var \Closure(): float */
    private readonly \Closure $random;
    private readonly string $baseUrl;

    public function __construct(
        private readonly string $apiKey,
        private readonly ClientOptions $options,
        private readonly string $userAgent,
    ) {
        $this->client = $options->httpClient ?? new GuzzleClient(['http_errors' => false, 'timeout' => $options->timeout]);
        $factory = new HttpFactory();
        $this->requestFactory = $options->requestFactory ?? $factory;
        $this->streamFactory = $options->streamFactory ?? $factory;
        $this->sleeper = $options->sleeper ?? new SystemSleeper();
        $this->random = $options->random ?? static fn (): float => mt_rand() / (mt_getrandmax() + 1);
        $this->baseUrl = rtrim($options->baseUrl, '/');
    }

    public function validatesResponses(): bool
    {
        return $this->options->validateResponses;
    }

    /**
     * Sends the call, retrying when that is safe, and returns the decoded JSON body (`null` when empty).
     *
     * @throws ApiException
     * @throws ConnectionException
     */
    public function send(Request $request): mixed
    {
        $url = $this->buildUrl($request->path, $request->query);
        $timeout = $request->options->timeout ?? $this->options->timeout;
        $maxRetries = $this->canRetry($request)
            ? ($request->options->maxRetries ?? $request->defaultMaxRetries ?? $this->options->maxRetries)
            : 0;

        for ($attempt = 0;; ++$attempt) {
            try {
                $response = $this->transmit($this->buildRequest($request, $url), $timeout);
            } catch (ConnectionException $failure) {
                if ($attempt >= $maxRetries) {
                    throw $failure;
                }
                $this->sleeper->sleep($this->backoff($attempt, null));
                continue;
            }

            $status = $response->getStatusCode();
            $retryAfter = self::retryAfterSeconds($response);
            $waitable = null === $retryAfter || $retryAfter <= self::MAX_BACKOFF;
            if (\in_array($status, self::RETRYABLE_STATUS, true) && $attempt < $maxRetries && $waitable) {
                $this->sleeper->sleep($this->backoff($attempt, $retryAfter));
                continue;
            }

            return $this->parse($response);
        }
    }

    /**
     * @param array<string, scalar|null> $query
     */
    private function buildUrl(string $path, array $query): string
    {
        $params = [];
        foreach ($query as $key => $value) {
            // The API coerces query flags with JavaScript truthiness, so the string "false" would read as true.
            // Every flag defaults to off, so an omitted flag is the only way to say false.
            if (null === $value || false === $value) {
                continue;
            }
            $params[$key] = true === $value ? 'true' : (string) $value;
        }
        $url = $this->baseUrl.$path;

        return [] === $params ? $url : $url.'?'.http_build_query($params, '', '&', \PHP_QUERY_RFC1738);
    }

    private function buildRequest(Request $request, string $url): RequestInterface
    {
        $psr = $this->requestFactory->createRequest($request->method, $url)
            ->withHeader('Accept', 'application/json')
            ->withHeader('User-Agent', $this->userAgent);
        // The OAuth token endpoints authenticate the client by PKCE, so they are sent without a credential.
        if ('' !== $this->apiKey) {
            $psr = $psr->withHeader('Authorization', 'Bearer '.$this->apiKey);
        }
        if (null !== $request->options->idempotencyKey) {
            $psr = $psr->withHeader('Idempotency-Key', $request->options->idempotencyKey);
        }
        if ($request->hasBody) {
            $json = json_encode($request->body, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_PRESERVE_ZERO_FRACTION);
            $psr = $psr->withHeader('Content-Type', 'application/json')->withBody($this->streamFactory->createStream($json));
        }

        return $psr;
    }

    /**
     * @throws ConnectionException
     */
    private function transmit(RequestInterface $request, float $timeout): ResponseInterface
    {
        try {
            if ($this->client instanceof GuzzleClientInterface) {
                return $this->client->send($request, ['timeout' => $timeout, 'http_errors' => false]);
            }

            return $this->client->sendRequest($request);
        } catch (GuzzleRequestException $error) {
            if ($error->hasResponse()) {
                $response = $error->getResponse();
                \assert($response instanceof ResponseInterface);

                return $response;
            }
            throw $this->connectionFailure($error, $timeout);
        } catch (TransferException|ClientExceptionInterface $error) {
            throw $this->connectionFailure($error, $timeout);
        }
    }

    private function connectionFailure(\Throwable $error, float $timeout): ConnectionException
    {
        $context = method_exists($error, 'getHandlerContext') ? $error->getHandlerContext() : [];
        $errno = \is_array($context) ? ($context['errno'] ?? null) : null;
        $message = $error->getMessage();
        if (self::CURLE_OPERATION_TIMEDOUT === $errno || 1 === preg_match('/timed? ?out/i', $message)) {
            return new TimeoutException($timeout, $error);
        }

        return new ConnectionException('' !== $message ? $message : 'Network error', 0, $error);
    }

    private function canRetry(Request $request): bool
    {
        return \in_array($request->method, self::SAFE_TO_REPEAT, true)
            || ($request->honorsIdempotencyKey && null !== $request->options->idempotencyKey);
    }

    private function backoff(int $attempt, int|float|null $retryAfter): float
    {
        if (null !== $retryAfter) {
            return (float) $retryAfter;
        }
        $delay = $this->options->retryDelay;

        return min($delay * 2 ** $attempt + ($this->random)() * $delay, self::MAX_BACKOFF);
    }

    /** `Retry-After` in seconds. The API never sends the HTTP-date form. */
    private static function retryAfterSeconds(ResponseInterface $response): int|float|null
    {
        $raw = trim($response->getHeaderLine('Retry-After'));
        if ('' === $raw || !is_numeric($raw)) {
            return null;
        }
        $seconds = $raw + 0;

        return $seconds >= 0 ? $seconds : null;
    }

    /**
     * @throws ApiException
     * @throws ConnectionException
     */
    private function parse(ResponseInterface $response): mixed
    {
        $status = $response->getStatusCode();
        $ok = $status >= 200 && $status < 300;
        $text = (string) $response->getBody();
        $requestId = '' !== $response->getHeaderLine('x-request-id') ? $response->getHeaderLine('x-request-id') : null;

        $body = null;
        if ('' !== $text) {
            try {
                $body = json_decode($text, true, 512, \JSON_THROW_ON_ERROR | \JSON_BIGINT_AS_STRING);
            } catch (\JsonException) {
                if (!$ok) {
                    throw new ApiException(
                        mb_substr($text, 0, 200),
                        $status,
                        requestId: $requestId,
                        retryAfter: self::retryAfterSeconds($response),
                    );
                }
                throw new ConnectionException('Response body is not valid JSON');
            }
        }

        if ($ok) {
            return $body;
        }

        // `error` is an object in the standard envelope, and a plain string on an unexpected 500.
        $error = \is_array($body) && isset($body['error']) && self::isRecord($body['error']) ? $body['error'] : null;
        $details = null !== $error && \array_key_exists('details', $error) ? $error['details'] : null;
        // A few endpoints refuse with a bare `{ code, field? }` body instead of the standard error envelope.
        $bareCode = \is_array($body) && isset($body['code']) && \is_string($body['code']) ? $body['code'] : null;
        $detailsCode = self::isRecord($details) && isset($details['code']) && \is_string($details['code']) ? $details['code'] : null;
        $errorCode = $bareCode ?? $detailsCode;
        $field = \is_array($body) && isset($body['field']) && \is_string($body['field']) ? $body['field'] : null;

        $message = self::nonEmptyString($error['message'] ?? null)
            ?? (\is_array($body) ? self::nonEmptyString($body['message'] ?? null) : null)
            ?? (\is_array($body) ? self::nonEmptyString($body['error'] ?? null) : null)
            ?? $errorCode
            ?? ('' !== $response->getReasonPhrase() ? $response->getReasonPhrase() : 'Request failed');

        throw new ApiException(
            $message,
            $status,
            apiCode: isset($error['code']) && \is_int($error['code']) ? $error['code'] : null,
            errorCode: $errorCode,
            details: $details ?? (null !== $field ? ['field' => $field] : null),
            body: $body,
            requestId: $requestId,
            retryAfter: self::retryAfterSeconds($response),
        );
    }

    /**
     * @phpstan-assert-if-true array<string, mixed> $value
     */
    private static function isRecord(mixed $value): bool
    {
        return \is_array($value) && ([] === $value || !array_is_list($value));
    }

    private static function nonEmptyString(mixed $value): ?string
    {
        return \is_string($value) && '' !== $value ? $value : null;
    }
}
