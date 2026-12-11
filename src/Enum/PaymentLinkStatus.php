<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Lifecycle of a payment link.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PaymentLinkStatus
{
    /** Can be opened. */
    public const ACTIVE = 'ACTIVE';
    /** Cannot be opened until made active again. */
    public const INACTIVE = 'INACTIVE';
    /** Retired. */
    public const ARCHIVED = 'ARCHIVED';
    /** Past `expires_at`. Set by the platform only. */
    public const EXPIRED = 'EXPIRED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::INACTIVE, self::ARCHIVED, self::EXPIRED];
    }
}
