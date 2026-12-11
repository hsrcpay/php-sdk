<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Time zone an account can be set to (IANA name).
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class AccountTimezone
{
    /** Europe/Istanbul. */
    public const EUROPE_ISTANBUL = 'Europe/Istanbul';
    /** Europe/London. */
    public const EUROPE_LONDON = 'Europe/London';
    /** Europe/Berlin. */
    public const EUROPE_BERLIN = 'Europe/Berlin';
    /** Europe/Paris. */
    public const EUROPE_PARIS = 'Europe/Paris';
    /** Europe/Moscow. */
    public const EUROPE_MOSCOW = 'Europe/Moscow';
    /** America/New_York. */
    public const AMERICA_NEW_YORK = 'America/New_York';
    /** America/Chicago. */
    public const AMERICA_CHICAGO = 'America/Chicago';
    /** America/Denver. */
    public const AMERICA_DENVER = 'America/Denver';
    /** America/Los_Angeles. */
    public const AMERICA_LOS_ANGELES = 'America/Los_Angeles';
    /** America/Sao_Paulo. */
    public const AMERICA_SAO_PAULO = 'America/Sao_Paulo';
    /** Asia/Tokyo. */
    public const ASIA_TOKYO = 'Asia/Tokyo';
    /** Asia/Shanghai. */
    public const ASIA_SHANGHAI = 'Asia/Shanghai';
    /** Asia/Singapore. */
    public const ASIA_SINGAPORE = 'Asia/Singapore';
    /** Asia/Dubai. */
    public const ASIA_DUBAI = 'Asia/Dubai';
    /** Asia/Kolkata. */
    public const ASIA_KOLKATA = 'Asia/Kolkata';
    /** Asia/Bangkok. */
    public const ASIA_BANGKOK = 'Asia/Bangkok';
    /** Australia/Sydney. */
    public const AUSTRALIA_SYDNEY = 'Australia/Sydney';
    /** Australia/Melbourne. */
    public const AUSTRALIA_MELBOURNE = 'Australia/Melbourne';
    /** Africa/Johannesburg. */
    public const AFRICA_JOHANNESBURG = 'Africa/Johannesburg';
    /** Africa/Cairo. */
    public const AFRICA_CAIRO = 'Africa/Cairo';
    /** Pacific/Auckland. */
    public const PACIFIC_AUCKLAND = 'Pacific/Auckland';
    /** Pacific/Honolulu. */
    public const PACIFIC_HONOLULU = 'Pacific/Honolulu';
    /** UTC. */
    public const UTC = 'UTC';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::EUROPE_ISTANBUL, self::EUROPE_LONDON, self::EUROPE_BERLIN, self::EUROPE_PARIS, self::EUROPE_MOSCOW, self::AMERICA_NEW_YORK, self::AMERICA_CHICAGO, self::AMERICA_DENVER, self::AMERICA_LOS_ANGELES, self::AMERICA_SAO_PAULO, self::ASIA_TOKYO, self::ASIA_SHANGHAI, self::ASIA_SINGAPORE, self::ASIA_DUBAI, self::ASIA_KOLKATA, self::ASIA_BANGKOK, self::AUSTRALIA_SYDNEY, self::AUSTRALIA_MELBOURNE, self::AFRICA_JOHANNESBURG, self::AFRICA_CAIRO, self::PACIFIC_AUCKLAND, self::PACIFIC_HONOLULU, self::UTC];
    }
}
