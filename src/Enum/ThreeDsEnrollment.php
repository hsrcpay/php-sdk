<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * 3D Secure enrollment of a sample card.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ThreeDsEnrollment
{
    /** Enrolled. */
    public const ENROLLED = 'enrolled';
    /** Not enrolled. */
    public const NOT_ENROLLED = 'not_enrolled';
    /** Not known (the default). */
    public const UNDETERMINED = 'unknown';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::ENROLLED, self::NOT_ENROLLED, self::UNDETERMINED];
    }
}
