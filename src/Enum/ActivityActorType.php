<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Type of the actor of an activity event.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ActivityActorType
{
    /** A dashboard user. */
    public const USER = 'USER';
    /** A secret key. */
    public const API_KEY = 'API_KEY';
    /** A publishable key. */
    public const PUBLISHABLE_KEY = 'PUBLISHABLE_KEY';
    /** A partner acting on the account. */
    public const PARTNER = 'PARTNER';
    /** The platform. */
    public const OPERATOR = 'OPERATOR';
    /** A platform process. */
    public const SYSTEM = 'SYSTEM';
    /** A customer of the account. */
    public const CUSTOMER = 'CUSTOMER';
    /** An anonymous caller. */
    public const PUBLIC = 'PUBLIC';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::USER, self::API_KEY, self::PUBLISHABLE_KEY, self::PARTNER, self::OPERATOR, self::SYSTEM, self::CUSTOMER, self::PUBLIC];
    }
}
