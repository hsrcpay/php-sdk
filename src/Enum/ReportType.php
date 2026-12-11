<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * A dataset that can be exported.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class ReportType
{
    /** Payments. */
    public const PAYMENTS = 'payments';
    /** Refunds. */
    public const REFUNDS = 'refunds';
    /** Disputes. */
    public const DISPUTES = 'disputes';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::PAYMENTS, self::REFUNDS, self::DISPUTES];
    }
}
