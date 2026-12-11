<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Class of a decline.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DeclineClass
{
    /** Do not retry the same card. */
    public const HARD = 'hard';
    /** Another confirm can succeed. */
    public const SOFT = 'soft';
    /** The provider failed; another confirm can succeed. */
    public const PROVIDER_ERROR = 'provider_error';
    /** The outcome is unknown. */
    public const INDETERMINATE = 'indeterminate';
    /** The issuer asks for authentication (3D Secure). */
    public const AUTHENTICATION_REQUIRED = 'authentication_required';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::HARD, self::SOFT, self::PROVIDER_ERROR, self::INDETERMINATE, self::AUTHENTICATION_REQUIRED];
    }
}
