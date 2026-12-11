<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Environment a provider runs in.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ProviderEnvironment
{
    /** Live payments. */
    public const PRODUCTION = 'production';
    /** Test payments. */
    public const SANDBOX = 'sandbox';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PRODUCTION, self::SANDBOX];
    }
}
