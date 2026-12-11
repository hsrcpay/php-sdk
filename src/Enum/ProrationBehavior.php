<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How a mid-period change is prorated.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ProrationBehavior
{
    /** Nothing is prorated. */
    public const NONE = 'none';
    /** Prorations are added to the next invoice. */
    public const CREATE_PRORATIONS = 'create_prorations';
    /** Prorations are invoiced right away. */
    public const ALWAYS_INVOICE = 'always_invoice';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NONE, self::CREATE_PRORATIONS, self::ALWAYS_INVOICE];
    }
}
