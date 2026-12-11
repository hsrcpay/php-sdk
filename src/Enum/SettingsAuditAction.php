<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What a settings change did.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SettingsAuditAction
{
    /** A value was set. */
    public const UPDATED = 'settings.updated';
    /** A value was reset to its default. */
    public const RESET = 'settings.reset';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::UPDATED, self::RESET];
    }
}
