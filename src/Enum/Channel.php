<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * Where the customer pays; picks a redirect or a QR code for wallets.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class Channel
{
    /** A web page. */
    public const WEB = 'web';
    /** A mobile app. */
    public const MOBILE_APP = 'mobile_app';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::WEB, self::MOBILE_APP];
    }
}
