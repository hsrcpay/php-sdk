<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What happens when metered usage passes its limit.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class MeteredOnExceed
{
    /** Refuse more usage. */
    public const BLOCK = 'block';
    /** Bill the overage. */
    public const BILL = 'bill';
    /** Only notify. */
    public const NOTIFY = 'notify';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::BLOCK, self::BILL, self::NOTIFY];
    }
}
