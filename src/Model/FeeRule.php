<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a provider charges for the payments a rule matches.
 *
 * @property-read string $id Fee rule id.
 * @property-read string $payment_provider_config_id Config the rule belongs to.
 * @property-read string|null $method_key Method key the rule matches. null matches any method.
 * @property-read int|null $installments Installment count the rule matches. null is a single payment.
 * @property-read string|null $card_origin Card origin the rule matches. null matches any origin. See
 * `\Hsrcpay\Enum\CardOrigin`.
 * @property-read string|null $currency Payment currency the rule matches. null matches any currency. See
 * `\Hsrcpay\Enum\Currency`.
 * @property-read int $percent_bps Percentage fee in basis points (290 is 2.90%).
 * @property-read int|string $fixed_minor Fixed fee in minor units of `fixed_currency`.
 * @property-read string $fixed_currency Currency of the fixed fee. See `\Hsrcpay\Enum\Currency`.
 * @property-read string|null $method_label Readable method name; "Any method" when `method_key` is null. Set by the
 * fee rule routes.
 * @property-read string|null $method_kind Kind of the matched method. Set by the fee rule routes. See
 * `\Hsrcpay\Enum\MethodKind`.
 * @property-read string|null $installments_label "Single payment" or "N installments". Set by the fee rule routes.
 * @property-read string|null $percent `percent_bps` as a decimal string, for example `2.90`. Set by the fee rule
 * routes.
 * @property-read string $created_at When the rule was created, ISO 8601.
 * @property-read string $updated_at When the rule last changed, ISO 8601.
 */
final class FeeRule extends HsrcpayObject
{
    protected const SCHEMA = [
        'id' => 'string',
        'payment_provider_config_id' => 'string',
        'method_key' => '?string',
        'installments' => '?int',
        'card_origin' => '?string',
        'currency' => '?string',
        'percent_bps' => 'int',
        'fixed_minor' => 'intstr',
        'fixed_currency' => 'string',
        'method_label' => '?string',
        'method_kind' => '?string',
        'installments_label' => '?string',
        'percent' => '?string',
        'created_at' => 'string',
        'updated_at' => 'string',
    ];

    protected const REQUIRED = ['id', 'payment_provider_config_id', 'percent_bps', 'fixed_minor', 'fixed_currency', 'created_at', 'updated_at'];
}
