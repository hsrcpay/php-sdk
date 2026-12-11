<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * How the tiers of a tiered price apply.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TiersMode
{
    /** Each unit is priced by the tier it falls into. */
    public const GRADUATED = 'graduated';
    /** The tier reached by the total quantity prices every unit. */
    public const VOLUME = 'volume';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::GRADUATED, self::VOLUME];
    }
}
