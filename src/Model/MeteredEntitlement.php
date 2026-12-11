<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Value of a `metered` feature.
 *
 * @property-read string $limit Allowance per period as a decimal string, or `"unlimited"`.
 * @property-read string $period Period the allowance resets on. See `\Hsrcpay\Enum\EntitlementPeriod`.
 * @property-read string $on_exceed What happens past the limit. See `\Hsrcpay\Enum\MeteredOnExceed`.
 * @property-read string|null $overage_price_id Price that bills the overage.
 * @property-read list<string>|null $warn_at Usage thresholds that trigger a warning, as decimal strings.
 * @property-read bool|null $per_unit Whether the limit is multiplied by the quantity bought.
 */
final class MeteredEntitlement extends HsrcpayObject
{
    protected const SCHEMA = [
        'limit' => 'string',
        'period' => 'string',
        'on_exceed' => 'string',
        'overage_price_id' => '?string',
        'warn_at' => '?list<string>',
        'per_unit' => '?bool',
    ];

    protected const REQUIRED = ['limit', 'period', 'on_exceed'];
}
