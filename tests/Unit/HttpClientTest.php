<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request as PsrRequest;
use GuzzleHttp\Psr7\Response;
use Hsrcpay\ErrorKind;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\NotFoundException;
use Hsrcpay\Exception\TimeoutException;
use Hsrcpay\Internal\HttpClient;
use Hsrcpay\RequestOptions;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\TestClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Headers, retries and the mapping of HTTP failures to SDK exceptions.
 */
final class HttpClientTest extends TestCase
{
    public function testSendsTheHeaders(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->retrieve(' pay/1 ', ['include_charges' => false, 'include_events' => true]);

        $request = $http->last();
        self::assertSame('Bearer '.TestClient::SECRET_KEY, $request->getHeaderLine('Authorization'));
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertSame('hsrcpay-php/'.HttpClient::VERSION, $request->getHeaderLine('User-Agent'));
        self::assertSame(HttpClient::API_VERSION, $request->getHeaderLine('Hsrcpay-Version'));
        self::assertFalse($request->hasHeader('Idempotency-Key'));
        self::assertSame('https://api.test/v1/payments/%20pay%2F1%20?include_charges=false&include_events=true', (string) $request->getUri());
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function retryableStatuses(): iterable
    {
        yield '429' => [429];
        yield '502' => [502];
        yield '503' => [503];
        yield '504' => [504];
    }

    #[DataProvider('retryableStatuses')]
    public function testRetriesAReadThenSucceeds(int $status): void
    {
        $http = new MockHttpClient(MockHttpClient::fail($status, 'busy'), MockHttpClient::ok(Fixtures::get('payment')));

        self::assertSame('pay_1', TestClient::secret($http)->payments->retrieve('pay_1')['id']);
        self::assertCount(2, $http->requests);
    }

    public function testRetriesAWriteUnderOneIdempotencyKey(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'), MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->refund('pay_1');

        $keys = array_map(static fn ($request): string => $request->getHeaderLine('Idempotency-Key'), $http->requests);
        self::assertCount(2, $keys);
        self::assertStringStartsWith('hsrc_', $keys[0]);
        self::assertSame($keys[0], $keys[1]);
    }

    public function testSendsTheCallersIdempotencyKey(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->create(['amount' => 100, 'currency' => 'TRY'], new RequestOptions(idempotencyKey: 'order-42'));

        self::assertSame('order-42', $http->last()->getHeaderLine('Idempotency-Key'));
    }

    public function testMaxRetriesPerRequest(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        try {
            TestClient::secret($http)->payments->retrieve('pay_1', [], new RequestOptions(maxRetries: 0));
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(503, $error->status);
            self::assertTrue(ErrorKind::isRetryable($error));
            self::assertCount(1, $http->requests);
        }
    }

    public function testReportsALongRetryAfterInsteadOfSleeping(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(429, 'slow down', ['Retry-After' => '60']));

        try {
            TestClient::secret($http)->payments->retrieve('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(60.0, $error->retryAfter);
            self::assertCount(1, $http->requests);
        }
    }

    public function testParsesTheErrorEnvelope(): void
    {
        $http = new MockHttpClient(MockHttpClient::json(
            ['success' => false, 'message' => 'Payment not found', 'error' => ['code' => 404, 'message' => 'Payment not found', 'details' => ['code' => 'payment_not_found']]],
            404,
            ['x-request-id' => 'req_1'],
        ));

        try {
            TestClient::secret($http)->payments->retrieve('pay_1');
            self::fail('Expected NotFoundException');
        } catch (NotFoundException $error) {
            self::assertSame('Payment not found (request req_1)', $error->getMessage());
            self::assertSame('payment_not_found', $error->errorCode);
            self::assertSame('req_1', $error->requestId);
            self::assertSame(ErrorKind::NOT_FOUND, ErrorKind::of($error));
        }
    }

    public function testParsesANonJsonErrorBody(): void
    {
        $http = new MockHttpClient(new Response(502, [], '<html>Bad gateway</html>'));

        $this->expectException(ApiException::class);
        $this->expectExceptionMessage('<html>Bad gateway</html>');
        TestClient::secret($http, 0)->payments->retrieve('pay_1');
    }

    public function testInvalidJsonOnSuccessIsAConnectionException(): void
    {
        $this->expectException(ConnectionException::class);
        $this->expectExceptionMessage('Response body is not valid JSON');
        TestClient::secret(new MockHttpClient(new Response(200, [], 'not json')))->payments->retrieve('pay_1');
    }

    public function testNetworkErrorsAndTimeouts(): void
    {
        $request = new PsrRequest('GET', 'https://api.test');
        $failure = new ConnectException('Connection refused', $request);

        try {
            TestClient::secret(new MockHttpClient($failure), 0)->payments->retrieve('pay_1');
            self::fail('Expected ConnectionException');
        } catch (ConnectionException $error) {
            self::assertNotInstanceOf(TimeoutException::class, $error);
            self::assertSame($failure, $error->getPrevious());
        }

        $this->expectException(TimeoutException::class);
        TestClient::secret(new MockHttpClient(new ConnectException('cURL error 28', $request, null, ['errno' => 28])), 0)->payments->retrieve('pay_1');
    }
}
