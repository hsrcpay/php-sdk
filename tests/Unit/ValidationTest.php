<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\ResponseValidationException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Bad input is refused before anything is sent; bad replies are refused when `validateResponses` is on.
 */
final class ValidationTest extends TestCase
{
    /**
     * @return iterable<string, array{\Closure(HsrcpayClient): mixed, string}>
     */
    public static function badCalls(): iterable
    {
        yield 'unknown key' => [static fn (HsrcpayClient $c) => $c->payments->create(['amount' => 1, 'currency' => 'TRY', 'amonut' => 2]), 'Invalid payments.create params: amonut: unknown parameter'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'missing required' => [static fn (HsrcpayClient $c) => $c->customers->create(['email' => 'a@b.c']), 'Invalid customers.create params: name: required'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'null required' => [static fn (HsrcpayClient $c) => $c->customers->create(['name' => null]), 'name: required'];
        yield 'page zero' => [static fn (HsrcpayClient $c) => $c->payments->list(['page' => 0]), 'page: must be a positive integer'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'limit string' => [static fn (HsrcpayClient $c) => $c->payments->list(['limit' => '10']), 'limit: must be a positive integer'];
        yield 'metadata size' => [static fn (HsrcpayClient $c) => $c->customers->create(['name' => 'Ada', 'metadata' => array_fill_keys(array_map(static fn (int $i): string => "k{$i}", range(0, 100)), 'v')]), 'metadata: must not exceed 100 key-value pairs'];
        yield 'empty id' => [static fn (HsrcpayClient $c) => $c->payments->retrieve('  '), 'paymentId: must not be empty'];
        yield 'list keys' => [static fn (HsrcpayClient $c) => $c->payments->create([1, 2]), '(root): expected an object with string keys'];
        yield 'sensitive setting' => [static fn (HsrcpayClient $c) => $c->account->settings->update('acc_1', ['changes' => ['routing.decline_class_overrides' => []]]), 'changes.routing.decline_class_overrides: is a sensitive setting'];
        yield 'search text' => [static fn (HsrcpayClient $c) => $c->search->query('ab', ['account_id' => 'acc_1', 'category' => 'customers']), 'must be at least 3 characters'];
        yield 'empty meter batch' => [static fn (HsrcpayClient $c) => $c->meterEvents->ingest(['events' => []]), 'events'];
        yield 'product status' => [static fn (HsrcpayClient $c) => $c->products->updateStatus('prod_1', 'gone'), 'status'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'payment_method type' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'cash', 'data' => []]]), 'payment_method.type: expected "card", "wallet" or "crypto"'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'payment_method card data' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'card', 'data' => ['name' => 'A', 'pan' => '4242', 'month' => '12', 'year' => '2030']]]), 'payment_method.data.cvv: required'];
        yield 'payment_method saved extra' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['id' => 'pm_1', 'save' => true]]), 'a saved method is {id}'];
        // @phpstan-ignore argument.type (deliberately invalid input)
        yield 'payment_method hosted' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'wallet', 'hosted' => true]]), 'a hosted card is'];
        yield 'payment_method wallet key' => [static fn (HsrcpayClient $c) => $c->payments->confirm('pay_1', ['payment_method' => ['type' => 'wallet', 'data' => ['brand' => 'papara', 'iban' => 'x']]]), 'payment_method.data.iban: unknown parameter'];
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

    public function testEmptyMetadataIsSentAsAnObject(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('customer')));
        TestClient::secret($http)->customers->create(['name' => 'Ada', 'metadata' => []]);

        self::assertStringContainsString('"metadata":{}', (string) $http->last()->getBody());
    }

    public function testRejectsAMismatchedReplyWhenValidating(): void
    {
        $payment = Fixtures::get('payment');
        unset($payment['id']);
        $http = new MockHttpClient(MockHttpClient::ok($payment));

        try {
            TestClient::secret($http)->payments->retrieve('pay_1');
            self::fail('Expected ResponseValidationException');
        } catch (ResponseValidationException $error) {
            self::assertSame(['id: required'], $error->issues);
            self::assertStringStartsWith('Unexpected GET /v1/payments/pay_1 response from the API', $error->getMessage());
        }
    }

    public function testAcceptsAMismatchedReplyByDefault(): void
    {
        $payment = Fixtures::get('payment');
        unset($payment['id']);
        $http = new MockHttpClient(MockHttpClient::ok($payment));

        $result = TestClient::secret($http, null, false)->payments->retrieve('pay_1');
        self::assertNull($result->id);
    }
}
