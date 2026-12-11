<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * 3D Secure use of card attempts.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CardAuthentication
{
    /** 3D Secure first, then non-3D Secure under the fallback rules (the default). */
    public const AUTOMATIC = 'automatic';
    /** Only 3D Secure. */
    public const REQUIRED = 'required';
    /** Only non-3D Secure. */
    public const OFF = 'off';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::AUTOMATIC, self::REQUIRED, self::OFF];
    }
}
