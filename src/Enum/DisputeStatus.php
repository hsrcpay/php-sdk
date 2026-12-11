<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where a dispute stands.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DisputeStatus
{
    /** Waiting for your evidence. */
    public const NEEDS_RESPONSE = 'needs_response';
    /** Evidence was sent; the issuer decides. */
    public const UNDER_REVIEW = 'under_review';
    /** Decided in your favor. */
    public const WON = 'won';
    /** Decided against you, or accepted. */
    public const LOST = 'lost';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NEEDS_RESPONSE, self::UNDER_REVIEW, self::WON, self::LOST];
    }
}
