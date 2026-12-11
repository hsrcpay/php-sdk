<?php

declare(strict_types=1);

namespace Hsrcpay\Resource;

use Hsrcpay\Exception\ResponseValidationException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\HsrcpayObject;
use Hsrcpay\Http\HttpClient;
use Hsrcpay\Http\Request;
use Hsrcpay\Page;
use Hsrcpay\Params;
use Hsrcpay\RequestOptions;

/**
 * Base of every API module: client-side checks of the arguments, then typed decoding of the reply.
 */
abstract class AbstractResource
{
    /** The API refuses more metadata keys than this. */
    public const MAX_METADATA_KEYS = 100;

    /**
     * @internal resources are built by the client
     */
    public function __construct(protected readonly HttpClient $http)
    {
    }

    /**
     * Checks `$params` against the shape `$shape` of `Params`: unknown keys, missing required keys, page fields
     * and metadata size. Throws `ValidationException` before any request is sent.
     *
     * @param array<array-key, mixed> $params
     *
     * @return array<string, mixed>
     */
    protected function params(array $params, string $shape, string $label): array
    {
        $issues = [];
        $known = Params::KEYS[$shape] ?? null;
        foreach ($params as $key => $value) {
            if (!\is_string($key)) {
                $issues[] = '(root): expected an object with string keys';
                continue;
            }
            if (null !== $known && !\in_array($key, $known, true)) {
                $issues[] = "{$key}: unknown parameter";
            }
        }
        foreach (Params::REQUIRED[$shape] ?? [] as $key) {
            if (!\array_key_exists($key, $params) || null === $params[$key]) {
                $issues[] = "{$key}: required";
            }
        }
        foreach (['page', 'limit'] as $key) {
            if (\array_key_exists($key, $params) && (!\is_int($params[$key]) || $params[$key] < 1)) {
                $issues[] = "{$key}: must be a positive integer";
            }
        }
        if (isset($params['metadata']) && \is_array($params['metadata']) && \count($params['metadata']) > self::MAX_METADATA_KEYS) {
            $issues[] = 'metadata: must not exceed '.self::MAX_METADATA_KEYS.' key-value pairs';
        }
        if ([] !== $issues) {
            throw new ValidationException($label, $issues);
        }

        /** @var array<string, mixed> $params */
        return $params;
    }

    /**
     * The body of a payment confirm: `params()` plus the shape of `payment_method`, which is one of inline card,
     * wallet or crypto data (`{type, data, save?}`), a card the provider's own page collects
     * (`{type: "card", hosted: true}`) or a saved method (`{id}`).
     *
     * @param array<array-key, mixed> $params
     *
     * @return array<string, mixed>
     */
    protected function confirmParams(array $params, string $label): array
    {
        $body = $this->params($params, 'ConfirmPayment', $label);
        $method = $body['payment_method'];
        $issues = [];
        if (!\is_array($method) || array_is_list($method)) {
            $issues[] = 'payment_method: expected an object';
        } elseif (\array_key_exists('id', $method)) {
            if ([] !== array_diff(array_keys($method), ['id']) || !\is_string($method['id']) || '' === trim($method['id'])) {
                $issues[] = 'payment_method: a saved method is {id} with a non-empty id only';
            }
        } elseif (\array_key_exists('hosted', $method)) {
            if (2 !== \count($method) || true !== $method['hosted'] || 'card' !== ($method['type'] ?? null)) {
                $issues[] = 'payment_method: a hosted card is {type: "card", hosted: true} only';
            }
        } else {
            $shapes = ['card' => 'Card', 'wallet' => 'WalletInput', 'crypto' => 'CryptoInput'];
            $type = $method['type'] ?? null;
            if (!\is_string($type) || !isset($shapes[$type])) {
                $issues[] = 'payment_method.type: expected "card", "wallet" or "crypto"';
            } else {
                foreach (array_diff(array_keys($method), ['type', 'data', 'save']) as $key) {
                    $issues[] = "payment_method.{$key}: unknown parameter";
                }
                if (isset($method['save']) && !\is_bool($method['save'])) {
                    $issues[] = 'payment_method.save: expected a boolean';
                }
                $data = $method['data'] ?? null;
                if (!\is_array($data)) {
                    $issues[] = 'payment_method.data: required';
                } else {
                    foreach (array_keys($data) as $key) {
                        if (!\in_array($key, Params::KEYS[$shapes[$type]], true)) {
                            $issues[] = "payment_method.data.{$key}: unknown parameter";
                        }
                    }
                    foreach (Params::REQUIRED[$shapes[$type]] as $key) {
                        if (!isset($data[$key]) || !\is_string($data[$key])) {
                            $issues[] = "payment_method.data.{$key}: required";
                        }
                    }
                }
            }
        }
        if ([] !== $issues) {
            throw new ValidationException($label, $issues);
        }

        return $body;
    }

    /**
     * Validates a resource id and URL-encodes it for use as a path segment.
     */
    protected function id(string $value, string $name): string
    {
        $value = trim($value);
        if ('' === $value) {
            throw new ValidationException($name, ["{$name}: must not be empty"]);
        }

        return rawurlencode($value);
    }

    /**
     * Takes the query-only keys out of `$params`.
     *
     * @param array<string, mixed> $params
     * @param list<string>         $keys
     *
     * @return array{0: array<string, scalar|null>, 1: array<string, mixed>} the query and the remaining body
     */
    protected function split(array $params, array $keys = ['account_id']): array
    {
        $query = [];
        foreach ($keys as $key) {
            if (\array_key_exists($key, $params)) {
                $query[$key] = self::scalar($params[$key]);
                unset($params[$key]);
            }
        }

        return [$query, $params];
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, scalar|null>
     */
    protected function toQuery(array $params): array
    {
        $query = [];
        foreach ($params as $key => $value) {
            $query[$key] = \is_array($value) ? implode(',', array_map(self::scalarString(...), $value)) : self::scalar($value);
        }

        return $query;
    }

    /**
     * @template T of HsrcpayObject
     *
     * @param class-string<T> $model
     *
     * @return T
     */
    protected function object(Request $request, string $model): HsrcpayObject
    {
        $data = $this->data($request);
        $this->check($model, $data, $request->method.' '.$request->path.' response');
        if (!\is_array($data)) {
            throw new ResponseValidationException($request->method.' '.$request->path.' response', ['(root): expected an object']);
        }

        /** @var array<string, mixed> $data */
        return $model::constructFrom($data);
    }

    /**
     * @template T of HsrcpayObject
     *
     * @param class-string<T> $model
     *
     * @return T|null
     */
    protected function nullableObject(Request $request, string $model): ?HsrcpayObject
    {
        $data = $this->data($request);
        if (null === $data) {
            return null;
        }
        $this->check($model, $data, $request->method.' '.$request->path.' response');
        if (!\is_array($data)) {
            throw new ResponseValidationException($request->method.' '.$request->path.' response', ['(root): expected an object']);
        }

        /** @var array<string, mixed> $data */
        return $model::constructFrom($data);
    }

    /**
     * @template T of HsrcpayObject
     *
     * @param class-string<T> $model
     *
     * @return list<T>
     */
    protected function listOf(Request $request, string $model): array
    {
        $data = $this->data($request);
        $label = $request->method.' '.$request->path.' response';
        if (!\is_array($data) || ([] !== $data && !array_is_list($data))) {
            throw new ResponseValidationException($label, ['(root): expected a list']);
        }
        $items = [];
        foreach ($data as $index => $item) {
            $this->check($model, $item, $label, (string) $index);
            if (!\is_array($item)) {
                throw new ResponseValidationException($label, ["{$index}: expected an object"]);
            }
            /** @var array<string, mixed> $item */
            $items[] = $model::constructFrom($item);
        }

        return $items;
    }

    /**
     * One page of a `GET` list endpoint; the page remembers how to load the next one.
     *
     * @template T of HsrcpayObject
     *
     * @param array<string, scalar|null> $query
     * @param class-string<T>            $model
     *
     * @return Page<T>
     */
    protected function paginate(string $path, array $query, string $model, ?RequestOptions $options): Page
    {
        $requestForPage = fn (int $page): Request => $this->request('GET', $path, array_merge($query, ['page' => $page]), $options);

        return $this->page($this->request('GET', $path, $query, $options), $model, $requestForPage);
    }

    /**
     * @template T of HsrcpayObject
     *
     * @param class-string<T>        $model
     * @param \Closure(int): Request $requestForPage builds the request of another page with the same filters
     *
     * @return Page<T>
     */
    private function page(Request $request, string $model, \Closure $requestForPage): Page
    {
        $body = $this->http->send($request);
        $label = $request->method.' '.$request->path.' response';
        if (!\is_array($body) || !isset($body['data']) || !\is_array($body['data'])) {
            throw new ResponseValidationException($label, ['data: expected a list']);
        }
        $items = [];
        foreach ($body['data'] as $index => $item) {
            $this->check($model, $item, $label, 'data.'.$index);
            if (!\is_array($item)) {
                throw new ResponseValidationException($label, ["data.{$index}: expected an object"]);
            }
            /** @var array<string, mixed> $item */
            $items[] = $model::constructFrom($item);
        }

        $int = static fn (mixed $value): int => is_numeric($value) ? (int) $value : 0;
        $page = $int($body['page'] ?? 1);

        return new Page(
            $items,
            $int($body['total'] ?? \count($items)),
            max(1, $page),
            $int($body['limit'] ?? \count($items)),
            $int($body['pages'] ?? $page),
            fn (int $next): Page => $this->page($requestForPage($next), $model, $requestForPage),
        );
    }

    /** For endpoints that answer with no data (`204` or an empty envelope). */
    protected function sendVoid(Request $request): void
    {
        $this->http->send($request);
    }

    /** For endpoints whose `data` is a boolean. */
    protected function sendBool(Request $request): bool
    {
        $data = $this->data($request);
        if ($this->http->validatesResponses() && !\is_bool($data)) {
            throw new ResponseValidationException($request->method.' '.$request->path.' response', ['(root): expected bool']);
        }

        return true === $data;
    }

    /**
     * @param 'GET'|'POST'|'PUT'|'PATCH'|'DELETE' $method
     * @param array<string, scalar|null>          $query
     */
    protected function request(
        string $method,
        string $path,
        array $query = [],
        ?RequestOptions $options = null,
        bool $hasBody = false,
        mixed $body = null,
        bool $honorsIdempotencyKey = false,
        ?int $defaultMaxRetries = null,
    ): Request {
        return new Request(
            $method,
            $path,
            $query,
            $hasBody ? self::jsonBody($body) : null,
            $hasBody,
            $options ?? new RequestOptions(),
            $honorsIdempotencyKey,
            $defaultMaxRetries,
        );
    }

    /**
     * The JSON body as the API expects it: an empty `metadata` (or a whole empty body) is an object, not a list.
     */
    private static function jsonBody(mixed $body): mixed
    {
        if (\is_array($body) && [] === $body) {
            return new \stdClass();
        }
        if (\is_array($body)) {
            foreach ($body as $key => $value) {
                if ('metadata' === $key && [] === $value) {
                    $body[$key] = new \stdClass();
                } elseif (\is_array($value) && [] !== $value) {
                    $body[$key] = self::jsonBodyNested($value);
                }
            }
        }

        return $body;
    }

    /**
     * @param array<array-key, mixed> $value
     *
     * @return array<array-key, mixed>
     */
    private static function jsonBodyNested(array $value): array
    {
        foreach ($value as $key => $item) {
            if ('metadata' === $key && [] === $item) {
                $value[$key] = new \stdClass();
            } elseif (\is_array($item) && [] !== $item) {
                $value[$key] = self::jsonBodyNested($item);
            }
        }

        return $value;
    }

    private function data(Request $request): mixed
    {
        $body = $this->http->send($request);

        return \is_array($body) && \array_key_exists('data', $body) ? $body['data'] : null;
    }

    /**
     * @param class-string<HsrcpayObject> $model
     */
    private function check(string $model, mixed $value, string $label, string $path = ''): void
    {
        if (!$this->http->validatesResponses()) {
            return;
        }
        $issues = $model::validate($value, $path);
        if ([] !== $issues) {
            throw new ResponseValidationException($label, $issues);
        }
    }

    private static function scalar(mixed $value): string|int|float|bool|null
    {
        if (null === $value || \is_scalar($value)) {
            return $value;
        }
        if ($value instanceof \Stringable) {
            return (string) $value;
        }
        throw new ValidationException('query parameter', ['(root): expected a scalar value']);
    }

    private static function scalarString(mixed $value): string
    {
        $scalar = self::scalar($value);

        return true === $scalar ? 'true' : (string) $scalar;
    }
}
