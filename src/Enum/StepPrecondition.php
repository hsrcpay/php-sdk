<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * When a later step of a routing plan may run.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class StepPrecondition
{
    /** The 3D Secure step could not authenticate at all. */
    public const AFTER_THREE_DS_UNAVAILABLE = 'after_three_ds_unavailable';
    /** 3D Secure was verified, then the issuer soft declined. */
    public const AFTER_VERIFIED_THREE_DS_SOFT_DECLINE = 'after_verified_three_ds_soft_decline';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AFTER_THREE_DS_UNAVAILABLE, self::AFTER_VERIFIED_THREE_DS_SOFT_DECLINE];
    }
}
