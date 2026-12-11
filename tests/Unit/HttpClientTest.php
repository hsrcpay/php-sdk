<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\Request as PsrRequest;
use GuzzleHttp\Psr7\Response;
use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\TimeoutException;
use Hsrcpay\RequestOptions;
use Hsrcpay\Tests\Support\Fixtures;
use Hsrcpay\Tests\Support\MockHttpClient;
use Hsrcpay\Tests\Support\RecordingSleeper;
use Hsrcpay\Tests\Support\TestClient;
use Hsrcpay\Version;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Headers, retries, backoff and the mapping of HTTP failures to SDK exceptions.
 */
final class HttpClientTest extends TestCase
{
    public function testSendsAuthAcceptAndUserAgentHeaders(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->retrieve('pay_1');

        $request = $http->last();
        self::assertSame('Bearer '.TestClient::SECRET_KEY, $request->getHeaderLine('Authorization'));
        self::assertSame('application/json', $request->getHeaderLine('Accept'));
        self::assertSame('hsrcpay-php/'.Version::SDK_VERSION.' PHP/'.\PHP_VERSION, $request->getHeaderLine('User-Agent'));
        self::assertFalse($request->hasHeader('Idempotency-Key'));
    }

    public function testSendsIdempotencyKeyWhenGiven(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->create(['amount' => 100, 'currency' => 'TRY'], new RequestOptions(idempotencyKey: 'order-42'));

        self::assertSame('order-42', $http->last()->getHeaderLine('Idempotency-Key'));
    }

    public function testEncodesIdsAndOmitsFalseFlags(): void
    {
        $http = new MockHttpClient(MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http)->payments->retrieve(' pay/1 ', ['include_charges' => false, 'include_events' => true]);

        self::assertSame('https://api.test/v1/payments/pay%2F1?include_events=true', (string) $http->last()->getUri());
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
    public function testRetriesGetOnRetryableStatus(int $status): void
    {
        $sleeper = new RecordingSleeper();
        $http = new MockHttpClient(MockHttpClient::fail($status, 'busy'), MockHttpClient::ok(Fixtures::get('payment')));
        $payment = TestClient::secret($http, $sleeper)->payments->retrieve('pay_1');

        self::assertSame('pay_1', $payment->id);
        self::assertCount(2, $http->requests);
        self::assertSame([0.75], $sleeper->sleeps);
    }

    public function testBackoffDoublesAndGivesUpAfterMaxRetries(): void
    {
        $sleeper = new RecordingSleeper();
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        try {
            TestClient::secret($http, $sleeper)->payments->retrieve('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(503, $error->status);
            self::assertSame('down', $error->getMessage());
        }
        // delay 0.5 * 2^attempt + 0.5 * 0.5 (fixed random)
        self::assertSame([0.75, 1.25], $sleeper->sleeps);
        self::assertCount(3, $http->requests);
    }

    public function testBackoffIsCappedAtEightSeconds(): void
    {
        $sleeper = new RecordingSleeper();
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        $this->expectException(ApiException::class);
        try {
            TestClient::secret($http, $sleeper, true, 6)->payments->retrieve('pay_1');
        } finally {
            self::assertSame([0.75, 1.25, 2.25, 4.25, 8.0, 8.0], $sleeper->sleeps);
        }
    }

    public function testHonorsRetryAfter(): void
    {
        $sleeper = new RecordingSleeper();
        $http = new MockHttpClient(MockHttpClient::fail(429, 'slow down', ['Retry-After' => '3']), MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http, $sleeper)->payments->retrieve('pay_1');

        self::assertSame([3.0], $sleeper->sleeps);
    }

    public function testReportsALongRetryAfterInsteadOfSleeping(): void
    {
        $sleeper = new RecordingSleeper();
        $http = new MockHttpClient(MockHttpClient::fail(429, 'slow down', ['Retry-After' => '60']));

        try {
            TestClient::secret($http, $sleeper)->payments->retrieve('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(60, $error->retryAfter);
        }
        self::assertSame([], $sleeper->sleeps);
        self::assertCount(1, $http->requests);
    }

    public function testDoesNotRetryPost(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        $this->expectException(ApiException::class);
        try {
            TestClient::secret($http)->payments->capture('pay_1');
        } finally {
            self::assertCount(1, $http->requests);
        }
    }

    public function testDoesNotRetryPostWithIdempotencyKeyWhenEndpointIgnoresIt(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        $this->expectException(ApiException::class);
        try {
            TestClient::secret($http)->payments->create(['amount' => 100, 'currency' => 'TRY'], new RequestOptions(idempotencyKey: 'k1'));
        } finally {
            self::assertCount(1, $http->requests);
        }
    }

    public function testRetriesConfirmOnlyWithIdempotencyKey(): void
    {
        $params = ['payment_method' => ['id' => 'pm_1']];

        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'), MockHttpClient::ok(Fixtures::get('confirmData')));
        TestClient::secret($http)->payments->confirm('pay_1', $params, new RequestOptions(idempotencyKey: 'confirm-1'));
        self::assertCount(2, $http->requests);
        self::assertSame('confirm-1', $http->requests[1]->getHeaderLine('Idempotency-Key'));

        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));
        try {
            TestClient::secret($http)->payments->confirm('pay_1', $params);
            self::fail('Expected ApiException');
        } catch (ApiException) {
            self::assertCount(1, $http->requests);
        }
    }

    public function testRoutingPolicySaveIsNotRetriedByDefault(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'), MockHttpClient::ok(Fixtures::get('savedRoutingPolicy')));

        try {
            TestClient::secret($http)->routingPolicy->save(['rules' => []]);
            self::fail('Expected ApiException');
        } catch (ApiException) {
            self::assertCount(1, $http->requests);
        }

        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'), MockHttpClient::ok(Fixtures::get('savedRoutingPolicy')));
        TestClient::secret($http)->routingPolicy->save(['rules' => []], new RequestOptions(maxRetries: 1));
        self::assertCount(2, $http->requests);
    }

    public function testPerRequestMaxRetriesOverridesTheClient(): void
    {
        $http = new MockHttpClient(MockHttpClient::fail(503, 'down'));

        $this->expectException(ApiException::class);
        try {
            TestClient::secret($http)->payments->retrieve('pay_1', [], new RequestOptions(maxRetries: 0));
        } finally {
            self::assertCount(1, $http->requests);
        }
    }

    public function testRetriesNetworkErrorsOnGet(): void
    {
        $sleeper = new RecordingSleeper();
        $failure = new ConnectException('Connection refused', new PsrRequest('GET', 'https://api.test'));
        $http = new MockHttpClient($failure, MockHttpClient::ok(Fixtures::get('payment')));
        TestClient::secret($http, $sleeper)->payments->retrieve('pay_1');

        self::assertCount(2, $http->requests);
        self::assertSame([0.75], $sleeper->sleeps);
    }

    public function testNetworkErrorBecomesConnectionException(): void
    {
        $failure = new ConnectException('Connection refused', new PsrRequest('POST', 'https://api.test'));
        $http = new MockHttpClient($failure);

        try {
            TestClient::secret($http)->payments->capture('pay_1');
            self::fail('Expected ConnectionException');
        } catch (ConnectionException $error) {
            self::assertNotInstanceOf(TimeoutException::class, $error);
            self::assertSame('Connection refused', $error->getMessage());
            self::assertSame($failure, $error->getPrevious());
        }
    }

    public function testCurlTimeoutBecomesTimeoutException(): void
    {
        $failure = new ConnectException('cURL error 28: Operation timed out', new PsrRequest('POST', 'https://api.test'), null, ['errno' => 28]);
        $http = new MockHttpClient($failure);

        try {
            TestClient::secret($http)->payments->capture('pay_1');
            self::fail('Expected TimeoutException');
        } catch (TimeoutException $error) {
            self::assertSame('Request timed out after 30s', $error->getMessage());
        }
    }

    public function testParsesTheErrorEnvelope(): void
    {
        $http = new MockHttpClient(MockHttpClient::json(
            ['success' => false, 'message' => 'outer', 'error' => ['code' => 422, 'message' => 'amount is invalid', 'details' => ['field' => 'amount', 'code' => 'invalid_amount']]],
            422,
            ['x-request-id' => 'req_1'],
        ));

        try {
            TestClient::secret($http)->payments->capture('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame(422, $error->status);
            self::assertSame(422, $error->apiCode);
            self::assertSame('amount is invalid', $error->getMessage());
            self::assertSame('invalid_amount', $error->errorCode);
            self::assertSame(['field' => 'amount', 'code' => 'invalid_amount'], $error->details);
            self::assertSame('req_1', $error->requestId);
            self::assertIsArray($error->body);
        }
    }

    public function testParsesABareCodeBody(): void
    {
        $http = new MockHttpClient(MockHttpClient::json(['code' => 'feature_not_found', 'field' => 'feature'], 404));

        try {
            TestClient::secret($http)->payments->capture('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame('feature_not_found', $error->getMessage());
            self::assertSame('feature_not_found', $error->errorCode);
            self::assertSame(['field' => 'feature'], $error->details);
            self::assertNull($error->apiCode);
        }
    }

    public function testParsesAPlainStringError(): void
    {
        $http = new MockHttpClient(MockHttpClient::json(['error' => 'Internal Server Error'], 500));

        try {
            TestClient::secret($http, null, true, 0)->payments->retrieve('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame('Internal Server Error', $error->getMessage());
            self::assertSame(500, $error->status);
        }
    }

    public function testParsesANonJsonErrorBody(): void
    {
        $http = new MockHttpClient(new Response(502, ['Retry-After' => '1'], '<html>Bad gateway</html>'));

        try {
            TestClient::secret($http, null, true, 0)->payments->retrieve('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame('<html>Bad gateway</html>', $error->getMessage());
            self::assertSame(502, $error->status);
            self::assertSame(1, $error->retryAfter);
        }
    }

    public function testFallsBackToTheReasonPhrase(): void
    {
        $http = new MockHttpClient(new Response(404));

        try {
            TestClient::secret($http)->payments->capture('pay_1');
            self::fail('Expected ApiException');
        } catch (ApiException $error) {
            self::assertSame('Not Found', $error->getMessage());
        }
    }

    public function testInvalidJsonOnSuccessIsAConnectionException(): void
    {
        $http = new MockHttpClient(new Response(200, [], 'not json'));

        $this->expectException(ConnectionException::class);
        $this->expectExceptionMessage('Response body is not valid JSON');
        TestClient::secret($http)->payments->capture('pay_1');
    }

    public function testKeepsBigIntegersAsStrings(): void
    {
        $balance = Fixtures::get('customerCreditBalance');
        $raw = json_encode(['success' => true, 'data' => [['amount' => 1] + $balance, ['amount' => 1] + $balance]], \JSON_THROW_ON_ERROR);
        $raw = preg_replace('/"amount":1/', '"amount":123456789012345678901234567890', $raw, 1);
        $http = new MockHttpClient(new Response(200, [], (string) $raw));

        [$big, $small] = TestClient::secret($http, null, false)->customers->credits->balance('cus_1');
        self::assertSame('123456789012345678901234567890', $big->amount);
        self::assertSame(1, $small->amount);
    }
}
