<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\ClientOptions;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;
use Hsrcpay\KeyKind;
use Hsrcpay\RequestOptions;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testDetectsKeyKinds(): void
    {
        self::assertSame(KeyKind::Secret, KeyKind::detect('sk_live_abc'));
        self::assertSame(KeyKind::Publishable, KeyKind::detect('pk_test_abc'));
        self::assertSame(KeyKind::Secret, KeyKind::detect('acme_sk_live_abc'));
        self::assertNull(KeyKind::detect(str_repeat('x', 32).'sk_live_abc'));
        self::assertNull(KeyKind::detect('nope'));
        self::assertTrue(KeyKind::isTestKey('sk_test_abc'));
        self::assertFalse(KeyKind::isTestKey('sk_live_abc'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function badSecretKeys(): iterable
    {
        yield 'empty' => ['  ', 'apiKey is required'];
        yield 'publishable' => ['pk_test_1', 'HsrcpayClient needs a secret key (sk_...). This is a publishable key: use HsrcpayPublicClient.'];
        yield 'unknown' => ['abc', 'HsrcpayClient needs a secret API key (sk_live_... or sk_test_...)'];
    }

    #[DataProvider('badSecretKeys')]
    public function testSecretClientRejectsOtherKeys(string $key, string $message): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        new HsrcpayClient($key);
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function badPublishableKeys(): iterable
    {
        yield 'empty' => ['', 'apiKey is required'];
        yield 'secret' => ['sk_test_1', 'HsrcpayPublicClient needs a publishable key (pk_...). Never use a secret key (sk_...) in client-side code.'];
        yield 'unknown' => ['abc', 'HsrcpayPublicClient needs a publishable API key (pk_live_... or pk_test_...)'];
    }

    #[DataProvider('badPublishableKeys')]
    public function testPublicClientRejectsOtherKeys(string $key, string $message): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        new HsrcpayPublicClient($key);
    }

    public function testTrimsTheKey(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        $client = new HsrcpayClient(" sk_test_1\n", TestClient::options($http, null, true, 0));
        $client->payments->retrieve('pay_1');

        self::assertSame('Bearer sk_test_1', $http->last()->getHeaderLine('Authorization'));
    }

    public function testBaseUrlKeepsItsPath(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        $client = new HsrcpayClient('sk_test_1', new ClientOptions(baseUrl: 'https://proxy.test/hsrcpay/', httpClient: $http));
        $client->payments->retrieve('pay_1');

        self::assertSame('https://proxy.test/hsrcpay/v1/payments/pay_1', (string) $http->last()->getUri());
    }

    public function testDefaultOptions(): void
    {
        $options = new ClientOptions();

        self::assertSame('https://api.hsrcpay.com', $options->baseUrl);
        self::assertSame(30.0, $options->timeout);
        self::assertSame(2, $options->maxRetries);
        self::assertSame(0.5, $options->retryDelay);
        self::assertFalse($options->validateResponses);
    }

    /**
     * @return iterable<string, array{\Closure(): mixed, string}>
     */
    public static function badOptions(): iterable
    {
        yield 'baseUrl' => [static fn () => new ClientOptions(baseUrl: 'api.hsrcpay.com'), 'baseUrl must be an absolute URL'];
        yield 'timeout' => [static fn () => new ClientOptions(timeout: 0), 'timeout must be a positive number of seconds'];
        yield 'maxRetries' => [static fn () => new ClientOptions(maxRetries: -1), 'maxRetries must be a non-negative integer'];
        yield 'retryDelay' => [static fn () => new ClientOptions(retryDelay: -0.1), 'retryDelay must not be negative'];
        yield 'empty idempotencyKey' => [static fn () => new RequestOptions(idempotencyKey: ''), 'idempotencyKey must be 1 to 255 characters'];
        yield 'long idempotencyKey' => [static fn () => new RequestOptions(idempotencyKey: str_repeat('k', 256)), 'idempotencyKey must be 1 to 255 characters'];
        yield 'request timeout' => [static fn () => new RequestOptions(timeout: -1), 'timeout must be a positive number of seconds'];
        yield 'request maxRetries' => [static fn () => new RequestOptions(maxRetries: -1), 'maxRetries must be a non-negative integer'];
    }

    /**
     * @param \Closure(): mixed $build
     */
    #[DataProvider('badOptions')]
    public function testRejectsBadOptions(\Closure $build, string $message): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage($message);
        $build();
    }
}
