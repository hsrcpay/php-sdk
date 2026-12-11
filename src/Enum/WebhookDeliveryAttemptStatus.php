<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Result of one delivery attempt.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class WebhookDeliveryAttemptStatus
{
    /** The attempt has not finished. */
    public const PENDING = 'PENDING';
    /** The endpoint accepted the delivery. */
    public const SUCCEEDED = 'SUCCEEDED';
    /** The endpoint refused the delivery or could not be reached. */
    public const FAILED = 'FAILED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PENDING, self::SUCCEEDED, self::FAILED];
    }
}
