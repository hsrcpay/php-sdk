<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What the customer did, or has to do, on an attempt.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class CustomerAction
{
    /** Nothing. */
    public const NONE = 'none';
    /** 3D Secure. */
    public const THREE_DS = 'three_ds';
    /** A redirect to a provider or wallet page. */
    public const REDIRECT = 'redirect';
    /** Scan a QR code. */
    public const QR = 'qr';
    /** Send a crypto transfer. */
    public const PUSH_TRANSFER = 'push_transfer';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::NONE, self::THREE_DS, self::REDIRECT, self::QR, self::PUSH_TRANSFER];
    }
}
