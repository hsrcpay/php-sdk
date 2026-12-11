<?php

declare(strict_types=1);

namespace Hsrcpay\Tests\Unit;

use Hsrcpay\Exception\ApiException;
use Hsrcpay\Exception\ConnectionException;
use Hsrcpay\Exception\ErrorClassifier;
use Hsrcpay\Exception\ErrorKind;
use Hsrcpay\Exception\ResponseValidationException;
use Hsrcpay\Exception\TimeoutException;
use Hsrcpay\Exception\ValidationException;
use Hsrcpay\Exception\WebhookSignatureException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ErrorClassifierTest extends TestCase
{
    /**
     * @return iterable<string, array{int, ErrorKind, bool}>
     */
    public static function statuses(): iterable
    {
        yield '400' => [400, ErrorKind::InvalidRequest, false];
        yield '401' => [401, ErrorKind::Authentication, false];
        yield '403' => [403, ErrorKind::Permission, false];
        yield '404' => [404, ErrorKind::NotFound, false];
        yield '409' => [409, ErrorKind::Conflict, false];
        yield '422' => [422, ErrorKind::InvalidRequest, false];
        yield '429' => [429, ErrorKind::RateLimited, true];
        yield '500' => [500, ErrorKind::Server, false];
        yield '502' => [502, ErrorKind::Server, true];
        yield '503' => [503, ErrorKind::Server, true];
        yield '504' => [504, ErrorKind::Server, true];
    }

    #[DataProvider('statuses')]
    public function testClassifiesApiErrors(int $status, ErrorKind $kind, bool $retryable): void
    {
        $classification = ErrorClassifier::classify(new ApiException('x', $status, errorCode: 'code_1'));

        self::assertSame($kind, $classification->kind);
        self::assertSame($retryable, $classification->retryable);
        self::assertSame($status, $classification->status);
        self::assertSame('code_1', $classification->errorCode);
        self::assertSame($retryable, ErrorClassifier::isRetryable(new ApiException('x', $status)));
    }

    public function testClassifiesSdkErrors(): void
    {
        self::assertTrue(ErrorClassifier::isKind(new TimeoutException(5.0), ErrorKind::Timeout));
        self::assertTrue(ErrorClassifier::isRetryable(new TimeoutException(5.0)));
        self::assertTrue(ErrorClassifier::isKind(new ConnectionException('down'), ErrorKind::Network));
        self::assertTrue(ErrorClassifier::isRetryable(new ConnectionException('down')));
        self::assertTrue(ErrorClassifier::isKind(new ValidationException('params', ['a: required']), ErrorKind::Validation));
        self::assertTrue(ErrorClassifier::isKind(new ResponseValidationException('GET /v1/x', ['a: required']), ErrorKind::ResponseMismatch));
        self::assertTrue(ErrorClassifier::isKind(new WebhookSignatureException('bad'), ErrorKind::WebhookSignature));
        self::assertTrue(ErrorClassifier::isKind(new \RuntimeException('other'), ErrorKind::Unknown));
        self::assertFalse(ErrorClassifier::isRetryable(new \RuntimeException('other')));
    }

    public function testTimeoutMessage(): void
    {
        self::assertSame('Request timed out after 2.5s', (new TimeoutException(2.5))->getMessage());
    }
}
