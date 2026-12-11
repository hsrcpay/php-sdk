<?php

declare(strict_types=1);

namespace Hsrcpay\Exception;

/**
 * Maps anything thrown by the SDK to a stable category plus a retry hint.
 */
final class ErrorClassifier
{
    private const RETRYABLE_STATUS = [429, 502, 503, 504];

    private function __construct()
    {
    }

    /** Never throws. */
    public static function classify(\Throwable $error): ErrorClassification
    {
        if ($error instanceof ApiException) {
            return new ErrorClassification(
                self::kindOfStatus($error->status),
                \in_array($error->status, self::RETRYABLE_STATUS, true),
                $error->status,
                $error->errorCode,
            );
        }

        return match (true) {
            $error instanceof TimeoutException => new ErrorClassification(ErrorKind::Timeout, true),
            $error instanceof ConnectionException => new ErrorClassification(ErrorKind::Network, true),
            $error instanceof ValidationException => new ErrorClassification(ErrorKind::Validation, false),
            $error instanceof ResponseValidationException => new ErrorClassification(ErrorKind::ResponseMismatch, false),
            $error instanceof WebhookSignatureException => new ErrorClassification(ErrorKind::WebhookSignature, false),
            default => new ErrorClassification(ErrorKind::Unknown, false),
        };
    }

    public static function isRetryable(\Throwable $error): bool
    {
        return self::classify($error)->retryable;
    }

    public static function isKind(\Throwable $error, ErrorKind $kind): bool
    {
        return self::classify($error)->kind === $kind;
    }

    private static function kindOfStatus(int $status): ErrorKind
    {
        return match (true) {
            401 === $status => ErrorKind::Authentication,
            403 === $status => ErrorKind::Permission,
            404 === $status => ErrorKind::NotFound,
            409 === $status => ErrorKind::Conflict,
            429 === $status => ErrorKind::RateLimited,
            $status >= 500 => ErrorKind::Server,
            $status >= 400 => ErrorKind::InvalidRequest,
            default => ErrorKind::Unknown,
        };
    }
}
