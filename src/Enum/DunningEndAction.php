<?php

declare(strict_types=1);

namespace Hsrcpay\Enum;

/**
 * What happens when every dunning retry failed.
 *
 * The API may add values: compare against these constants and keep a fallback for unknown strings.
 */
final class DunningEndAction
{
    /** Cancel the subscription and mark the open invoice uncollectible. */
    public const CANCEL = 'cancel';
    /** Keep the subscription but suspend it (`unpaid`): no new invoices until the open one is paid. */
    public const MARK_UNPAID = 'mark_unpaid';
    /** Stop retrying and leave the subscription `past_due`. */
    public const KEEP_PAST_DUE = 'keep_past_due';

    /** @return list<string> */
    public static function values(): array
    {
        return [self::CANCEL, self::MARK_UNPAID, self::KEEP_PAST_DUE];
    }
}
