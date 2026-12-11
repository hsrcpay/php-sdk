<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Whether a config takes payments.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class PaymentProviderConfigStatus
{
    /** Routing can use the config. */
    public const ACTIVE = 'active';
    /** Routing skips the config. */
    public const DISABLED = 'disabled';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ACTIVE, self::DISABLED];
    }
}
