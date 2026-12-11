<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * What a fee rule of a config can match.
 *
 * @property-read list<FeeRuleMethodOption> $methods Methods the config allows.
 * @property-read bool $supports_installments Whether any allowed method offers installments.
 * @property-read list<string> $card_origins Card origins a rule can match. See `\Hsrcpay\Enum\CardOrigin`.
 * @property-read list<string> $currencies Currencies a rule can match. See `\Hsrcpay\Enum\Currency`.
 * @property-read PercentBpsRange $percent_bps Allowed range of `percent_bps`.
 */
final class FeeRuleOptions extends HsrcpayObject
{
    protected const SCHEMA = [
        'methods' => 'list<FeeRuleMethodOption>',
        'supports_installments' => 'bool',
        'card_origins' => 'list<string>',
        'currencies' => 'list<string>',
        'percent_bps' => 'PercentBpsRange',
    ];

    protected const REQUIRED = ['percent_bps'];

    protected const DEFAULTS = [
        'methods' => [],
        'supports_installments' => false,
        'card_origins' => [],
        'currencies' => [],
    ];
}
