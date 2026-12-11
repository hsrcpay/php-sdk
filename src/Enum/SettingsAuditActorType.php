<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Who changed a setting.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class SettingsAuditActorType
{
    /** A dashboard user. */
    public const USER = 'user';
    /** An API key. */
    public const API_KEY = 'api_key';
    /** The platform. */
    public const SYSTEM = 'system';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::USER, self::API_KEY, self::SYSTEM];
    }
}
