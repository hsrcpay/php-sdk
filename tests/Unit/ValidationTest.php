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
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'credit amount as a string' => [static fn (HsrcpayClient $c) => $c->customers->credits->issue('cus_1', ['currency' => 'TRY', 'amount' => '500', 'reason' => 'MANUAL']), 'amount: expected an integer'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'invoice line amount as a string' => [static fn (HsrcpayClient $c) => $c->invoices->lines->add('in_1', ['type' => 'custom', 'description' => 'Setup', 'amount' => '1000', 'currency' => 'TRY']), 'amount: expected an integer'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'payment link amount as a number' => [static fn (HsrcpayClient $c) => $c->paymentLinks->create(['name' => 'Pro', 'currency' => 'TRY', 'amount_mode' => 'FIXED', 'fixed_amount' => 2900]), 'fixed_amount: expected a string'];
        yield 'payment link amount with a decimal point' => [static fn (HsrcpayClient $c) => $c->paymentLinks->create(['name' => 'Pro', 'currency' => 'TRY', 'amount_mode' => 'FIXED', 'fixed_amount' => '29.00']), 'fixed_amount: must match'];
        foreach (['address', 'city', 'state', 'zip'] as $field) {
            yield "customer update with {$field}" => [static fn (HsrcpayClient $c) => $c->customers->update('cus_1', [$field => 'x']), "{$field}: unknown field"];
        }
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

    /**
     * @return iterable<string, array{string}>
     */
    public static function wrongBins(): iterable
    {
        yield 'full card number' => ['4111111111111111'];
        yield 'full card number with spaces' => ['4111 1111 1111 1111'];
        yield 'too short' => ['41111'];
        yield 'trailing line break' => ["41111111\n"];
    }

    #[DataProvider('wrongBins')]
    public function testCardLookupRefusesMoreThanTheBinAndKeepsItOutOfTheError(string $bin): void
    {
        $http = new MockHttpClient(MockHttpClient::ok([]));

        try {
            TestClient::secret($http)->payments->lookupCard(['bin' => $bin, 'amount' => 2500, 'currency' => 'TRY']);
            self::fail('Expected ValidationException');
        } catch (ValidationException $error) {
            self::assertStringContainsString('bin: must match', $error->getMessage());
            self::assertStringNotContainsString($bin, $error->getMessage().implode('', $error->issues));
        }
        self::assertSame([], $http->requests);
    }

    public function testRefusesATextCheckoutAmountBeforeSending(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok([]));

        try {
            // @phpstan-ignore argument.type (deliberately invalid input)
            TestClient::publishable($http)->checkoutSessions->updateAmount('tok_1', ['amount' => '2500']);
            self::fail('Expected ValidationException');
        } catch (ValidationException $error) {
            self::assertStringContainsString('amount: expected an integer', $error->getMessage());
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
