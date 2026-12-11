<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Why a charge attempt was made.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ChargeAttemptReason
{
    /** The first attempt of a confirm. */
    public const INITIAL = 'INITIAL';
    /** The routing plan moved on to its next candidate. */
    public const ROUTING_NEXT_CANDIDATE = 'ROUTING_NEXT_CANDIDATE';
    /** The automatic non-3D Secure retry after a verified 3D Secure soft decline. */
    public const THREE_DS_VERIFIED_NON_SECURE_FALLBACK = 'THREE_DS_VERIFIED_NON_SECURE_FALLBACK';
    /** The client confirmed again. */
    public const CLIENT_RETRY = 'CLIENT_RETRY';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::INITIAL, self::ROUTING_NEXT_CANDIDATE, self::THREE_DS_VERIFIED_NON_SECURE_FALLBACK, self::CLIENT_RETRY];
    }
}
