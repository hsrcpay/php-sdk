<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Status of a 3D Secure challenge.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ThreeDsChallengeStatus
{
    /** Started. */
    public const INITIATED = 'INITIATED';
    /** The cardholder was authenticated. */
    public const AUTHENTICATED = 'AUTHENTICATED';
    /** Authentication failed. */
    public const FAILED = 'FAILED';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::INITIATED, self::AUTHENTICATED, self::FAILED];
    }
}
