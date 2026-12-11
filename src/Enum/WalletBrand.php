<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A wallet brand.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class WalletBrand
{
    /** Cash App Pay. */
    public const CASH_APP_PAY = 'cash_app_pay';
    /** Papara. */
    public const PAPARA = 'papara';
    /** PayPal. */
    public const PAYPAL = 'paypal';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CASH_APP_PAY, self::PAPARA, self::PAYPAL];
    }
}
