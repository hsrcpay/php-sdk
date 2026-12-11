<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Whether the amount includes tax.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TaxBehavior
{
    /** Tax is included in the amount. */
    public const INCLUDE = 'include';
    /** Tax is added on top of the amount. */
    public const EXCLUDE = 'exclude';
    /** Not decided yet. Can be set once later. */
    public const UNSPECIFIED = 'unspecified';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::INCLUDE, self::EXCLUDE, self::UNSPECIFIED];
    }
}
