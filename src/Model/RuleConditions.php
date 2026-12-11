<?php

declare(strict_types=1);

namespace Hsrcpay\Model;

use Hsrcpay\HsrcpayObject;

/**
 * Conditions of a rule. A payment matches when every set condition holds.
 *
 * @property-read list<string>|null $methodKinds Method kinds. See `\Hsrcpay\Enum\MethodKind`.
 * @property-read list<string>|null $methodKeys Method keys, for example `card:visa`.
 * @property-read list<string>|null $currencies Currencies. See `\Hsrcpay\Enum\Currency`.
 * @property-read AmountRange|null $amountMinor Amount range in minor units.
 * @property-read list<string>|null $cardNetworks Card networks. See `\Hsrcpay\Enum\CardNetwork`.
 * @property-read list<string>|null $cardCountries Card issuer countries (ISO 3166-1 alpha-2).
 * @property-read list<string>|null $issuers Card issuers.
 * @property-read list<BinRange>|null $binRanges Inclusive ranges of BIN prefixes.
 * @property-read InstallmentRange|null $installments Installment count range; a single payment counts as 1.
 * @property-read array<string, string>|null $metadata Metadata values the payment must have.
 */
final class RuleConditions extends HsrcpayObject
{
    protected const SCHEMA = [
        'methodKinds' => '?list<string>',
        'methodKeys' => '?list<string>',
        'currencies' => '?list<string>',
        'amountMinor' => '?AmountRange',
        'cardNetworks' => '?list<string>',
        'cardCountries' => '?list<string>',
        'issuers' => '?list<string>',
        'binRanges' => '?list<BinRange>',
        'installments' => '?InstallmentRange',
        'metadata' => '?map',
    ];
}
