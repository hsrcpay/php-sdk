<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;
use Hsrcpay\KeyKind;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ClientTest extends TestCase
{
    public function testDetectsKeyKinds(): void
    {
        self::assertSame(KeyKind::SECRET, KeyKind::detect('sk_live_abc'));
        self::assertSame(KeyKind::PUBLISHABLE, KeyKind::detect('pk_test_abc'));
        self::assertSame(KeyKind::SECRET, KeyKind::detect('acme_sk_live_abc'));
        self::assertNull(KeyKind::detect('nope'));
        self::assertTrue((new HsrcpayClient('sk_test_abc'))->isTestMode());
        self::assertFalse((new HsrcpayClient('sk_live_abc'))->isTestMode());
    }

    /**
     * @return iterable<string, array{\Closure(): mixed, string}>
     */
    public static function badArguments(): iterable
    {
        yield 'empty secret key' => [static fn () => new HsrcpayClient('  '), 'apiKey is required'];
        yield 'publishable key in the server client' => [static fn () => new HsrcpayClient('pk_test_1'), 'This is a publishable key: use HsrcpayPublicClient'];
        yield 'secret key in the public client' => [static fn () => new HsrcpayPublicClient('sk_test_1'), 'Never use a secret key in client-side code'];
        yield 'unknown key' => [static fn () => new HsrcpayPublicClient('abc'), 'needs a publishable API key'];
        yield 'timeout' => [static fn () => new HsrcpayClient('sk_test_1', ['timeout' => 0]), 'timeout must be greater than zero'];
        yield 'max_retries' => [static fn () => new HsrcpayClient('sk_test_1', ['max_retries' => -1]), 'max_retries must be a non-negative integer'];
    }

    /**
     * @param \Closure(): mixed $build
     */
    #[DataProvider('badArguments')]
    public function testRejectsBadArguments(\Closure $build, string $message): void
    {
        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage($message);
        $build();
    }

    public function testBaseUrlKeepsItsPath(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        $client = new HsrcpayClient(" sk_test_1\n", ['base_url' => 'https://proxy.test/hsrcpay/', 'http_client' => $http]);

        $client->payments->retrieve('pay_1');

        self::assertSame('Bearer sk_test_1', $http->last()->getHeaderLine('Authorization'));
        self::assertSame('https://proxy.test/hsrcpay/v1/payments/pay_1', (string) $http->last()->getUri());
    }
}
