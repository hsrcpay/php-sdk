<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Support;

use GuzzleHttp\Psr7\Response;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * PSR-18 client that records every request and answers from a queue. The last reply repeats. A `\Throwable` reply
 * is thrown like a transport failure.
 */
final class MockHttpClient implements ClientInterface
{
    /** @var list<RequestInterface> */
    public array $requests = [];

    /** @var list<ResponseInterface|\Throwable> */
    private array $replies;

    private int $index = 0;

    public function __construct(ResponseInterface|\Throwable ...$replies)
    {
        $this->replies = array_values($replies);
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $reply = $this->replies[min($this->index++, \count($this->replies) - 1)] ?? null;
        if (null === $reply) {
            throw new \LogicException('MockHttpClient: no reply configured');
        }
        if ($reply instanceof \Throwable) {
            throw $reply;
        }

        return $reply;
    }

    public function last(): RequestInterface
    {
        $last = end($this->requests);
        if (false === $last) {
            throw new \LogicException('MockHttpClient: no request was sent');
        }

        return $last;
    }

    /**
     * @return array<array-key, mixed>|null
     */
    public function lastJson(): ?array
    {
        $body = (string) $this->last()->getBody();
        if ('' === $body) {
            return null;
        }
        $decoded = json_decode($body, true, 512, \JSON_THROW_ON_ERROR);
        if (!\is_array($decoded)) {
            throw new \LogicException('MockHttpClient: body is not a JSON object');
        }

        return $decoded;
    }

    /**
     * @param array<string, string> $headers
     */
    public static function ok(mixed $data, int $status = 200, array $headers = []): ResponseInterface
    {
        return self::json(['message' => 'success', 'success' => true, 'data' => $data], $status, $headers);
    }

    /**
     * @param list<mixed>        $data
     * @param array<string, int> $extra
     */
    public static function page(array $data, array $extra = []): ResponseInterface
    {
        return self::json(['message' => 'success', 'success' => true, 'data' => $data] + $extra + ['total' => \count($data), 'page' => 1, 'limit' => 10, 'pages' => 1]);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function fail(int $status, string $message, array $headers = [], mixed $details = ['field' => 'x']): ResponseInterface
    {
        return self::json(['message' => $message, 'success' => false, 'error' => ['code' => $status, 'message' => $message, 'details' => $details]], $status, $headers);
    }

    /**
     * @param array<string, string> $headers
     */
    public static function json(mixed $body, int $status = 200, array $headers = []): ResponseInterface
    {
        return new Response($status, ['Content-Type' => 'application/json'] + $headers, json_encode($body, \JSON_THROW_ON_ERROR));
    }

    public static function noContent(): ResponseInterface
    {
        return new Response(204);
    }
}
