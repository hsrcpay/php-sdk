<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Category of an activity event.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ActivityCategory
{
    /** Reads and sign-ins. */
    public const ACCESS = 'ACCESS';
    /** Changes to resources. */
    public const CHANGE = 'CHANGE';
    /** Security-relevant events. */
    public const SECURITY = 'SECURITY';
    /** Billing events. */
    public const BILLING = 'BILLING';
    /** Platform processes. */
    public const SYSTEM = 'SYSTEM';
    /** Actions of the platform on the account. */
    public const ADMIN = 'ADMIN';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACCESS, self::CHANGE, self::SECURITY, self::BILLING, self::SYSTEM, self::ADMIN];
    }
}
