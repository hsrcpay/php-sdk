<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a provider authorization record.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AuthorizationStatus
{
    /** Authorized. */
    public const AUTHORIZED = 'AUTHORIZED';
    /** Declined. */
    public const DECLINED = 'DECLINED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTHORIZED, self::DECLINED];
    }
}
