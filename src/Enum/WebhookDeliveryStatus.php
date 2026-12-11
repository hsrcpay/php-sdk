<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * State of a webhook delivery.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class WebhookDeliveryStatus
{
    /** Waiting for its first or next attempt. */
    public const PENDING = 'PENDING';
    /** An attempt is running. */
    public const PROCESSING = 'PROCESSING';
    /** The endpoint answered 2xx with the body `ok`. */
    public const SUCCEEDED = 'SUCCEEDED';
    /** Every attempt failed; no retry is left. */
    public const FAILED = 'FAILED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PENDING, self::PROCESSING, self::SUCCEEDED, self::FAILED];
    }
}
