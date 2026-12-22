<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\ValidationException;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Bad input is refused before anything is sent.
 */
final class ValidationTest extends TestCase
{
    /**
     * @return iterable<string, array{\Closure(HsrcpayClient): mixed, string}>
     */
    public static function badCalls(): iterable
    {
        yield 'unknown key' => [static fn (HsrcpayClient $c) => $c->payments->create(['amount' => 1, 'currency' => 'TRY', 'amonut' => 2]), 'amonut: unknown field'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'missing required' => [static fn (HsrcpayClient $c) => $c->customers->create(['email' => 'ada@example.com']), 'name: required'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'enum' => [static fn (HsrcpayClient $c) => $c->products->updateStatus('prod_1', ['status' => 'gone']), 'status: expected one of'];
        yield 'empty id' => [static fn (HsrcpayClient $c) => $c->payments->retrieve('  '), 'paymentId must be a non-empty string'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'wallet amount as a string' => [static fn (HsrcpayClient $c) => $c->wallets->credit('wal_1', ['amount' => '100', 'idempotency_key' => 'k1']), 'amount: expected an integer'];
        yield 'wallet amount zero' => [static fn (HsrcpayClient $c) => $c->wallets->debit('wal_1', ['amount' => 0, 'idempotency_key' => 'k1']), 'amount: must be at least 1'];
    }

    /**
     * @param \Closure(HsrcpayClient): mixed $call
     */
    #[DataProvider('badCalls')]
    public function testRefusesBadInputBeforeSending(\Closure $call, string $message): void
    {
        $http = new MockHttpClient(MockHttpClient::ok([]));

        try {
            $call(TestClient::secret($http));
            self::fail('Expected ValidationException');
        } catch (ValidationException $error) {
            self::assertStringContainsString($message, $error->getMessage());
            self::assertNotSame([], $error->issues);
        }
        self::assertSame([], $http->requests);
    }

    public function testEmptyMapsAreSentAsObjects(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('customer')));
        TestClient::secret($http)->customers->create(['name' => 'Ada', 'metadata' => []]);
        self::assertSame('{"name":"Ada","metadata":{}}', (string) $http->last()->getBody());

        TestClient::secret($http)->subscriptions->cancel('sub_1', ['cancel' => []]);
        self::assertSame('{"cancel":{}}', (string) $http->last()->getBody());
    }
}
