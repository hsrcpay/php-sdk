<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Which addresses the hosted checkout asks for.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CollectAddress
{
    /** No address. */
    public const NONE = 'NONE';
    /** The billing address. */
    public const BILLING = 'BILLING';
    /** Billing and shipping addresses. */
    public const BOTH = 'BOTH';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NONE, self::BILLING, self::BOTH];
    }
}
