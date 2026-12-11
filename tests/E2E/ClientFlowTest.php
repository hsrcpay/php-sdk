<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\E2E;

use Hsrcpay\ClientOptions;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\TimeoutException;
use Hsrcpay\HsrcpayClient;
use Hsrcpay\HsrcpayPublicClient;
use Hsrcpay\RequestOptions;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Version;
use Hsrcpay\Webhook\WebhookSignature;
use PHPUnit\Framework\TestCase;

/**
 * The SDK end to end over a real socket, with its default Guzzle transport, against a scripted local server.
 */
final class ClientFlowTest extends TestCase
{
    private static MockServer $server;

    public static function setUpBeforeClass(): void
    {
        self::$server = MockServer::start();
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
    }

    public function testCheckoutFlow(): void
    {
        $customer = Fixtures::get('customer');
        $payment = Fixtures::get('payment');
        self::$server->script([
            ['status' => 201, 'body' => self::ok($customer), 'headers' => ['x-request-id' => 'req_1']],
            ['status' => 201, 'body' => self::ok($payment)],
            ['status' => 200, 'body' => self::ok(Fixtures::get('confirmData'))],
            ['status' => 200, 'body' => self::ok($payment)],
        ]);

        $client = self::secretClient();
        $created = $client->customers->create(['name' => 'Ada Lovelace', 'email' => 'ada@example.com', 'metadata' => []]);
        $intent = $client->payments->create(['amount' => 1999, 'currency' => 'TRY', 'customer_id' => $created->id, 'account_id' => 'acc_1']);
        $public = new HsrcpayPublicClient('pk_test_e2e', new ClientOptions(baseUrl: self::$server->baseUrl, validateResponses: true));
        $confirmed = $public->payments->confirm($intent->id, ['payment_method' => ['id' => 'pm_1']], new RequestOptions(idempotencyKey: 'confirm-1'));
        $final = $client->payments->retrieve($intent->id, ['include_charges' => true]);

        $requests = self::$server->requests();
        self::assertCount(4, $requests);
        self::assertSame(['POST', '/v1/customers'], [$requests[0]['method'], $requests[0]['uri']]);
        self::assertSame('{"name":"Ada Lovelace","email":"ada@example.com","metadata":{}}', $requests[0]['body']);
        self::assertSame('Bearer sk_test_e2e', $requests[0]['headers']['authorization']);
        self::assertSame('application/json', $requests[0]['headers']['content-type']);
        self::assertStringStartsWith('hsrcpay-php/'.Version::SDK_VERSION.' PHP/', $requests[0]['headers']['user-agent']);
        self::assertSame(['POST', '/v1/payments?account_id=acc_1'], [$requests[1]['method'], $requests[1]['uri']]);
        self::assertSame(['POST', '/v1/payments/pay_1/confirm'], [$requests[2]['method'], $requests[2]['uri']]);
        self::assertSame('Bearer pk_test_e2e', $requests[2]['headers']['authorization']);
        self::assertSame('confirm-1', $requests[2]['headers']['idempotency-key']);
        self::assertSame(['GET', '/v1/payments/pay_1?include_charges=true'], [$requests[3]['method'], $requests[3]['uri']]);
        self::assertSame('', $requests[3]['body']);
    }

    public function testRetriesA503ThenSucceeds(): void
    {
        self::$server->script([
            ['status' => 503, 'body' => ['success' => false, 'error' => ['code' => 503, 'message' => 'busy']]],
            ['status' => 503, 'headers' => ['Retry-After' => '0'], 'body' => ['success' => false, 'error' => ['code' => 503, 'message' => 'busy']]],
            ['status' => 200, 'body' => self::ok(Fixtures::get('payment'))],
        ]);

        $payment = self::secretClient()->payments->retrieve('pay_1');

        self::assertSame('pay_1', $payment->id);
        self::assertCount(3, self::$server->requests());
    }

    public function testSurfacesApiErrors(): void
    {
        self::$server->script([[
            'status' => 404,
            'headers' => ['x-request-id' => 'req_404'],
            'body' => ['success' => false, 'message' => 'Payment not found', 'error' => ['code' => 404, 'message' => 'Payment not found', 'details' => null]],
        ]]);

        try {
            self::secretClient()->payments->retrieve('pay_missing');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(404, $error->status);
            self::assertSame('Payment not found', $error->getMessage());
            self::assertSame('req_404', $error->requestId);
        }
    }

    public function testPaginatesThroughEveryPage(): void
    {
        $customer = Fixtures::get('customer');
        self::$server->script([
            ['body' => ['success' => true, 'data' => [$customer], 'total' => 2, 'page' => 1, 'limit' => 1, 'pages' => 2]],
            ['body' => ['success' => true, 'data' => [['id' => 'cus_2'] + $customer], 'total' => 2, 'page' => 2, 'limit' => 1, 'pages' => 2]],
        ]);

        $ids = [];
        foreach (self::secretClient()->customers->list(['limit' => 1])->autoPagingIterator() as $item) {
            $ids[] = $item->id;
        }

        self::assertSame([$customer['id'], 'cus_2'], $ids);
        self::assertSame(['/v1/customers?limit=1', '/v1/customers?limit=1&page=2'], array_column(self::$server->requests(), 'uri'));
    }

    public function testDeleteWithNoContent(): void
    {
        self::$server->script([['status' => 204]]);

        self::secretClient()->paymentMethods->delete('pm_1');

        self::assertSame('DELETE', self::$server->requests()[0]['method']);
    }

    public function testTimesOut(): void
    {
        self::$server->script([['delay' => 1.5, 'body' => self::ok(Fixtures::get('payment'))]]);
        $client = new HsrcpayClient('sk_test_e2e', new ClientOptions(baseUrl: self::$server->baseUrl, timeout: 0.3, maxRetries: 0));

        try {
            $client->payments->retrieve('pay_1');
            self::fail('Expected TimeoutException');
        } catch (TimeoutException $error) {
            self::assertSame(0.3, $error->timeout);
        }
        // Let the server finish the slow reply before the next test.
        usleep(1_300_000);
    }

    public function testPerRequestTimeout(): void
    {
        self::$server->script([['delay' => 1.0, 'body' => self::ok(Fixtures::get('payment'))]]);

        $this->expectException(TimeoutException::class);
        try {
            self::secretClient()->payments->capture('pay_1', new RequestOptions(timeout: 0.2));
        } finally {
            usleep(900_000);
        }
    }

    public function testConnectionRefused(): void
    {
        $client = new HsrcpayClient('sk_test_e2e', new ClientOptions(baseUrl: 'http://127.0.0.1:'.MockServer::freePort(), maxRetries: 0));

        try {
            $client->payments->retrieve('pay_1');
            self::fail('Expected ConnectionException');
        } catch (ConnectionException $error) {
            self::assertNotInstanceOf(TimeoutException::class, $error);
        }
    }

    public function testWebhookRoundTrip(): void
    {
        $payload = (string) json_encode([
            'id' => 'evt_1',
            'event' => 'payment.succeeded',
            'metadata' => ['accountId' => 'acc_1', 'subjectId' => 'pay_1', 'subjectType' => 'payment'],
            'createdAt' => '2026-01-01T00:00:00.000Z',
            'sandboxMode' => true,
            'data' => ['object' => Fixtures::get('payment')],
        ]);
        $header = 'sha256='.hash_hmac('sha256', $payload, 'whsec_e2e');

        $event = WebhookSignature::constructEvent($payload, $header, 'whsec_e2e');

        self::assertTrue($event->sandboxMode);
        $object = $event->data->object;
        self::assertIsArray($object);
        self::assertSame('pay_1', $object['id'] ?? null);
    }

    private static function secretClient(): HsrcpayClient
    {
        return new HsrcpayClient('sk_test_e2e', new ClientOptions(baseUrl: self::$server->baseUrl, retryDelay: 0.01, validateResponses: true));
    }

    /**
     * @return array{success: true, message: string, data: mixed}
     */
    private static function ok(mixed $data): array
    {
        return ['success' => true, 'message' => 'success', 'data' => $data];
    }
}
