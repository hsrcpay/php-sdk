<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What happens when a trial ends without a saved payment method.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class TrialEndAction
{
    /** Cancel the subscription. */
    public const CANCEL = 'cancel';
    /** Convert to a paid period and send the first invoice for payment. */
    public const CREATE_INVOICE = 'create_invoice';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CANCEL, self::CREATE_INVOICE];
    }
}
