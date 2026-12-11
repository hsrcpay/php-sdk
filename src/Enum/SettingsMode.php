<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Which data a settings response describes.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SettingsMode
{
    /** Live data. */
    public const LIVE = 'live';
    /** Sandbox data. */
    public const SANDBOX = 'sandbox';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::LIVE, self::SANDBOX];
    }
}
